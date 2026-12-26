<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $locations = Location::orderBy('id')->get();

        $pickupDate = $request->input('pickup_date', now()->toDateString());
        $returnDate = $request->input('return_date', now()->addDays(3)->toDateString());

        $query = Vehicle::query()
            ->with('images')
            ->published()
            ->where('status', '!=', 'service')
            ->whereDoesntHave('bookings', function ($q) use ($pickupDate, $returnDate) {
                $q->where(function ($statusQuery) {
                    $statusQuery->whereIn('status', ['paid', 'active'])
                        ->orWhere(function ($pendingQuery) {
                            $pendingQuery->where('status', 'pending')
                                ->where('payment_deadline', '>', now());
                        });
                })
                ->where('pickup_date', '<', $returnDate)
                ->where('return_date', '>', $pickupDate);
            });

        $activeFilters = [];

        if ($request->filled('vehicle_type')) {
            $type = $request->input('vehicle_type');
            $query->where('type', $type);
            $activeFilters[] = ['param' => 'vehicle_type', 'label' => 'Jenis: ' . ucfirst($type)];
        }

        $transmissions = array_filter((array) $request->input('transmission', []));
        if (! empty($transmissions)) {
            $query->whereIn('transmission', $transmissions);
            $activeFilters[] = [
                'param' => 'transmission',
                'label' => 'Transmisi: ' . implode(', ', array_map('ucfirst', $transmissions)),
            ];
        }

        if ($request->filled('min_price')) {
            $min = (int) $request->input('min_price');
            $query->where('price_per_day', '>=', $min);
            $activeFilters[] = ['param' => 'min_price', 'label' => 'Min Rp ' . number_format($min, 0, ',', '.')];
        }

        if ($request->filled('max_price')) {
            $max = (int) $request->input('max_price');
            $query->where('price_per_day', '<=', $max);
            $activeFilters[] = ['param' => 'max_price', 'label' => 'Maks Rp ' . number_format($max, 0, ',', '.')];
        }

        if ($request->filled('capacity')) {
            $capacity = (int) $request->input('capacity');
            $query->where('capacity', '>=', $capacity);
            $activeFilters[] = ['param' => 'capacity', 'label' => 'Min ' . $capacity . ' kursi'];
        }

        match ($request->input('sort', 'recommended')) {
            'price_asc' => $query->orderBy('price_per_day', 'asc'),
            'price_desc' => $query->orderBy('price_per_day', 'desc'),
            'newest' => $query->orderBy('year', 'desc'),
            default => $query->orderByRaw("CASE WHEN status = 'available' THEN 0 ELSE 1 END")->orderBy('id'),
        };

        $vehicles = $query->paginate(9);

        return view('pages.katalog', compact('vehicles', 'locations', 'activeFilters'));
    }

    public function show(Request $request, Vehicle $vehicle): View
    {
        abort_unless($vehicle->is_published, 404);

        $vehicle->load('images');
        $locations = Location::orderBy('id')->get();

        $pickupDate = $request->input('pickup_date', now()->toDateString());
        $returnDate = $request->input('return_date', now()->addDays(3)->toDateString());

        // Tentukan bulan kalender yang sedang dilihat
        try {
            $month = $request->filled('month')
                ? Carbon::createFromFormat('Y-m', $request->input('month'))->startOfMonth()
                : now()->startOfMonth();
        } catch (\Throwable) {
            $month = now()->startOfMonth();
        }

        $weeks = $this->buildCalendarWeeks($vehicle, $month, $pickupDate, $returnDate);

        $similarVehicles = Vehicle::query()
            ->with('images')
            ->published()
            ->where('type', $vehicle->type)
            ->where('status', '!=', 'service')
            ->where('id', '!=', $vehicle->id)
            ->take(3)
            ->get();

        return view('pages.detail', compact('vehicle', 'locations', 'month', 'weeks', 'similarVehicles'));
    }

    private function buildCalendarWeeks(Vehicle $vehicle, Carbon $month, string $pickupDate, string $returnDate): array
    {
        $calendarStart = $month->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $bookedRanges = $vehicle->bookings()
            ->where(function ($q) {
                $q->whereIn('status', ['paid', 'active'])
                    ->orWhere(function ($pending) {
                        $pending->where('status', 'pending')
                            ->where('payment_deadline', '>', now());
                    });
            })
            ->where('pickup_date', '<=', $calendarEnd->toDateString())
            ->where('return_date', '>=', $calendarStart->toDateString())
            ->get(['pickup_date', 'return_date']);

        $weeks = [];
        $cursor = $calendarStart->copy();

        while ($cursor->lte($calendarEnd)) {
            $week = [];

            for ($i = 0; $i < 7; $i++) {
                $dateStr = $cursor->toDateString();
                $isBooked = $bookedRanges->contains(
                    fn ($b) => $dateStr >= $b->pickup_date->toDateString()
                        && $dateStr <= $b->return_date->toDateString()
                );

                $status = 'available';
                if ($isBooked) {
                    $status = 'booked';
                } elseif ($dateStr >= $pickupDate && $dateStr <= $returnDate) {
                    $status = 'selected';
                }

                $week[] = [
                    'number' => $cursor->day,
                    'outside' => $cursor->month !== $month->month,
                    'status' => $status,
                ];

                $cursor->addDay();
            }

            $weeks[] = $week;
        }

        return $weeks;
    }
}