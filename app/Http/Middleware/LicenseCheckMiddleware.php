<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Setting;
use Symfony\Component\HttpFoundation\Response;

class LicenseCheckMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip license check for the activation page and assets
        if ($request->is('license*') || $request->is('logout') || $request->is('login')) {
            return $next($request);
        }

        $licenseKey = Setting::where('key', 'license_key')->first();

        // Valid key for this demo: HARWAT-PREMIUM-2026
        if (!$licenseKey || $licenseKey->value !== 'HARWAT-PREMIUM-2026') {
            return redirect()->route('license.activate');
        }

        return $next($request);
    }
}
