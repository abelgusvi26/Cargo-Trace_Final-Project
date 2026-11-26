<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function index(Request $request): View
    {
        $period = (string) $request->input('period', 'all');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if (!empty($startDate) || !empty($endDate)) {
            $period = 'custom';
        }

        $metrics = $this->dashboardService->getMetrics(
            $request->user(),
            $period,
            $startDate,
            $endDate
        );

        return view('dashboard.index', compact('metrics', 'period', 'startDate', 'endDate'));
    }
}
