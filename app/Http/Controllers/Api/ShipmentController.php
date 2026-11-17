<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService
    ) {}

    /**
     * List shipments with server-side filtering, sorting, and pagination.
     * GET /api/shipments
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Shipment::query()
            ->accessibleBy($user)
            ->with(['carrier', 'origin', 'destination', 'customer', 'currentLocation'])
            ->filter($request->only([
                'search', 'status', 'carrier_id', 'origin_id', 'destination_id',
                'delay_status', 'from_date', 'to_date'
            ]));

        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_dir', 'desc');
        $allowedSorts = ['created_at', 'expected_departure', 'expected_arrival', 'current_status', 'shipment_number'];

        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDirection === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $perPage = (int) $request->get('per_page', 15);
        $shipments = $query->paginate(min(max($perPage, 5), 100));

        return response()->json([
            'status' => 'success',
            'data' => $shipments->items(),
            'meta' => [
                'current_page' => $shipments->currentPage(),
                'last_page' => $shipments->lastPage(),
                'per_page' => $shipments->perPage(),
                'total' => $shipments->total(),
            ],
        ], 200);
    }

    /**
     * Create a new shipment.
     * POST /api/shipments
     */
    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $shipment = $this->shipmentService->createShipment(
            $request->validated(),
            $request->user(),
            $request->input('items', [])
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Shipment created successfully.',
            'data' => $shipment,
        ], 201);
    }

    /**
     * Get shipment details with full relations, tracking timeline, and route map data.
     * GET /api/shipments/{id}
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $shipment = Shipment::with([
            'customer', 'carrier', 'origin', 'destination', 'currentLocation',
            'items', 'trackingEvents.location', 'trackingEvents.creator',
            'exceptions.creator', 'exceptions.resolver'
        ])->find($id);

        if (!$shipment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Shipment not found.',
            ], 404);
        }

        if ($request->user()->cannot('view', $shipment)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. You do not have permission to view this shipment.',
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'data' => $shipment,
            'map_waypoints' => $shipment->getMapWaypoints(),
        ], 200);
    }

    /**
     * Update shipment metadata.
     * PUT/PATCH /api/shipments/{id}
     */
    public function update(UpdateShipmentRequest $request, string $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Shipment not found.',
            ], 404);
        }

        if ($request->user()->cannot('update', $shipment)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. Only operators or administrators can update shipments.',
            ], 403);
        }

        $updated = $this->shipmentService->updateShipment($shipment, $request->validated(), $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Shipment updated successfully.',
            'data' => $updated,
        ], 200);
    }

    /**
     * Transition shipment status through lifecycle business rules.
     * PATCH /api/shipments/{id}/status
     */
    public function transitionStatus(Request $request, string $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Shipment not found.',
            ], 404);
        }

        if ($request->user()->cannot('update', $shipment)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to update shipment status.',
            ], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string'],
            'location_name' => ['nullable', 'string', 'max:191'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string', 'max:1000'],
            'event_time' => ['nullable', 'date'],
            'estimated_arrival' => ['nullable', 'date'],
        ]);

        $updated = $this->shipmentService->transitionStatus(
            $shipment,
            $validated['status'],
            $validated,
            $request->user()
        );

        return response()->json([
            'status' => 'success',
            'message' => "Shipment status successfully updated to {$updated->current_status}.",
            'data' => $updated,
        ], 200);
    }

    /**
     * Soft delete shipment.
     * DELETE /api/shipments/{id}
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Shipment not found.',
            ], 404);
        }

        if ($request->user()->cannot('delete', $shipment)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. Only administrators can delete shipments.',
            ], 403);
        }

        $this->shipmentService->deleteShipment($shipment, $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Shipment deleted successfully.',
        ], 200);
    }
}
