<?php

use App\Http\Controllers\Web\ApiDocsController;
use App\Http\Controllers\Web\AuditLogController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CarrierController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ExceptionController;
use App\Http\Controllers\Web\LocationController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\ShipmentController;
use App\Http\Controllers\Web\TrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('track.public');
})->name('home');

// Language switcher (EN / ID)
Route::get('/locale/{lang}', function (string $lang) {
    if (in_array($lang, ['en', 'id'], true)) {
        session(['locale' => $lang]);
        cookie()->queue(cookie('cargo_locale', $lang, 60 * 24 * 30));
    }
    return back();
})->name('locale.switch');

Route::get('/track', [TrackingController::class, 'publicTrack'])->name('track.public');

// Interactive REST API Explorer & Documentation
Route::get('/api-docs', [ApiDocsController::class, 'index'])->name('api.docs');
Route::get('/api-docs/postman', [ApiDocsController::class, 'downloadPostman'])->name('api.docs.postman');

// Authentication routes (Three Distinct Portals: Admin, Operator, Customer)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login/{portal}', [AuthController::class, 'showLogin'])->whereIn('portal', ['admin', 'operator', 'customer'])->name('login.portal');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/login/{portal}', [AuthController::class, 'login'])->whereIn('portal', ['admin', 'operator', 'customer'])->name('login.portal.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Application Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipments Lifecycle & Management
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/export/csv', [ShipmentController::class, 'exportCsv'])->name('shipments.export.csv');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{id}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::get('/shipments/{id}/print', [ShipmentController::class, 'printWaybill'])->name('shipments.print');
    Route::get('/shipments/{id}/edit', [ShipmentController::class, 'edit'])->name('shipments.edit');
    Route::put('/shipments/{id}', [ShipmentController::class, 'update'])->name('shipments.update');
    Route::post('/shipments/{id}/pay', [ShipmentController::class, 'processPayment'])->name('shipments.pay');
    Route::patch('/shipments/{id}/status', [ShipmentController::class, 'transitionStatus'])->name('shipments.status');
    Route::patch('/shipments/{id}/weather-safety', [ShipmentController::class, 'updateWeatherStatus'])->name('shipments.weather-safety');
    Route::delete('/shipments/{id}', [ShipmentController::class, 'destroy'])->name('shipments.destroy');

    // Tracking Checkpoints
    Route::post('/shipments/{id}/tracking', [TrackingController::class, 'store'])->name('shipments.tracking.store');

    // Exceptions
    Route::get('/exceptions', [ExceptionController::class, 'index'])->name('exceptions.index');
    Route::post('/shipments/{id}/exceptions', [ExceptionController::class, 'store'])->name('shipments.exceptions.store');
    Route::patch('/exceptions/{id}', [ExceptionController::class, 'update'])->name('exceptions.update');

    // Carriers (Admin / Operator)
    Route::get('/carriers', [CarrierController::class, 'index'])->name('carriers.index');
    Route::post('/carriers', [CarrierController::class, 'store'])->name('carriers.store');
    Route::patch('/carriers/{id}', [CarrierController::class, 'update'])->name('carriers.update');

    // Locations & Maritime Hubs
    Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
    Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
    Route::get('/locations/{id}', [LocationController::class, 'show'])->name('locations.show');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Audit Trail (Administrator only)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});
