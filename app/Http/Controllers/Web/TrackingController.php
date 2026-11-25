<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\TrackingService;
use App\Services\WeatherGeocodingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function __construct(
        protected TrackingService $trackingService,
        protected WeatherGeocodingService $weatherService
    ) {}

    /**
     * Add tracking event from the web UI.
     */
    public function store(StoreTrackingEventRequest $request, string $shipmentId): RedirectResponse
    {
        $shipment = Shipment::findOrFail($shipmentId);
        $this->authorize('addTracking', $shipment);

        $validated = $request->validated();

        if (!empty($validated['location_id']) && (empty($validated['latitude']) || empty($validated['longitude']))) {
            $loc = Location::find($validated['location_id']);
            if ($loc) {
                $validated['latitude'] = $loc->latitude;
                $validated['longitude'] = $loc->longitude;
                if (empty($validated['location_name'])) {
                    $validated['location_name'] = $loc->name;
                }
            }
        }

        $this->trackingService->addTrackingEvent(
            $shipment,
            $validated,
            $request->user()
        );

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', 'New tracking checkpoint recorded.');
    }

    /**
     * Public tracking page accessible without login.
     */
    public function publicTrack(Request $request): View
    {
        $number = trim($request->get('number', ''));
        $shipment = null;
        $weatherData = null;
        $weatherSafety = null;

        if (!empty($number)) {
            $shipment = Shipment::with([
                'carrier', 'origin', 'destination', 'currentLocation',
                'items', 'trackingEvents.location', 'exceptions'
            ])->where('shipment_number', $number)->first();

            if ($shipment) {
                $lat = $shipment->current_latitude ?? ($shipment->origin ? $shipment->origin->latitude : null);
                $lng = $shipment->current_longitude ?? ($shipment->origin ? $shipment->origin->longitude : null);
                if ($lat && $lng) {
                    $weatherData = $this->weatherService->getWeather((float)$lat, (float)$lng);
                }
                $weatherSafety = $this->weatherService->evaluateTravelSafety(
                    $weatherData ?? ['condition' => 'Clear', 'windspeed_kmh' => 12, 'temperature_c' => 28],
                    $shipment->transport_mode ?? 'SEA'
                );
            }
        }

        return view('tracking.public', compact('shipment', 'number', 'weatherData', 'weatherSafety'));
    }
}
