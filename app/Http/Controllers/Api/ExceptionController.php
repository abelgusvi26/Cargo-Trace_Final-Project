<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentExceptionRequest;
use App\Http\Requests\UpdateShipmentExceptionRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExceptionController extends Controller
{
    public function __construct(
        protected ExceptionService $exceptionService
    ) {}

    /**
     * List exceptions for a shipment.
     * GET /api/shipments/{id}/exceptions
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
                'message' => 'Unauthorized to access exceptions for this shipment.',
            ], 403);
        }

        $exceptions = $shipment->exceptions()
            ->with(['creator', 'resolver'])
            ->latest('detected_at')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $exceptions,
        ], 200);
    }

    /**
     * Log a new exception for a shipment.
     * POST /api/shipments/{id}/exceptions
     */
    public function store(StoreShipmentExceptionRequest $request, string $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Shipment not found.',
            ], 404);
        }

        if ($request->user()->cannot('logException', $shipment)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. Only operators or administrators can log exceptions.',
            ], 403);
        }

        $exception = $this->exceptionService->logException(
            $shipment,
            $request->validated(),
            $request->user()
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Operational exception logged successfully.',
            'data' => $exception->load(['creator', 'resolver']),
        ], 201);
    }

    /**
     * Update exception status and resolution details.
     * PATCH /api/exceptions/{id}
     */
    public function update(UpdateShipmentExceptionRequest $request, string $id): JsonResponse
    {
        $exception = ShipmentException::with('shipment')->find($id);
        if (!$exception) {
            return response()->json([
                'status' => 'error',
                'message' => 'Exception record not found.',
            ], 404);
        }

        if ($request->user()->cannot('update', $exception)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to update this exception.',
            ], 403);
        }

        $updated = $this->exceptionService->updateExceptionStatus(
            $exception,
            $request->validated(),
            $request->user()
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Exception record updated successfully.',
            'data' => $updated->load(['creator', 'resolver']),
        ], 200);
    }
}
