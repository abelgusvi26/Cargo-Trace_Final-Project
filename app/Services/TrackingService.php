<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingService
{
    public function __construct(
        protected AuditLogService $auditLogService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Add a historical tracking event to a shipment.
     * Enforces chronological consistency and updates current location.
     *
     * @param Shipment $shipment
     * @param array $data
     * @param User $actor
     * @return TrackingEvent
     * @throws ValidationException
     */
    public function addTrackingEvent(Shipment $shipment, array $data, User $actor): TrackingEvent
    {
        $eventTime = Carbon::parse($data['event_time'] ?? now());

        // Validate timestamp: cannot be far in the future (more than 1 hour ahead)
        if ($eventTime->isAfter(now()->addHour())) {
            throw ValidationException::withMessages([
                'event_time' => 'Tracking event timestamp cannot be in the future.',
            ]);
        }

        // Validate chronology against the latest existing tracking event
        $latestEvent = $shipment->trackingEvents()->latest('event_time')->first();
        if ($latestEvent && $eventTime->lt($latestEvent->event_time->subHours(24))) {
            throw ValidationException::withMessages([
                'event_time' => 'Event time is too far before the latest recorded checkpoint (' . $latestEvent->event_time->format('Y-m-d H:i') . ').',
            ]);
        }

        return DB::transaction(function () use ($shipment, $data, $actor, $eventTime) {
            $trackingEvent = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => $data['event_type'] ?? $shipment->current_status,
                'status' => $data['status'] ?? $shipment->current_status,
                'event_time' => $eventTime,
                'location_name' => $data['location_name'],
                'location_id' => $data['location_id'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'description' => $data['description'] ?? 'Checkpoint reached.',
                'is_exception' => (bool) ($data['is_exception'] ?? false),
                'created_by' => $actor->id,
            ]);

            // Update shipment's current coordinates and location if provided
            $updates = [];
            if (!empty($data['latitude']) && !empty($data['longitude'])) {
                $updates['current_latitude'] = $data['latitude'];
                $updates['current_longitude'] = $data['longitude'];
            }
            if (!empty($data['location_id'])) {
                $updates['current_location_id'] = $data['location_id'];
            }
            if (!empty($updates)) {
                $shipment->update($updates);
            }

            // Audit log
            $this->auditLogService->log(
                $actor,
                'added_tracking_event',
                $trackingEvent,
                null,
                $trackingEvent->toArray()
            );

            // Notify customer
            $this->notificationService->notifyShipmentCustomer(
                $shipment,
                "New Tracking Update: {$shipment->shipment_number}",
                "Event: {$trackingEvent->status} at {$trackingEvent->location_name}. {$trackingEvent->description}",
                'tracking_update'
            );

            return $trackingEvent;
        });
    }
}
