<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Models\Shipment;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function __construct(
        protected TrackingService $trackingService,
        protected ShipmentService $shipmentService
    ) {}

    /**
     * Get historical tracking events for a shipment in chronological order.
     * GET /api/shipments/{id}/tracking
     */
    public function index(Request $request, string $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Shipment not found.',
            ], 404);
        }

        if ($request->user()->cannot('view', $shipment)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to access this tracking history.',
            ], 403);
        }

        $events = $shipment->trackingEvents()
            ->with(['location', 'creator'])
            ->orderBy('event_time', 'asc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'shipment_number' => $shipment->shipment_number,
                'current_status' => $shipment->current_status,
                'current_location' => $shipment->currentLocation ? $shipment->currentLocation->name : null,
                'events' => $events,
            ],
        ], 200);
    }

    /**
     * Add a new tracking event checkpoint to the shipment.
     * POST /api/shipments/{id}/tracking
     */
    public function store(StoreTrackingEventRequest $request, string $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Shipment not found.',
            ], 404);
        }

        if ($request->user()->cannot('addTracking', $shipment)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. Only operators or administrators can add tracking events.',
            ], 403);
        }

        $validated = $request->validated();

        // If update_status is specified and differs from current status, handle status transition
        if (!empty($validated['update_status']) && $validated['update_status'] !== $shipment->current_status) {
            $shipment = $this->shipmentService->transitionStatus(
                $shipment,
                $validated['update_status'],
                $validated,
                $request->user()
            );
            $event = $shipment->latestTrackingEvent;
        } else {
            $event = $this->trackingService->addTrackingEvent(
                $shipment,
                $validated,
                $request->user()
            );
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Tracking event recorded successfully.',
            'data' => $event->load(['location', 'creator']),
        ], 201);
    }
}
