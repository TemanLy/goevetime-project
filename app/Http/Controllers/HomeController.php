<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Vehicle;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $locations = Location::orderBy('id')->get();

        $popularVehicles = Vehicle::query()
            ->with('images')
            ->published()
            ->where('status', '!=', 'service')
            ->orderByRaw("CASE WHEN status = 'available' THEN 0 ELSE 1 END")
            ->take(6)
            ->get();

        $categoryCounts = Vehicle::query()
            ->published()
            ->where('status', '!=', 'service')
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return view('pages.index', compact('locations', 'popularVehicles', 'categoryCounts'));
    }
}