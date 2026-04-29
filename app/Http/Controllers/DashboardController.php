<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Asset;
use App\Models\MaintenanceLog;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAssets = Asset::count();
        $activeMaintenance = Asset::where('status', 'maintenance')->count();
        $brokenAssets = Asset::where('status', 'broken')->count();
        
        $categories = Asset::select('category', \DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get();
            
        $recentActivities = MaintenanceLog::with('asset')
            ->orderBy('maintenance_date', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalAssets', 
            'activeMaintenance', 
            'brokenAssets', 
            'categories', 
            'recentActivities'
        ));
    }
}
