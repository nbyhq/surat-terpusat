<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomingItemController;
use App\Http\Controllers\OfficeBoyController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PickupController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportPageController;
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
    ->middleware('throttle:login')
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Seluruh fitur aplikasi hanya dapat digunakan oleh pengguna yang login.
Route::middleware(['auth', 'active', 'auth.session'])
    ->prefix('operator')
    ->name('operator.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'operator'])
            ->name('dashboard');

        Route::get('/password', [PasswordController::class, 'edit'])
            ->name('password.edit');

        Route::put('/password', [PasswordController::class, 'update'])
            ->middleware('throttle:5,1')
            ->name('password.update');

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

        Route::get('/reports', [ReportPageController::class, 'index'])->name('reports.index');
        Route::get('/reports/documents', [ReportPageController::class, 'documents'])->name('reports.documents');
        Route::get('/reports/units', [ReportPageController::class, 'units'])->name('reports.units');
        Route::get('/reports/preview', [ReportPageController::class, 'preview'])->name('reports.preview');

        Route::get('/reports/export', [ReportController::class, 'export'])
            ->name('reports.export');

        Route::get('/handovers', [PickupController::class, 'index'])
            ->name('handovers.index');

        Route::post('/handovers/bulk/prepare', [PickupController::class, 'prepareBulk'])
            ->name('handovers.bulk.prepare');

        Route::get('/handovers/bulk', [PickupController::class, 'createBulk'])
            ->name('handovers.bulk.create');

        Route::post('/handovers/bulk/complete', [PickupController::class, 'storeBulk'])
            ->name('handovers.bulk.store');

        Route::get('/handovers/{incomingItem}', [PickupController::class, 'show'])
            ->name('handovers.show');

        Route::post('/handovers/{incomingItem}', [PickupController::class, 'store'])
            ->name('handovers.store');

        Route::get('/pickup-records/{pickupRecord}/photo', [PickupController::class, 'photo'])
            ->name('pickup-records.photo');
    });
