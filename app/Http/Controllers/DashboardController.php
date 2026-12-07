<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Inspection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $assets = Asset::latest()->get();

        $totalAssets = $assets->count();
        $operationalCount = $assets->where('status', 'Operational')->count();
        $needsRepairCount = $assets->where('status', 'Needs Repair')->count();
        $maintenanceCount = $assets->where('status', 'Under Maintenance')->count();

        $totalInspections = Inspection::count();

        $recentInspections = Inspection::with(['asset', 'user'])
            ->latest('inspected_at')
            ->take(5)
            ->get();

        $attentionAssets = $assets->whereIn('status', ['Needs Repair', 'Under Maintenance'])
            ->take(5);

        return view('dashboard', compact(
            'assets',
            'totalAssets',
            'operationalCount',
            'needsRepairCount',
            'maintenanceCount',
            'totalInspections',
            'recentInspections',
            'attentionAssets'
        ));
    }
}
