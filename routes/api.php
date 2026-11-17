<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarrierController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\ExceptionController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\TrackingController;
use App\Models\Shipment;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public tracking lookup by shipment number (without needing credentials)
Route::get('/track/{number}', function (string $number) {
    $shipment = Shipment::with([
        'carrier', 'origin', 'destination', 'currentLocation',
        'items', 'trackingEvents.location', 'exceptions'
    ])->where('shipment_number', $number)->first();

    if (!$shipment) {
        return response()->json([
            'status' => 'error',
            'message' => 'Shipment not found with number ' . $number,
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => $shipment,
        'map_waypoints' => $shipment->getMapWaypoints(),
    ], 200);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Laravel Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Auth & Profile
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Dashboard Analytics
    Route::get('/dashboard', [DashboardApiController::class, 'index']);

    // Shipments (Slide 12)
    Route::get('/shipments', [ShipmentController::class, 'index']);
    Route::post('/shipments', [ShipmentController::class, 'store']);
    Route::get('/shipments/{id}', [ShipmentController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{id}', [ShipmentController::class, 'update']);
    Route::patch('/shipments/{id}/status', [ShipmentController::class, 'transitionStatus']);
    Route::delete('/shipments/{id}', [ShipmentController::class, 'destroy']);

    // Tracking (Slide 12)
    Route::get('/shipments/{id}/tracking', [TrackingController::class, 'index']);
    Route::post('/shipments/{id}/tracking', [TrackingController::class, 'store']);

    // Exceptions (Slide 12)
    Route::get('/shipments/{id}/exceptions', [ExceptionController::class, 'index']);
    Route::post('/shipments/{id}/exceptions', [ExceptionController::class, 'store']);
    Route::patch('/exceptions/{id}', [ExceptionController::class, 'update']);

    // Carriers (Slide 12)
    Route::get('/carriers', [CarrierController::class, 'index']);
    Route::post('/carriers', [CarrierController::class, 'store']);

    // Locations & Weather (Slide 12 & 9)
    Route::get('/locations', [LocationController::class, 'index']);
    Route::post('/locations', [LocationController::class, 'store']);
    Route::get('/locations/{id}/weather', [LocationController::class, 'weather']);
});
