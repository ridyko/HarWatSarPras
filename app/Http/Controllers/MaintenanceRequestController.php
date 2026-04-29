<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;

class MaintenanceRequestController extends Controller
{
    public function index()
    {
        $requests = MaintenanceRequest::with('asset')->orderBy('created_at', 'desc')->get();
        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        $assets = Asset::all();
        return view('requests.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'requester_name' => 'required',
            'department' => 'required',
            'issue_description' => 'required',
            'priority' => 'required',
        ]);

        MaintenanceRequest::create($validated);

        return redirect()->route('requests.index')->with('success', 'Permintaan perawatan telah dikirim!');
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->update(['status' => $request->status]);
        return back()->with('success', 'Status permintaan diperbarui!');
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->delete();
        return redirect()->route('requests.index')->with('success', 'Permintaan dihapus.');
    }
}
