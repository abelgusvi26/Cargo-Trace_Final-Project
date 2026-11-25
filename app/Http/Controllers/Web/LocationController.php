<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Models\Location;
use App\Services\WeatherGeocodingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(
        protected WeatherGeocodingService $weatherService
    ) {}

    public function index(): View
    {
        $locations = Location::withCount(['originShipments', 'destinationShipments'])->orderBy('country')->orderBy('city')->paginate(15);
        $allLocations = Location::withCount(['originShipments', 'destinationShipments'])->orderBy('name')->get();

        return view('locations.index', compact('locations', 'allLocations'));
    }

    public function store(StoreLocationRequest $request): RedirectResponse
    {
        $location = Location::create($request->validated());

        return redirect()->route('locations.index')
            ->with('success', "Location {$location->name} ({$location->code}) added.");
    }

    public function show(string $id): View
    {
        $location = Location::findOrFail($id);
        $weather = $this->weatherService->getWeather((float)$location->latitude, (float)$location->longitude);

        return view('locations.show', compact('location', 'weather'));
    }
}
