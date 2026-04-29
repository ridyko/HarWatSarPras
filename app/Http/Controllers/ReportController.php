<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Asset;
use App\Models\MaintenanceLog;
use App\Models\MaintenanceRequest;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->input('to', now()->format('Y-m-d'));

        // 1. Total Spending
        $totalCost = MaintenanceLog::whereBetween('maintenance_date', [$from, $to])->sum('cost');

        // 2. Asset Breakdown
        $categorySummary = Asset::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get();

        // 3. Maintenance Frequency (Top 5)
        $topAssets = MaintenanceLog::select('asset_id', DB::raw('count(*) as total_count'), DB::raw('sum(cost) as total_cost'))
            ->with('asset')
            ->whereBetween('maintenance_date', [$from, $to])
            ->groupBy('asset_id')
            ->orderBy('total_count', 'desc')
            ->take(5)
            ->get();

        // 4. Request Stats
        $requestStats = MaintenanceRequest::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        // 5. All Maintenance Logs for full report
        $allLogs = MaintenanceLog::with('asset')
            ->whereBetween('maintenance_date', [$from, $to])
            ->orderBy('maintenance_date', 'desc')
            ->get();

        return view('reports.index', compact(
            'totalCost', 
            'categorySummary', 
            'topAssets', 
            'requestStats',
            'allLogs',
            'from',
            'to'
        ));
    }
}
