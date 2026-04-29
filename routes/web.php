<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\LicenseController;
use Illuminate\Support\Facades\Route;

Route::get('/license/activate', [LicenseController::class, 'showActivate'])->name('license.activate');
Route::post('/license/activate', [LicenseController::class, 'activate'])->name('license.store');

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard - Access for all roles
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Module Laporan - Super Admin & Manager only
    Route::middleware(['role:super_admin,manager'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    // 2. Module Maintenance - Super Admin, Manager, Teknisi
    Route::middleware(['role:super_admin,manager,teknisi'])->group(function () {
        Route::resource('maintenance', MaintenanceController::class);
    });

    // 3. Module Assets
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');

    // Only Super Admin & Manager can manage assets
    Route::middleware(['role:super_admin,manager'])->group(function () {
        Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
        Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
        Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
        Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
    });
    
    // View details (Must be after specific /assets/ routes)
    Route::get('/assets/{asset}', [AssetController::class, 'show'])->name('assets.show');

    // 4. Module Requests (Helpdesk)
    Route::get('/requests', [MaintenanceRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/create', [MaintenanceRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [MaintenanceRequestController::class, 'store'])->name('requests.store');
    
    // Only Super Admin, Manager, & Teknisi can update status or delete requests
    Route::middleware(['role:super_admin,manager,teknisi'])->group(function () {
        Route::patch('/requests/{maintenanceRequest}', [MaintenanceRequestController::class, 'update'])->name('requests.update');
        Route::delete('/requests/{maintenanceRequest}', [MaintenanceRequestController::class, 'destroy'])->name('requests.destroy');
    });

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
