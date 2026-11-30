<?php

namespace App\Services;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    public function __construct(
        protected EtaService $etaService,
        protected AuditLogService $auditLogService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Generate unique shipment number format: CT-{YEAR}{MONTH}-{RANDOM5}
     */
    public function generateShipmentNumber(): string
    {
        do {
            $number = 'CT-' . date('Ym') . '-' . strtoupper(Str::random(5));
        } while (Shipment::where('shipment_number', $number)->exists());

        return $number;
    }

    /**
     * Calculate distance between two locations using the Haversine formula (km).
     */
    public function calculateDistance(Location $origin, Location $destination): float
    {
        $earthRadius = 6371; // km
        $latFrom = deg2rad((float) $origin->latitude);
        $lonFrom = deg2rad((float) $origin->longitude);
        $latTo = deg2rad((float) $destination->latitude);
        $lonTo = deg2rad((float) $destination->longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return max(10.0, round($angle * $earthRadius, 1));
    }

    /**
     * Calculate automatic departure schedule and estimated arrival based on distance and transport mode.
     */
    public function calculateAutomaticSchedule(Location|int $origin, Location|int $destination, string $transportMode = 'SEA', ?Carbon $baseDeparture = null): array
    {
        $originLoc = $origin instanceof Location ? $origin : Location::findOrFail($origin);
        $destLoc = $destination instanceof Location ? $destination : Location::findOrFail($destination);

        $distanceKm = $this->calculateDistance($originLoc, $destLoc);

        // Standard operational departure: Nearest scheduled cutoff (tomorrow at 08:00 AM)
        $departure = $baseDeparture ? $baseDeparture->copy() : now()->addDay()->setTime(8, 0, 0);

        if (strtoupper($transportMode) === 'AIR') {
            // Air Freight: Ground sorting (3h) + Flight (distance / 550 km/h) + Airport clearance (3h)
            $flightHours = $distanceKm / 550;
            $transitHours = (int) max(6, round(3 + $flightHours + 3));
            $arrival = $departure->copy()->addHours($transitHours);

            $days = round($transitHours / 24, 1);
            $summary = $transitHours <= 24
                ? "Ekspres Udara (~{$transitHours} Jam • Next-Day Delivery)"
                : "Ekspres Udara (~{$days} Hari • {$transitHours} Jam)";
        } else {
            // Sea Freight: Port stuffing (16h) + Vessel sailing (distance * 1.35 / 28 km/h) + Berth & discharge (16h)
            $seaRouteKm = $distanceKm * 1.35;
            $sailingHours = $seaRouteKm / 28;
            $transitHours = (int) max(36, round(16 + $sailingHours + 16));
            $arrival = $departure->copy()->addHours($transitHours);

            $days = round($transitHours / 24, 1);
            $summary = "Kargo Laut Samudera (~{$days} Hari • {$transitHours} Jam Pelayaran)";
        }

        return [
            'distance_km' => $distanceKm,
            'transit_hours' => $transitHours,
            'transit_days' => round($transitHours / 24, 1),
            'expected_departure' => $departure,
            'expected_arrival' => $arrival,
            'summary' => $summary,
        ];
    }

    /**
     * Create a new shipment with initial items and tracking checkpoint.
     *
     * @param array $data
     * @param User $actor
     * @param array $items
     * @return Shipment
     */
    public function createShipment(array $data, User $actor, array $items = []): Shipment
    {
        return DB::transaction(function () use ($data, $actor, $items) {
            $shipmentNumber = $data['shipment_number'] ?? $this->generateShipmentNumber();

            $origin = Location::findOrFail($data['origin_id']);
            $destination = Location::findOrFail($data['destination_id']);

            // Determine transport mode: explicit selection, or inferred from carrier or origin
            $carrier = !empty($data['carrier_id']) ? Carrier::find($data['carrier_id']) : null;
            $transportMode = !empty($data['transport_mode'])
                ? $data['transport_mode']
                : ($carrier?->transport_mode ?? ($origin->type === 'airport' ? 'AIR' : 'SEA'));

            // If expected departure or arrival is omitted, calculate automatically based on route & distance
            if (empty($data['expected_departure']) || empty($data['expected_arrival'])) {
                $autoSchedule = $this->calculateAutomaticSchedule($origin, $destination, $transportMode);
                $expectedDeparture = !empty($data['expected_departure']) ? Carbon::parse($data['expected_departure']) : $autoSchedule['expected_departure'];
                $expectedArrival = !empty($data['expected_arrival']) ? Carbon::parse($data['expected_arrival']) : $autoSchedule['expected_arrival'];
            } else {
                $expectedDeparture = Carbon::parse($data['expected_departure']);
                $expectedArrival = Carbon::parse($data['expected_arrival']);
            }

            $estimatedArrival = !empty($data['estimated_arrival'])
                ? Carbon::parse($data['estimated_arrival'])
                : $expectedArrival->copy();

            // Create temporary shipment instance to evaluate initial ETA calculation
            $dummyShipment = new Shipment([
                'expected_arrival' => $expectedArrival,
                'estimated_arrival' => $estimatedArrival,
            ]);
            $delayAnalysis = $this->etaService->calculateDelay($dummyShipment, $estimatedArrival);

            // Determine transport mode: explicit selection, or inferred from carrier or origin
            $carrier = Carrier::find($data['carrier_id']);
            $transportMode = !empty($data['transport_mode'])
                ? $data['transport_mode']
                : ($carrier?->transport_mode ?? ($origin->type === 'airport' ? 'AIR' : 'SEA'));

            $weight = (float) $data['weight'];
            $totalCost = !empty($data['total_cost']) && (float) $data['total_cost'] > 0
                ? (float) $data['total_cost']
                : $this->calculateShippingCost($weight, $transportMode);

            $shipment = Shipment::create([
                'shipment_number' => $shipmentNumber,
                'customer_id' => $data['customer_id'],
                'carrier_id' => $data['carrier_id'],
                'origin_id' => $data['origin_id'],
                'destination_id' => $data['destination_id'],
                'current_location_id' => $data['origin_id'],
                'transport_mode' => $transportMode,
                'weather_safety_status' => 'CLEAR_TO_PROCEED',
                'cargo_type' => $data['cargo_type'] ?? 'General Cargo',
                'weight' => $weight,
                'volume' => $data['volume'] ?? 0,
                'total_cost' => $totalCost,
                'payment_status' => $data['payment_status'] ?? 'UNPAID',
                'payment_method' => $data['payment_method'] ?? null,
                'payment_reference' => $data['payment_reference'] ?? null,
                'paid_at' => !empty($data['paid_at']) ? Carbon::parse($data['paid_at']) : null,
                'expected_departure' => $expectedDeparture,
                'expected_arrival' => $expectedArrival,
                'estimated_arrival' => $estimatedArrival,
                'current_status' => 'CREATED',
                'delay_status' => $delayAnalysis['status'],
                'delay_severity' => $delayAnalysis['severity'],
                'delay_duration_minutes' => $delayAnalysis['duration_minutes'],
                'delay_reason' => $delayAnalysis['reason'],
                'current_latitude' => $origin->latitude,
                'current_longitude' => $origin->longitude,
                'notes' => $data['notes'] ?? null,
            ]);

            // Save items if any
            if (!empty($items)) {
                foreach ($items as $item) {
                    if (!empty($item['item_name'])) {
                        $shipment->items()->create([
                            'item_name' => $item['item_name'],
                            'hs_code' => $item['hs_code'] ?? null,
                            'quantity' => $item['quantity'] ?? 1,
                            'weight' => $item['weight'] ?? null,
                            'volume' => $item['volume'] ?? null,
                            'dimensions' => $item['dimensions'] ?? null,
                            'description' => $item['description'] ?? null,
                        ]);
                    }
                }
            }

            // Create initial CREATED tracking event
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => 'CREATED',
                'status' => 'CREATED',
                'event_time' => now(),
                'location_name' => $origin->name,
                'location_id' => $origin->id,
                'latitude' => $origin->latitude,
                'longitude' => $origin->longitude,
                'description' => 'Shipment booking created in system. Origin: ' . $origin->name,
                'is_exception' => false,
                'created_by' => $actor->id,
            ]);

            // Audit log
            $this->auditLogService->log(
                $actor,
                'created_shipment',
                $shipment,
                null,
                $shipment->toArray()
            );

            // Notify customer
            $this->notificationService->notifyShipmentCustomer(
                $shipment,
                "Pesanan Terdaftar: {$shipment->shipment_number}",
                "Pesanan pengiriman Anda {$shipment->shipment_number} telah berhasil terdaftar dan masuk antrean sistem.",
                'shipment_created'
            );

            // Notify all operators and administrators about the new shipment order
            $customerName = $actor->name;
            $company = $actor->company ? " ({$actor->company})" : "";
            $modeLabel = $shipment->isAir() ? 'Jalur Udara ✈️' : 'Jalur Laut 🚢';
            $this->notificationService->notifyStaff(
                "Pesanan Pengiriman Baru: {$shipment->shipment_number}",
                "Pelanggan {$customerName}{$company} telah membuat pesanan baru ({$modeLabel}) dari {$origin->name} menuju {$shipment->destination->name}. Mohon segera diverifikasi dan diproses.",
                'new_order',
                route('shipments.show', $shipment->id)
            );

            return $shipment->load(['customer', 'carrier', 'origin', 'destination', 'items', 'trackingEvents']);
        });
    }

    /**
     * Transition shipment status with strict lifecycle business rules (Slide 6).
     *
     * @param Shipment $shipment
     * @param string $targetStatus
     * @param array $trackingDetails
     * @param User $actor
     * @return Shipment
     * @throws ValidationException
     */
    public function transitionStatus(Shipment $shipment, string $targetStatus, array $trackingDetails, User $actor): Shipment
    {
        // 1. Terminal status check: Cannot move away from DELIVERED or CANCELLED
        if ($shipment->isTerminal()) {
            throw ValidationException::withMessages([
                'status' => "Shipment is in terminal status ({$shipment->current_status}) and cannot be transitioned backwards.",
            ]);
        }

        // 2. Validate allowed status transition
        if (!$shipment->canTransitionTo($targetStatus)) {
            $allowed = implode(', ', config("cargotrace.allowed_transitions.{$shipment->current_status}", []));
            throw ValidationException::withMessages([
                'status' => "Invalid status transition from '{$shipment->current_status}' to '{$targetStatus}'. Allowed next status: [{$allowed}].",
            ]);
        }

        return DB::transaction(function () use ($shipment, $targetStatus, $trackingDetails, $actor) {
            $oldValues = $shipment->toArray();

            $eventTime = isset($trackingDetails['event_time'])
                ? Carbon::parse($trackingDetails['event_time'])
                : now();

            $updateData = [
                'current_status' => $targetStatus,
            ];

            if ($targetStatus === 'PICKED_UP' && !$shipment->actual_departure) {
                $updateData['actual_departure'] = $eventTime;
            } elseif ($targetStatus === 'IN_TRANSIT' && !$shipment->actual_departure) {
                $updateData['actual_departure'] = $eventTime;
            } elseif ($targetStatus === 'DELIVERED') {
                $updateData['actual_arrival'] = $eventTime;
                $updateData['current_location_id'] = $shipment->destination_id;
                if ($shipment->destination) {
                    $updateData['current_latitude'] = $shipment->destination->latitude;
                    $updateData['current_longitude'] = $shipment->destination->longitude;
                }
            }

            // Update current coordinates if explicitly passed
            if (!empty($trackingDetails['latitude']) && !empty($trackingDetails['longitude'])) {
                $updateData['current_latitude'] = $trackingDetails['latitude'];
                $updateData['current_longitude'] = $trackingDetails['longitude'];
            }
            if (!empty($trackingDetails['location_id'])) {
                $updateData['current_location_id'] = $trackingDetails['location_id'];
            }

            // Re-evaluate delay when estimated arrival is updated
            if (!empty($trackingDetails['estimated_arrival'])) {
                $newEta = Carbon::parse($trackingDetails['estimated_arrival']);
                $updateData['estimated_arrival'] = $newEta;
                $delayAnalysis = $this->etaService->calculateDelay($shipment, $newEta);
                $updateData['delay_status'] = $delayAnalysis['status'];
                $updateData['delay_severity'] = $delayAnalysis['severity'];
                $updateData['delay_duration_minutes'] = $delayAnalysis['duration_minutes'];
                $updateData['delay_reason'] = $delayAnalysis['reason'];
            }

            $shipment->update($updateData);

            // Determine location name for checkpoint
            $locationName = $trackingDetails['location_name'] ?? null;
            if (!$locationName) {
                if ($targetStatus === 'DELIVERED') {
                    $locationName = $shipment->destination ? $shipment->destination->name : 'Destination Address';
                } elseif ($shipment->currentLocation) {
                    $locationName = $shipment->currentLocation->name;
                } else {
                    $locationName = 'In Transit Route';
                }
            }

            // Create tracking event
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => $targetStatus,
                'status' => $targetStatus,
                'event_time' => $eventTime,
                'location_name' => $locationName,
                'location_id' => $trackingDetails['location_id'] ?? $shipment->current_location_id,
                'latitude' => $updateData['current_latitude'] ?? $shipment->current_latitude,
                'longitude' => $updateData['current_longitude'] ?? $shipment->current_longitude,
                'description' => $trackingDetails['description'] ?? ("Shipment status updated to " . str_replace('_', ' ', $targetStatus)),
                'is_exception' => false,
                'created_by' => $actor->id,
            ]);

            // Audit log
            $this->auditLogService->log(
                $actor,
                'transitioned_shipment_status',
                $shipment,
                $oldValues,
                $shipment->fresh()->toArray()
            );

            // Notify customer
            $statusLabel = str_replace('_', ' ', $targetStatus);
            $this->notificationService->notifyShipmentCustomer(
                $shipment,
                "Status Update: {$shipment->shipment_number} is now {$statusLabel}",
                "Your shipment {$shipment->shipment_number} has advanced to {$statusLabel}. Location: {$locationName}.",
                'shipment_status'
            );

            return $shipment->fresh();
        });
    }

    /**
     * Update editable shipment metadata and recalculate delay if needed.
     *
     * @param Shipment $shipment
     * @param array $data
     * @param User $actor
     * @return Shipment
     */
    public function updateShipment(Shipment $shipment, array $data, User $actor): Shipment
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $oldValues = $shipment->toArray();

            // Check if ETA changed
            if (isset($data['estimated_arrival']) || isset($data['expected_arrival'])) {
                $newEta = isset($data['estimated_arrival'])
                    ? Carbon::parse($data['estimated_arrival'])
                    : $shipment->estimated_arrival;

                $newExpected = isset($data['expected_arrival'])
                    ? Carbon::parse($data['expected_arrival'])
                    : $shipment->expected_arrival;

                $shipment->expected_arrival = $newExpected;
                $delayAnalysis = $this->etaService->calculateDelay($shipment, $newEta);

                $data['delay_status'] = $delayAnalysis['status'];
                $data['delay_severity'] = $delayAnalysis['severity'];
                $data['delay_duration_minutes'] = $delayAnalysis['duration_minutes'];
                $data['delay_reason'] = $delayAnalysis['reason'];
            }

            if (isset($data['weight']) && (!isset($data['total_cost']) || (float) $data['total_cost'] <= 0)) {
                $mode = $data['transport_mode'] ?? $shipment->transport_mode ?? 'SEA';
                $rate = strtoupper($mode) === 'AIR' ? Shipment::RATE_PER_KG_AIR : Shipment::RATE_PER_KG_SEA;
                $data['total_cost'] = round(((float) $data['weight']) * $rate);
            }

            $shipment->update($data);

            $this->auditLogService->log(
                $actor,
                'updated_shipment',
                $shipment,
                $oldValues,
                $shipment->fresh()->toArray()
            );

            return $shipment->fresh();
        });
    }

    /**
     * Calculate standard shipping cost based on weight and transport mode:
     * - AIR: Rp 85.000 / kg (minimum Rp 150.000)
     * - SEA: Rp 25.000 / kg (minimum Rp 50.000)
     */
    public function calculateShippingCost(float $weight, string $transportMode): float
    {
        $rate = strtoupper($transportMode) === 'AIR'
            ? Shipment::RATE_PER_KG_AIR
            : Shipment::RATE_PER_KG_SEA;

        return (float) round($weight * $rate);
    }

    /**
     * Process customer payment for a shipment.
     * Transitions payment status to PAID, logs tracking event, records audit trail,
     * and sends real-time alert directly to logistics operators and customer.
     */
    public function processPayment(Shipment $shipment, string $paymentMethod, User $actor, ?string $reference = null): Shipment
    {
        return DB::transaction(function () use ($shipment, $paymentMethod, $actor, $reference) {
            $ref = $reference ?? ('PAY-' . date('Ymd') . '-' . strtoupper(Str::random(6)));
            $oldShipment = $shipment->toArray();

            $shipment->update([
                'payment_status' => 'PAID',
                'payment_method' => $paymentMethod,
                'payment_reference' => $ref,
                'paid_at' => now(),
            ]);

            // Add checkpoint tracking for payment
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => 'PAYMENT_RECEIVED',
                'status' => $shipment->current_status,
                'event_time' => now(),
                'location_name' => $shipment->currentLocation?->name ?? $shipment->origin?->name ?? 'Gerbang Pembayaran CargoTrace',
                'location_id' => $shipment->current_location_id ?? $shipment->origin_id,
                'latitude' => $shipment->current_latitude ?? $shipment->origin?->latitude,
                'longitude' => $shipment->current_longitude ?? $shipment->origin?->longitude,
                'description' => "Pembayaran sebesar Rp " . number_format($shipment->total_cost, 0, ',', '.') . " via {$paymentMethod} (No Ref: {$ref}) berhasil diverifikasi. Pesanan langsung diteruskan ke Operator Logistik untuk persiapan keberangkatan.",
                'is_exception' => false,
                'created_by' => $actor->id,
            ]);

            // Audit log
            $this->auditLogService->log(
                $actor,
                'paid_shipment',
                $shipment,
                $oldShipment,
                $shipment->toArray()
            );

            // Direct notification to Operator & Admin
            $costFormatted = 'Rp ' . number_format($shipment->total_cost, 0, ',', '.');
            $this->notificationService->notifyStaff(
                "Pembayaran Diterima: {$shipment->shipment_number}",
                "Pelanggan {$shipment->customer?->name} telah melunasi ongkir {$shipment->shipment_number} ({$costFormatted}) via {$paymentMethod}. Pengiriman telah siap diproses oleh tim operator logistik.",
                'payment_received',
                route('shipments.show', $shipment->id)
            );

            // Notification to customer
            $this->notificationService->notifyShipmentCustomer(
                $shipment,
                "Pembayaran Berhasil: {$shipment->shipment_number}",
                "Pembayaran Anda sebesar {$costFormatted} via {$paymentMethod} telah berhasil diverifikasi. Tim Operator Logistik sedang menyiapkan armada.",
                'payment_confirmed'
            );

            return $shipment->fresh();
        });
    }

    /**
     * Soft delete shipment.
     */
    public function deleteShipment(Shipment $shipment, User $actor): bool
    {
        return DB::transaction(function () use ($shipment, $actor) {
            $oldValues = $shipment->toArray();
            $deleted = $shipment->delete();

            $this->auditLogService->log(
                $actor,
                'deleted_shipment',
                $shipment,
                $oldValues,
                null
            );

            return (bool) $deleted;
        });
    }
}
