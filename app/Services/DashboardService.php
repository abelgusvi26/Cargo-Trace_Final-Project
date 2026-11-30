<?php

namespace App\Services;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Support\Carbon;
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
    public function getMetrics(
        ?User $user = null,
        string $period = 'all',
        ?string $startDate = null,
        ?string $endDate = null
    ): array
    {
        $shipmentsQuery = Shipment::query()->accessibleBy($user);

        // Exceptions
        $exceptionsQuery = ShipmentException::query();
        if ($user && $user->isCustomer()) {
            $exceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        } elseif ($user && $user->isRegionalOperator()) {
            $exceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->accessibleBy($user);
            });
        }

        // Apply date range filter if specified
        $rangeStart = null;
        $rangeEnd = null;

        if ($period === 'today') {
            $rangeStart = Carbon::today()->startOfDay();
            $rangeEnd = Carbon::today()->endOfDay();
        } elseif ($period === 'week') {
            $rangeStart = Carbon::now()->subDays(6)->startOfDay();
            $rangeEnd = Carbon::now()->endOfDay();
        } elseif ($period === 'month') {
            $rangeStart = Carbon::now()->startOfMonth()->startOfDay();
            $rangeEnd = Carbon::now()->endOfMonth()->endOfDay();
        } elseif ($period === 'custom' || (!empty($startDate) || !empty($endDate))) {
            $period = 'custom';
            if (!empty($startDate)) {
                $rangeStart = Carbon::parse($startDate)->startOfDay();
            }
            if (!empty($endDate)) {
                $rangeEnd = Carbon::parse($endDate)->endOfDay();
            }
        } else {
            $period = 'all';
        }

        if ($rangeStart && $rangeEnd) {
            $shipmentsQuery->whereBetween('shipments.created_at', [$rangeStart, $rangeEnd]);
            $exceptionsQuery->whereBetween('detected_at', [$rangeStart, $rangeEnd]);
        } elseif ($rangeStart) {
            $shipmentsQuery->where('shipments.created_at', '>=', $rangeStart);
            $exceptionsQuery->where('detected_at', '>=', $rangeStart);
        } elseif ($rangeEnd) {
            $shipmentsQuery->where('shipments.created_at', '<=', $rangeEnd);
            $exceptionsQuery->where('detected_at', '<=', $rangeEnd);
        }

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
        } elseif ($user && $user->isRegionalOperator()) {
            $exceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->accessibleBy($user);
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

        // Active fleet shipments for live dashboard tracking map
        $mapShipments = (clone $shipmentsQuery)
            ->with(['carrier', 'origin', 'destination', 'currentLocation'])
            ->whereNotNull('current_latitude')
            ->whereNotNull('current_longitude')
            ->take(30)
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'shipment_number' => $s->shipment_number,
                    'cargo_type' => $s->cargo_type,
                    'transport_mode' => $s->transport_mode ?? 'SEA',
                    'current_status' => $s->current_status,
                    'delay_status' => $s->delay_status,
                    'delay_severity' => $s->delay_severity,
                    'delay_duration_minutes' => $s->delay_duration_minutes,
                    'weather_safety_status' => $s->weather_safety_status,
                    'carrier_name' => $s->carrier?->name ?? 'Armada Kargo',
                    'origin_name' => $s->origin?->name ?? 'Hub Asal',
                    'destination_name' => $s->destination?->name ?? 'Hub Tujuan',
                    'current_location_name' => $s->currentLocation?->name ?? ($s->origin?->name ?? 'Posisi Checkpoint'),
                    'lat' => (float) $s->current_latitude,
                    'lng' => (float) $s->current_longitude,
                    'origin_lat' => (float) ($s->origin?->latitude ?? $s->current_latitude),
                    'origin_lng' => (float) ($s->origin?->longitude ?? $s->current_longitude),
                    'dest_lat' => (float) ($s->destination?->latitude ?? $s->current_latitude),
                    'dest_lng' => (float) ($s->destination?->longitude ?? $s->current_longitude),
                    'url' => route('shipments.show', $s->id),
                ];
            });

        return [
            'period' => $period,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'range_start' => $rangeStart ? $rangeStart->format('Y-m-d') : null,
            'range_end' => $rangeEnd ? $rangeEnd->format('Y-m-d') : null,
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
            'map_shipments' => $mapShipments,
        ];
    }
}
