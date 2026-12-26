<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Location;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Batalkan otomatis pesanan milik user yang sudah melewati batas bayar
        $this->expireOverdueBookings($user->id);

        $rawCounts = $user->bookings()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'all' => $rawCounts->sum(),
            'pending' => $rawCounts['pending'] ?? 0,
            'paid' => $rawCounts['paid'] ?? 0,
            'active' => $rawCounts['active'] ?? 0,
            'done' => $rawCounts['done'] ?? 0,
            'cancelled' => $rawCounts['cancelled'] ?? 0,
        ];

        $query = $user->bookings()
            ->with(['vehicle.images', 'location', 'payment'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where('code', 'like', "%{$keyword}%");
        }

        $bookings = $query->paginate(10);

        return view('pages.pesanan', compact('bookings', 'statusCounts'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $vehicle = Vehicle::query()
            ->with('images')
            ->published()
            ->where('status', '!=', 'service')
            ->find($request->input('vehicle_id'));

        if (! $vehicle) {
            return redirect()->route('vehicles.index')
                ->with('error', 'Pilih kendaraan terlebih dahulu.');
        }

        $locations = Location::orderBy('id')->get();

        return view('pages.booking', compact('vehicle', 'locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $phone = preg_replace('/[\s\-]/', '', (string) $request->input('phone'));
        $request->merge(['phone' => preg_replace('/^(\+62|62)/', '0', $phone)]);

        $data = $request->validate([
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'pickup_location' => ['required', 'string', 'exists:locations,slug'],
            'pickup_date' => ['required', 'date', 'after_or_equal:today'],
            'pickup_time' => ['required', 'date_format:H:i'],
            'return_date' => ['required', 'date', 'after:pickup_date'],
            'delivery_option' => ['required', Rule::in(['pickup', 'delivery'])],
            'delivery_address' => ['required_if:delivery_option,delivery', 'nullable', 'string', 'max:500'],
            'with_driver' => ['nullable', 'boolean'],
            'customer_name' => ['required', 'string', 'max:100'],
            'id_card_number' => ['required', 'digits:16'],
            'phone' => ['required', 'regex:/^08[0-9]{8,11}$/'],
            'email' => ['required', 'email', 'max:255'],
            'customer_address' => ['required', 'string', 'max:500'],
            'id_card_image' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'driver_license_image' => ['required_without:with_driver', 'nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
            'agree_terms' => ['accepted'],
        ], [
            'return_date.after' => 'Tanggal kembali harus setelah tanggal ambil.',
            'id_card_number.digits' => 'NIK KTP harus tepat 16 digit angka.',
            'phone.regex' => 'Nomor HP harus diawali 08 dan berisi 10–13 digit.',
            'driver_license_image.required_without' => 'Foto SIM wajib diunggah untuk sewa lepas kunci.',
            'agree_terms.accepted' => 'Centang persetujuan syarat sewa terlebih dahulu.',
        ]);

        $location = Location::where('slug', $data['pickup_location'])->firstOrFail();
        $withDriver = $request->boolean('with_driver');
        $durationDays = (int) Carbon::parse($data['pickup_date'])->diffInDays(Carbon::parse($data['return_date']));

        try {
            $booking = DB::transaction(function () use ($request, $data, $location, $withDriver, $durationDays) {
                $vehicle = Vehicle::query()
                    ->published()
                    ->where('status', '!=', 'service')
                    ->lockForUpdate()
                    ->findOrFail($data['vehicle_id']);

                // Cek bentrok jadwal di dalam lock transaksi
                $isConflict = $vehicle->bookings()
                    ->where(function ($q) {
                        $q->whereIn('status', ['paid', 'active'])
                            ->orWhere(function ($pending) {
                                $pending->where('status', 'pending')
                                    ->where('payment_deadline', '>', now());
                            });
                    })
                    ->where('pickup_date', '<', $data['return_date'])
                    ->where('return_date', '>', $data['pickup_date'])
                    ->exists();

                if ($isConflict) {
                    throw new \RuntimeException('VEHICLE_CONFLICT');
                }

                // Hitung semua biaya di server (sumber kebenaran)
                $pricePerDay = (int) $vehicle->price_per_day;
                $driverFee = $withDriver ? ((int) config('goevetime.driver_fee', 150000) * $durationDays) : 0;
                $deliveryFee = $data['delivery_option'] === 'delivery'
                    ? (int) config("goevetime.delivery_fees.{$vehicle->type}", config('goevetime.delivery_fee', 50000))
                    : 0;
                $depositAmount = $withDriver ? 0 : (int) $vehicle->deposit_amount;
                $totalPrice = ($pricePerDay * $durationDays) + $driverFee + $deliveryFee;

                // Buat kode booking GVT-YYMM-NNNN & kode unik 3 digit
                $prefix = 'GVT-' . now()->format('ym') . '-';
                $monthlyCount = Booking::where('code', 'like', "{$prefix}%")->lockForUpdate()->count() + 1;
                $code = $prefix . str_pad((string) $monthlyCount, 4, '0', STR_PAD_LEFT);
                $uniqueCode = $this->generateUniqueCode($monthlyCount);

                // Simpan KTP & SIM ke disk privat (storage/app/private)
                $idCardPath = $request->file('id_card_image')->store('documents/ktp', 'local');
                $licensePath = $request->hasFile('driver_license_image')
                    ? $request->file('driver_license_image')->store('documents/sim', 'local')
                    : null;

                $booking = Booking::create([
                    'code' => $code,
                    'user_id' => $request->user()->id,
                    'vehicle_id' => $vehicle->id,
                    'location_id' => $location->id,
                    'pickup_date' => $data['pickup_date'],
                    'pickup_time' => $data['pickup_time'],
                    'return_date' => $data['return_date'],
                    'duration_days' => $durationDays,
                    'delivery_option' => $data['delivery_option'],
                    'delivery_address' => $data['delivery_option'] === 'delivery' ? $data['delivery_address'] : null,
                    'with_driver' => $withDriver,
                    'customer_name' => $data['customer_name'],
                    'id_card_number' => $data['id_card_number'],
                    'phone' => $data['phone'],
                    'email' => strtolower(trim($data['email'])),
                    'customer_address' => $data['customer_address'],
                    'id_card_image' => $idCardPath,
                    'driver_license_image' => $licensePath,
                    'notes' => $data['notes'] ?? null,
                    'terms_accepted_at' => now(),
                    'price_per_day' => $pricePerDay,
                    'driver_fee' => $driverFee,
                    'delivery_fee' => $deliveryFee,
                    'deposit_amount' => $depositAmount,
                    'unique_code' => $uniqueCode,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'payment_deadline' => now()->addHours((int) config('goevetime.payment_deadline_hours', 2)),
                ]);

                $booking->statusLogs()->create([
                    'event' => 'created',
                    'to_status' => 'pending',
                    'actor_id' => $request->user()->id,
                    'note' => "Pesanan dibuat ({$durationDays} hari)",
                    'created_at' => now(),
                ]);

                return $booking;
            });
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'VEHICLE_CONFLICT') {
                return redirect()
                    ->route('vehicles.show', [
                        'vehicle' => $data['vehicle_id'],
                        'pickup_location' => $data['pickup_location'],
                        'pickup_date' => $data['pickup_date'],
                        'return_date' => $data['return_date'],
                    ])
                    ->with('error', 'Tanggal itu sudah tidak tersedia. Silakan pilih tanggal lain.');
            }

            throw $e;
        }

        return redirect()->route('bookings.payment', $booking);
    }

    public function payment(Booking $booking): View|RedirectResponse
    {
        Gate::authorize('pay', $booking);

        if ($booking->status !== 'pending' || $booking->payment_status === 'waiting_verification') {
            return redirect()->route('bookings.show', $booking);
        }

        if ($booking->payment_deadline->isPast()) {
            $this->markExpired($booking);

            return redirect()->route('bookings.index')
                ->with('error', "Batas bayar {$booking->code} sudah lewat, pesanan dibatalkan otomatis.");
        }

        $booking->load(['vehicle.images', 'location', 'payment']);

        return view('pages.checkout', compact('booking'));
    }

    public function storePayment(Request $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('pay', $booking);

        if ($booking->status !== 'pending' || ! in_array($booking->payment_status, ['unpaid', 'rejected'], true)) {
            return redirect()->route('bookings.show', $booking);
        }

        if ($booking->payment_deadline->isPast()) {
            $this->markExpired($booking);

            return redirect()->route('bookings.index')
                ->with('error', "Batas bayar {$booking->code} sudah lewat, pesanan dibatalkan otomatis.");
        }

        $allowedProviders = match ($request->input('payment_method')) {
            'bank_transfer' => ['bca', 'mandiri', 'bri'],
            'ewallet' => ['gopay', 'ovo', 'dana'],
            default => [],
        };

        $data = $request->validate([
            'payment_method' => ['required', Rule::in(['bank_transfer', 'qris', 'ewallet'])],
            'payment_provider' => [
                'required_unless:payment_method,qris',
                'nullable',
                Rule::in($allowedProviders),
            ],
            'payer_name' => ['required', 'string', 'max:100'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'agree_terms' => ['accepted'],
        ], [
            'payment_provider.required_unless' => 'Pilih bank atau e-wallet tujuan transfer.',
            'payment_proof.required' => 'Unggah bukti pembayaran terlebih dahulu.',
            'agree_terms.accepted' => 'Centang persetujuan syarat sewa terlebih dahulu.',
        ]);

        $file = $request->file('payment_proof');
        $proofPath = $file->store('payments', 'local');

        DB::transaction(function () use ($request, $booking, $data, $file, $proofPath) {
            $booking->payments()->create([
                'method' => $data['payment_method'],
                'provider' => $data['payment_method'] === 'qris' ? null : $data['payment_provider'],
                'payer_name' => $data['payer_name'],
                'amount' => $booking->total_with_unique_code,
                'proof_path' => $proofPath,
                'proof_mime' => $file->getMimeType() ?? 'application/octet-stream',
                'proof_size' => $file->getSize(),
                'submitted_at' => now(),
                'status' => 'waiting_verification',
            ]);

            $booking->update(['payment_status' => 'waiting_verification']);

            $booking->statusLogs()->create([
                'event' => 'payment_submitted',
                'from_status' => 'pending',
                'to_status' => 'pending',
                'actor_id' => $request->user()->id,
                'note' => strtoupper($data['payment_provider'] ?? 'QRIS') . ' · Rp ' . number_format($booking->total_with_unique_code, 0, ',', '.'),
                'created_at' => now(),
            ]);
        });

        return redirect()->route('bookings.show', $booking)
            ->with('status', 'Bukti pembayaran berhasil dikirim dan sedang menunggu verifikasi.');
    }

    public function show(Booking $booking): View
    {
        Gate::authorize('view', $booking);

        $booking->load(['vehicle.images', 'location', 'payment', 'statusLogs.actor']);

        return view('pages.konfirmasi', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Pesanan yang sudah dibayar hanya dapat dibatalkan melalui petugas.');
        }

        DB::transaction(function () use ($request, $booking) {
            $booking->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancel_reason' => 'customer',
            ]);

            $booking->statusLogs()->create([
                'event' => 'cancelled',
                'from_status' => 'pending',
                'to_status' => 'cancelled',
                'actor_id' => $request->user()->id,
                'note' => 'Dibatalkan oleh penyewa',
                'created_at' => now(),
            ]);
        });

        return redirect()->route('bookings.index')
            ->with('status', "Pesanan {$booking->code} dibatalkan. Unit dilepas untuk penyewa lain.");
    }

    private function generateUniqueCode(int $seedNumber): int
    {
        $usedCodes = Booking::query()
            ->where('status', 'pending')
            ->whereIn('payment_status', ['unpaid', 'waiting_verification', 'rejected'])
            ->pluck('unique_code')
            ->all();

        $code = max(1, $seedNumber % 1000);
        while (in_array($code, $usedCodes, true)) {
            $code = ($code % 999) + 1;
        }

        return $code;
    }

    private function expireOverdueBookings(int $userId): void
    {
        $overdue = Booking::query()
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->whereIn('payment_status', ['unpaid', 'rejected'])
            ->where('payment_deadline', '<=', now())
            ->get();

        foreach ($overdue as $booking) {
            $this->markExpired($booking);
        }
    }

    private function markExpired(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $booking->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancel_reason' => 'expired',
            ]);

            $booking->statusLogs()->create([
                'event' => 'expired',
                'from_status' => 'pending',
                'to_status' => 'cancelled',
                'actor_id' => null,
                'note' => 'Dibatalkan otomatis karena melewati batas bayar',
                'created_at' => now(),
            ]);
        });
    }
}