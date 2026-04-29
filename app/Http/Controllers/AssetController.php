<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::orderBy('code');

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $assets = $query->get();
        return view('assets.index', compact('assets'));
    }

    public function show(Asset $asset)
    {
        $logs = $asset->maintenanceLogs()->orderBy('maintenance_date', 'desc')->get();
        return view('assets.show', compact('asset', 'logs'));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:assets',
            'name' => 'required',
            'category' => 'required',
            'location' => 'required',
            'status' => 'required',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'description' => 'nullable',
        ]);

        Asset::create($validated);

        return redirect()->route('assets.index')->with('success', 'Aset berhasil ditambahkan!');
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'code' => 'required|unique:assets,code,' . $asset->id,
            'name' => 'required',
            'category' => 'required',
            'location' => 'required',
            'status' => 'required',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'description' => 'nullable',
        ]);

        $asset->update($validated);

        return redirect()->route('assets.index')->with('success', 'Aset berhasil diperbarui!');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus!');
    }
}
