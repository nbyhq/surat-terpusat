<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomingItemController;
use App\Http\Controllers\OfficeBoyController;
use App\Http\Controllers\PickupController;
use App\Http\Controllers\TenantController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('operator.dashboard')
        : redirect()->route('login');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'create'])
    ->name('login');

Route::post('/login', [AuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Seluruh fitur aplikasi hanya dapat digunakan oleh pengguna yang login.
Route::middleware('auth')
    ->prefix('operator')
    ->name('operator.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'operator'])
            ->name('dashboard');

        Route::get('/incoming-items', [IncomingItemController::class, 'index'])
            ->name('incoming-items.index');

        Route::get('/incoming-items/create', [IncomingItemController::class, 'create'])
            ->name('incoming-items.create');

        Route::post('/incoming-items', [IncomingItemController::class, 'store'])
            ->name('incoming-items.store');

        Route::resource('tenants', TenantController::class);
        Route::resource('office-boys', OfficeBoyController::class);

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');

        Route::get('/handovers', [PickupController::class, 'index'])
            ->name('handovers.index');

        Route::get('/handovers/{incomingItem}', [PickupController::class, 'show'])
            ->name('handovers.show');

        Route::post('/handovers/{incomingItem}', [PickupController::class, 'store'])
            ->name('handovers.store');

        Route::get('/pickup-records/{pickupRecord}/photo', [PickupController::class, 'photo'])
            ->name('pickup-records.photo');
    });
