<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $metrics = $this->dashboardService->getMetrics($request->user());

        return response()->json([
            'status' => 'success',
            'data' => $metrics,
        ], 200);
    }
}
