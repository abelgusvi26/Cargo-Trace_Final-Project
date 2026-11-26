<?php

namespace App\Services;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Gather dashboard metrics and statistics for users.
     * Slide 10:
     * - Total shipment.
     * - In transit, delivered, delayed.
     * - Open exceptions.
     * - Shipment by status/carrier.
     * - Delay/exception rate.
     */
    public function getMetrics(?User $user = null): array
    {
        $shipmentsQuery = Shipment::query()->accessibleBy($user);

        $totalShipments = (clone $shipmentsQuery)->count();
        $inTransitCount = (clone $shipmentsQuery)->where('current_status', 'IN_TRANSIT')->count();
        $deliveredCount = (clone $shipmentsQuery)->where('current_status', 'DELIVERED')->count();
        $delayedCount = (clone $shipmentsQuery)->where('delay_status', 'DELAYED')->count();

        // Exceptions
        $exceptionsQuery = ShipmentException::query();
        if ($user && $user->isCustomer()) {
            $exceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }
        $openExceptions = (clone $exceptionsQuery)->where('status', '!=', 'RESOLVED')->count();
        $totalExceptions = (clone $exceptionsQuery)->count();

        // Rates
        $delayRate = $totalShipments > 0 ? round(($delayedCount / $totalShipments) * 100, 1) : 0.0;
        $exceptionRate = $totalShipments > 0 ? round(($totalExceptions / $totalShipments) * 100, 1) : 0.0;
        $onTimeRate = $totalShipments > 0 ? round((($totalShipments - $delayedCount) / $totalShipments) * 100, 1) : 100.0;

        // Group by status
        $statusCounts = (clone $shipmentsQuery)
            ->select('current_status', DB::raw('count(*) as count'))
            ->groupBy('current_status')
            ->pluck('count', 'current_status')
            ->toArray();

        // Fill missing statuses
        $allStatuses = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'];
        $shipmentsByStatus = [];
        foreach ($allStatuses as $st) {
            $shipmentsByStatus[$st] = $statusCounts[$st] ?? 0;
        }

        // Group by carrier
        $carrierCounts = (clone $shipmentsQuery)
            ->join('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->select('carriers.name as carrier_name', DB::raw('count(*) as count'))
            ->groupBy('carriers.name')
            ->pluck('count', 'carrier_name')
            ->toArray();

        // Recent shipments
        $recentShipments = (clone $shipmentsQuery)
            ->with(['carrier', 'origin', 'destination', 'customer'])
            ->latest()
            ->take(6)
            ->get();

        // Payment metrics for customer & operator
        $unpaidCount = (clone $shipmentsQuery)->where(function ($q) {
            $q->whereNull('payment_status')->orWhere('payment_status', 'UNPAID');
        })->count();

        $unpaidShipments = (clone $shipmentsQuery)->where(function ($q) {
            $q->whereNull('payment_status')->orWhere('payment_status', 'UNPAID');
        })->with(['carrier', 'origin', 'destination'])->take(4)->get();

        $paidPendingDispatch = (clone $shipmentsQuery)
            ->where('payment_status', 'PAID')
            ->whereIn('current_status', ['CREATED', 'BOOKED'])
            ->count();

        // Admin governance metrics
        $adminMetrics = [];
        if ($user && $user->isAdmin()) {
            $adminMetrics = [
                'total_users' => User::count(),
                'total_carriers' => Carrier::count(),
                'total_locations' => \App\Models\Location::count(),
                'recent_audit_logs' => \App\Models\AuditLog::with('user')->latest()->take(5)->get(),
            ];
        }

        // Active critical exceptions
        $activeExceptions = (clone $exceptionsQuery)
            ->with(['shipment', 'creator'])
            ->where('status', '!=', 'RESOLVED')
            ->latest('detected_at')
            ->take(5)
            ->get();

        return [
            'total_shipments' => $totalShipments,
            'in_transit_count' => $inTransitCount,
            'delivered_count' => $deliveredCount,
            'delayed_count' => $delayedCount,
            'open_exceptions' => $openExceptions,
            'delay_rate' => $delayRate,
            'on_time_rate' => $onTimeRate,
            'exception_rate' => $exceptionRate,
            'unpaid_count' => $unpaidCount,
            'unpaid_shipments' => $unpaidShipments,
            'paid_pending_dispatch' => $paidPendingDispatch,
            'admin_metrics' => $adminMetrics,
            'shipments_by_status' => $shipmentsByStatus,
            'shipments_by_carrier' => $carrierCounts,
            'recent_shipments' => $recentShipments,
            'active_exceptions' => $activeExceptions,
        ];
    }
}
