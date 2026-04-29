<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class LicenseController extends Controller
{
    public function showActivate()
    {
        return view('license.activate');
    }

    public function activate(Request $request)
    {
        $request->validate([
            'license_key' => 'required|string',
        ]);

        // Simple validation logic
        if ($request->license_key === 'HARWAT-PREMIUM-2026') {
            Setting::updateOrCreate(
                ['key' => 'license_key'],
                ['value' => $request->license_key]
            );

            return redirect()->route('dashboard')->with('success', 'Aplikasi berhasil diaktivasi!');
        }

        return back()->with('error', 'Kunci lisensi tidak valid. Silakan hubungi pengembang.');
    }
}
