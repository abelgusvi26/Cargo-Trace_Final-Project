<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarrierRequest;
use App\Models\Carrier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    /**
     * List all active carriers.
     * GET /api/carriers
     */
    public function index(Request $request): JsonResponse
    {
        $carriers = Carrier::query()
            ->when($request->boolean('active_only', true), fn($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $carriers,
        ], 200);
    }

    /**
     * Create a new carrier.
     * POST /api/carriers
     */
    public function store(StoreCarrierRequest $request): JsonResponse
    {
        $carrier = Carrier::create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Carrier created successfully.',
            'data' => $carrier,
        ], 201);
    }
}
