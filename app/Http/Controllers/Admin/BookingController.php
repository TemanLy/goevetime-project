<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        // Kartu verifikasi di panel atas: urut dari yang paling lama menunggu
        $pendingVerifications = Booking::query()
            ->with(['vehicle', 'user', 'location', 'payment'])
            ->where('status', 'pending')
            ->where('payment_status', 'waiting_verification')
            ->oldest('updated_at')
            ->get();

        $rawCounts = Booking::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'all' => $rawCounts->sum(),
            'waiting_verification' => $pendingVerifications->count(),
            'pending' => $rawCounts['pending'] ?? 0,
            'paid' => $rawCounts['paid'] ?? 0,
            'active' => $rawCounts['active'] ?? 0,
            'done' => $rawCounts['done'] ?? 0,
            'cancelled' => $rawCounts['cancelled'] ?? 0,
        ];

        $query = Booking::query()
            ->with(['vehicle', 'user', 'location', 'payment'])
            ->latest();

        $status = $request->input('status');
        if ($status === 'waiting_verification') {
            $query->where('status', 'pending')
                ->where('payment_status', 'waiting_verification');
        } elseif (in_array($status, ['pending', 'paid', 'active', 'done', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        match ($request->input('schedule')) {
            'today_pickup' => $query->whereDate('pickup_date', today())->whereIn('status', ['paid', 'active']),
            'today_return' => $query->whereDate('return_date', today())->where('status', 'active'),
            'tomorrow_pickup' => $query->whereDate('pickup_date', today()->addDay())->where('status', 'paid'),
            default => null,
        };

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('code', 'like', "%{$keyword}%")
                    ->orWhere('customer_name', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%")
                    ->orWhereHas('vehicle', fn ($vq) => $vq->where('name', 'like', "%{$keyword}%"));
            });
        }

        $bookings = $query->paginate(10);

        $monthlyBookingCount = Booking::query()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        return view('admin.pesanan', compact('pendingVerifications', 'bookings', 'statusCounts','monthlyBookingCount'));
    }

    public function show(Booking $booking): View
    {
        $booking->load([
            'vehicle.images',
            'location',
            'user',
            'payment.verifier',
            'payments',
            'statusLogs.actor',
        ]);

        $customerCompletedCount = Booking::query()
            ->where('user_id', $booking->user_id)
            ->where('status', 'done')
            ->count();

        return view('admin.pesanan-detail', compact('booking', 'customerCompletedCount'));
    }

    public function approvePayment(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'pending' || $booking->payment_status !== 'waiting_verification') {
            return back()->with('error', "Pesanan {$booking->code} tidak sedang menunggu verifikasi pembayaran.");
        }

        $request->validate([
            'amount_matched' => ['accepted'],
        ], [
            'amount_matched.accepted' => 'Centang konfirmasi kecocokan nominal sebelum menerima pembayaran.',
        ]);

        $payment = $booking->payment;
        if (! $payment) {
            return back()->with('error', 'Data bukti pembayaran tidak ditemukan.');
        }

        DB::transaction(function () use ($request, $booking, $payment) {
            $payment->update([
                'status' => 'verified',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'rejection_reason' => null,
                'rejection_note' => null,
            ]);

            $booking->update([
                'status' => 'paid',
                'payment_status' => 'verified',
            ]);

            $booking->statusLogs()->create([
                'event' => 'payment_verified',
                'from_status' => 'pending',
                'to_status' => 'paid',
                'actor_id' => $request->user()->id,
                'note' => strtoupper($payment->provider ?? 'QRIS') . ' · Rp ' . number_format($payment->amount, 0, ',', '.'),
                'created_at' => now(),
            ]);
        });

        return back()->with('status', "Pembayaran {$booking->code} berhasil diverifikasi. Pesanan kini berstatus Dibayar.");
    }

    public function rejectPayment(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'pending' || $booking->payment_status !== 'waiting_verification') {
            return back()->with('error', "Pesanan {$booking->code} tidak sedang menunggu verifikasi pembayaran.");
        }

        $data = $request->validate([
            'rejection_reason' => ['required', Rule::in(['amount_mismatch', 'not_received', 'unreadable', 'other'])],
            'rejection_note' => ['required_if:rejection_reason,other', 'nullable', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'Pilih alasan penolakan pembayaran.',
            'rejection_note.required_if' => 'Isi catatan penolakan jika memilih alasan Lainnya.',
        ]);

        $payment = $booking->payment;
        if (! $payment) {
            return back()->with('error', 'Data bukti pembayaran tidak ditemukan.');
        }

        DB::transaction(function () use ($request, $booking, $payment, $data) {
            $payment->update([
                'status' => 'rejected',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'rejection_reason' => $data['rejection_reason'],
                'rejection_note' => $data['rejection_note'] ?? null,
            ]);

            // Status pesanan tetap pending & payment_deadline TIDAK diperpanjang
            $booking->update([
                'payment_status' => 'rejected',
            ]);

            $booking->statusLogs()->create([
                'event' => 'payment_rejected',
                'from_status' => 'pending',
                'to_status' => 'pending',
                'actor_id' => $request->user()->id,
                'note' => $data['rejection_note'] ?: "Alasan: {$data['rejection_reason']}",
                'created_at' => now(),
            ]);
        });

        return back()->with('status', "Bukti bayar {$booking->code} ditolak. Penyewa dapat mengunggah ulang sebelum batas waktu.");
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $target = (string) $request->input('status');

        $allowedNext = match ($booking->status) {
            'pending' => ['cancelled'],
            'paid' => ['active'],
            'active' => ['done'],
            default => [],
        };

        if (! in_array($target, $allowedNext, true)) {
            return back()->with('error', "Status pesanan {$booking->code} tidak dapat diubah dari {$booking->status} ke {$target}.");
        }

        if ($target === 'active') {
            $rules = ['id_card_checked' => ['accepted']];

            if (! $booking->with_driver) {
                $rules['license_checked'] = ['accepted'];
            }

            if ($booking->deposit_amount > 0) {
                $rules['deposit_received'] = ['accepted'];
            }

            $request->validate($rules, [
                'id_card_checked.accepted' => 'Pastikan KTP asli penyewa sudah diperiksa.',
                'license_checked.accepted' => 'Pastikan SIM asli penyewa berlaku untuk sewa lepas kunci.',
                'deposit_received.accepted' => 'Pastikan uang deposit sudah diterima.',
            ]);
        }

        $oldStatus = $booking->status;

        DB::transaction(function () use ($request, $booking, $oldStatus, $target) {
            if ($target === 'cancelled') {
                $booking->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                    'cancel_reason' => 'admin',
                ]);
                $event = 'cancelled';
                $note = 'Dibatalkan oleh petugas';
            } elseif ($target === 'active') {
                $booking->update([
                    'status' => 'active',
                    'handed_over_at' => now(),
                    'handed_over_by' => $request->user()->id,
                ]);
                $booking->vehicle()->update(['status' => 'rented']);
                $event = 'handed_over';
                $note = 'Kendaraan diserahkan ke penyewa (checklist lengkap)';
            } else {
                $booking->update([
                    'status' => 'done',
                    'returned_at' => now(),
                    'returned_by' => $request->user()->id,
                ]);
                if ($booking->vehicle && $booking->vehicle->status !== 'service') {
                    $booking->vehicle->update(['status' => 'available']);
                }
                $event = 'returned';
                $note = 'Kendaraan dikembalikan dan pesanan selesai';
            }

            $booking->statusLogs()->create([
                'event' => $event,
                'from_status' => $oldStatus,
                'to_status' => $target,
                'actor_id' => $request->user()->id,
                'note' => $note,
                'created_at' => now(),
            ]);
        });

        return back()->with('status', "Status pesanan {$booking->code} berhasil diperbarui.");
    }

    public function document(Booking $booking, string $type): StreamedResponse
    {
        $path = match ($type) {
            'id_card' => $booking->id_card_image,
            'driver_license' => $booking->driver_license_image,
            default => null,
        };

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function paymentProof(Booking $booking): StreamedResponse
    {
        $path = $booking->payment?->proof_path;

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'no-store, private',
        ]);
    }
}