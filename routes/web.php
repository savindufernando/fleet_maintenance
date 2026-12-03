<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MaintenanceRecordController as AdminMaintenanceRecordController;
use App\Http\Controllers\Admin\ServicePartController as AdminServicePartController;
use App\Http\Controllers\Admin\TechnicianController as AdminTechnicianController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use App\Http\Controllers\Technician\AuthController as TechnicianAuthController;
use App\Http\Controllers\Technician\DashboardController as TechnicianDashboardController;
use App\Http\Controllers\Technician\MaintenanceRecordController as TechnicianMaintenanceRecordController;
use App\Http\Controllers\Technician\ServicePartController as TechnicianServicePartController;
use App\Http\Controllers\Technician\VehicleController as TechnicianVehicleController;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('technician.login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::middleware('auth:admin')->group(function (): void {
        Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/technicians', [AdminTechnicianController::class, 'index'])->name('technicians.index');
        Route::get('/technicians/create', [AdminTechnicianController::class, 'create'])->name('technicians.create');
        Route::post('/technicians', [AdminTechnicianController::class, 'store'])->name('technicians.store');

        Route::get('/service-parts', [AdminServicePartController::class, 'index'])->name('service-parts.index');
        Route::get('/service-parts/create', [AdminServicePartController::class, 'create'])->name('service-parts.create');
        Route::post('/service-parts', [AdminServicePartController::class, 'store'])->name('service-parts.store');

        Route::get('/vehicles', [AdminVehicleController::class, 'index'])->name('vehicles.index');
        Route::get('/maintenance-records', [AdminMaintenanceRecordController::class, 'index'])
            ->name('maintenance-records.index');
        Route::get('/maintenance-records/{maintenanceRecord}', [AdminMaintenanceRecordController::class, 'show'])
            ->name('maintenance-records.show');
    });
});

Route::get('/technician/login', [TechnicianAuthController::class, 'create'])->name('technician.login');
Route::post('/technician/login', [TechnicianAuthController::class, 'store'])
    ->middleware('throttle:login')
    ->name('technician.login.store');

Route::middleware('auth:technician')->group(function (): void {
    Route::get('/technician/dashboard', [TechnicianDashboardController::class, 'index'])
        ->name('technician.dashboard');
    Route::post('/technician/logout', [TechnicianAuthController::class, 'destroy'])->name('technician.logout');

    Route::post('/vehicles', [TechnicianVehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/service-parts', [TechnicianServicePartController::class, 'index'])->name('service-parts.index');
    Route::get('/records', [TechnicianMaintenanceRecordController::class, 'index'])->name('records.index');
    Route::post('/records', [TechnicianMaintenanceRecordController::class, 'store'])->name('records.store');
    Route::get('/records/{maintenanceRecord}', [TechnicianMaintenanceRecordController::class, 'show'])
        ->name('records.show');
    Route::put('/records/{maintenanceRecord}', [TechnicianMaintenanceRecordController::class, 'update'])
        ->name('records.update');
    Route::patch('/records/{maintenanceRecord}', [TechnicianMaintenanceRecordController::class, 'update'])
        ->name('records.partial-update');
    Route::delete('/records/{maintenanceRecord}', [TechnicianMaintenanceRecordController::class, 'destroy'])
        ->name('records.destroy');
    Route::post('/records/{maintenanceRecord}/service-parts', [
        TechnicianMaintenanceRecordController::class,
        'attachServicePart',
    ])->name('records.service-parts.store');
});

Route::middleware(['auth'])->group(function (): void {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/security', [SecurityController::class, 'edit'])
        ->middleware(RequirePassword::class)
        ->name('security.edit');

    Route::put('settings/password', [SecurityController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('user-password.update');

    Route::inertia('settings/appearance', 'settings/appearance')->name('appearance.edit');
});

Route::get('.well-known/passkey-endpoints', function () {
    return response()->json([
        'enroll' => route('security.edit'),
        'manage' => route('security.edit'),
    ]);
})->name('well-known.passkeys');
