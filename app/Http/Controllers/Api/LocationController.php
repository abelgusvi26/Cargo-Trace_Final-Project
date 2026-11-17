<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Models\Location;
use App\Services\WeatherGeocodingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function __construct(
        protected WeatherGeocodingService $weatherService
    ) {}

    /**
     * List all logistics hubs / ports / airports.
     * GET /api/locations
     */
    public function index(Request $request): JsonResponse
    {
        $locations = Location::query()
            ->when($request->filled('type'), fn($q) => $q->where('type', $request->type))
            ->orderBy('country')
            ->orderBy('city')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $locations,
        ], 200);
    }

    /**
     * Create a new location.
     * POST /api/locations
     */
    public function store(StoreLocationRequest $request): JsonResponse
    {
        $location = Location::create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Location created successfully.',
            'data' => $location,
        ], 201);
    }

    /**
     * Fetch live maritime / meteorological weather conditions for a location.
     * GET /api/locations/{id}/weather
     */
    public function weather(string $id): JsonResponse
    {
        $location = Location::find($id);
        if (!$location) {
            return response()->json([
                'status' => 'error',
                'message' => 'Location not found.',
            ], 404);
        }

        $weather = $this->weatherService->getWeather(
            (float) $location->latitude,
            (float) $location->longitude
        );

        return response()->json([
            'status' => 'success',
            'location' => [
                'id' => $location->id,
                'name' => $location->name,
                'city' => $location->city,
                'country' => $location->country,
                'coordinates' => [
                    'lat' => (float) $location->latitude,
                    'lng' => (float) $location->longitude,
                ],
            ],
            'weather' => $weather,
        ], 200);
    }
}
