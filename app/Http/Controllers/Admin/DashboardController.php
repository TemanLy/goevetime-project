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

        $upcoming24hCount = Booking::query()
            ->whereIn('status', ['paid', 'active'])
            ->where(function ($q) use ($today, $tomorrow) {
                $q->whereBetween('pickup_date', [$today, $tomorrow])
                    ->orWhereBetween('return_date', [$today, $tomorrow]);
            })
            ->count();

        $fleetRaw = Vehicle::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $fleetCounts = [
            'total' => $fleetRaw->sum(),
            'available' => $fleetRaw['available'] ?? 0,
            'rented' => $fleetRaw['rented'] ?? 0,
            'service' => $fleetRaw['service'] ?? 0,
        ];

        $monthlyRevenue = (int) Booking::query()
            ->whereIn('status', ['paid', 'active', 'done'])
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total_price');

        $recentBookings = Booking::query()
            ->with(['vehicle', 'user', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'pendingVerificationCount',
            'upcoming24hCount',
            'fleetCounts',
            'monthlyRevenue',
            'recentBookings',
        ));
    }
}