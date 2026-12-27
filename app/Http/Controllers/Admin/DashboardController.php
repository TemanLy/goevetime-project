<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
        public function index(): View
    {
        $pendingVerificationCount = Booking::query()
            ->where('status', 'pending')
            ->where('payment_status', 'waiting_verification')
            ->count();

        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();

        $upcomingBookings = Booking::query()
            ->with(['vehicle', 'location'])
            ->whereIn('status', ['paid', 'active'])
            ->where(function ($q) use ($today, $tomorrow) {
                $q->whereBetween('pickup_date', [$today, $tomorrow])
                    ->orWhereBetween('return_date', [$today, $tomorrow]);
            })
            ->orderBy('pickup_date')
            ->orderBy('pickup_time')
            ->take(6)
            ->get();

        $upcoming24hCount = $upcomingBookings->count();

        $allVehicles = Vehicle::query()->get(['type', 'status', 'name', 'plate_number', 'service_note']);

        $fleetCounts = [
            'total' => $allVehicles->count(),
            'available' => $allVehicles->where('status', 'available')->count(),
            'rented' => $allVehicles->where('status', 'rented')->count(),
            'service' => $allVehicles->where('status', 'service')->count(),
        ];

        $fleetByType = collect(['mobil' => 'Mobil', 'motor' => 'Motor'])->map(function ($label, $type) use ($allVehicles) {
            $group = $allVehicles->where('type', $type);
            $total = $group->count();

            return [
                'label' => $label,
                'total' => $total,
                'available' => $group->where('status', 'available')->count(),
                'rented' => $group->where('status', 'rented')->count(),
                'service' => $group->where('status', 'service')->count(),
            ];
        });

        $serviceVehicles = $allVehicles->where('status', 'service')->values();

        $monthlyQuery = Booking::query()
            ->whereIn('status', ['paid', 'active', 'done'])
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);

        $monthlyRevenue = (int) (clone $monthlyQuery)->sum('total_price');
        $monthlyOrderCount = (clone $monthlyQuery)->count();

        $recentBookings = Booking::query()
            ->with(['vehicle', 'user', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'pendingVerificationCount',
            'upcoming24hCount',
            'upcomingBookings',
            'fleetCounts',
            'fleetByType',
            'serviceVehicles',
            'monthlyRevenue',
            'monthlyOrderCount',
            'recentBookings',
        ));
    }
}