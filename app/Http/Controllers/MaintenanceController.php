<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MaintenanceLog;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $logs = MaintenanceLog::with('asset')->orderBy('maintenance_date', 'desc')->get();
        return view('maintenance.index', compact('logs'));
    }

    public function create()
    {
        $assets = Asset::all();
        return view('maintenance.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'technician_name' => 'required',
            'maintenance_date' => 'required|date',
            'type' => 'required',
            'description' => 'required',
            'cost' => 'required|numeric',
        ]);

        MaintenanceLog::create($validated);

        // Optional: Update asset status if needed
        // $asset = Asset::find($request->asset_id);
        // $asset->update(['status' => 'good']); 

        return redirect()->route('maintenance.index')->with('success', 'Riwayat perawatan berhasil dicatat!');
    }

    public function edit(MaintenanceLog $maintenance)
    {
        $assets = Asset::all();
        return view('maintenance.edit', compact('maintenance', 'assets'));
    }

    public function update(Request $request, MaintenanceLog $maintenance)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'technician_name' => 'required',
            'maintenance_date' => 'required|date',
            'type' => 'required',
            'description' => 'required',
            'cost' => 'required|numeric',
        ]);

        $maintenance->update($validated);

        return redirect()->route('maintenance.index')->with('success', 'Riwayat perawatan diperbarui!');
    }

    public function destroy(MaintenanceLog $maintenance)
    {
        $maintenance->delete();
        return redirect()->route('maintenance.index')->with('success', 'Catatan perawatan dihapus!');
    }
}
