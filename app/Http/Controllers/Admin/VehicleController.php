<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $rawCounts = Vehicle::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'all' => $rawCounts->sum(),
            'available' => $rawCounts['available'] ?? 0,
            'rented' => $rawCounts['rented'] ?? 0,
            'service' => $rawCounts['service'] ?? 0,
        ];

        $query = Vehicle::query()->with('images')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('plate_number', 'like', "%{$keyword}%");
            });
        }

        $vehicles = $query->paginate(10);

        $editingVehicle = $request->filled('edit')
            ? Vehicle::with('images')->find($request->input('edit'))
            : null;

        $rawTypeCounts = Vehicle::query()
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $typeCounts = [
            'mobil' => $rawTypeCounts['mobil'] ?? 0,
            'motor' => $rawTypeCounts['motor'] ?? 0,
        ];

        return view('admin.kendaraan', compact('vehicles', 'statusCounts', 'typeCounts', 'editingVehicle'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateVehicle($request);

        DB::transaction(function () use ($request, $data) {
            $vehicle = Vehicle::create($data);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('vehicles', 'public');
                    $vehicle->images()->create([
                        'path' => $path,
                        'sort_order' => $index,
                    ]);
                }
            }
        });

        return redirect()->route('admin.vehicles.index')
            ->with('status', "Kendaraan {$data['name']} berhasil ditambahkan.");
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $data = $this->validateVehicle($request, $vehicle);

        // Status 'rented' dikendalikan otomatis oleh siklus pesanan
        if ($vehicle->status === 'rented') {
            $data['status'] = 'rented';
        }

        DB::transaction(function () use ($request, $vehicle, $data) {
            $vehicle->update($data);

            if ($request->hasFile('images')) {
                $existingCount = $vehicle->images()->count();
                foreach ($request->file('images') as $offset => $image) {
                    if ($existingCount + $offset >= 6) {
                        break;
                    }
                    $path = $image->store('vehicles', 'public');
                    $vehicle->images()->create([
                        'path' => $path,
                        'sort_order' => $existingCount + $offset,
                    ]);
                }
            }
        });

        return redirect()->route('admin.vehicles.index')
            ->with('status', "Data kendaraan {$vehicle->name} berhasil diperbarui.");
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $hasActiveBooking = $vehicle->bookings()
            ->whereIn('status', ['paid', 'active'])
            ->exists();

        if ($hasActiveBooking) {
            return back()->with('error', "Unit {$vehicle->name} ({$vehicle->plate_number}) masih memiliki pesanan dibayar atau sedang berjalan.");
        }

        $name = $vehicle->name;
        $vehicle->delete(); // Soft delete: riwayat pesanan lama tetap aman

        return redirect()->route('admin.vehicles.index')
            ->with('status', "Kendaraan {$name} berhasil dihapus dari armada.");
    }

    private function validateVehicle(Request $request, ?Vehicle $vehicle = null): array
    {
        $request->merge([
            'plate_number' => strtoupper(trim((string) $request->input('plate_number'))),
        ]);

        $maxYear = now()->year + 1;

        $validated = $request->validate([
            'type' => ['required', Rule::in(['mobil', 'motor'])],
            'category' => ['required', 'string', 'max:30'],
            'name' => ['required', 'string', 'max:80'],
            'year' => ['required', 'integer', 'min:2010', "max:{$maxYear}"],
            'color' => ['nullable', 'string', 'max:40'],
            'plate_number' => [
                'required',
                'string',
                'max:15',
                Rule::unique('vehicles', 'plate_number')->ignore($vehicle?->id),
            ],
            'plate_expiry' => ['required', 'regex:/^(0[1-9]|1[0-2])\.\d{2}$/'],
            'transmission' => ['required', Rule::in(['manual', 'matic'])],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'fuel_type' => ['required', Rule::in(['bensin', 'solar', 'listrik'])],
            'engine_cc' => ['nullable', 'integer', 'min:50', 'max:5000'],
            'luggage' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price_per_day' => ['required', 'integer', 'min:10000'],
            'deposit_amount' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['available', 'service'])],
            'service_note' => ['required_if:status,service', 'nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'plate_number.unique' => 'Nomor pelat ini sudah terdaftar di armada.',
            'plate_expiry.regex' => 'Masa berlaku pelat harus format MM.YY (contoh: 09.27).',
            'service_note.required_if' => 'Isi catatan servis saat status unit dipilih Servis.',
        ]);

        unset($validated['images']);
        $validated['is_published'] = $request->boolean('is_published');
        if ($validated['status'] !== 'service') {
            $validated['service_note'] = null;
        }

        return $validated;
    }
}