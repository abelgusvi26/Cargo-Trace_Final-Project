<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExceptionService
{
    public function __construct(
        protected AuditLogService $auditLogService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Log a new exception for a shipment.
     *
     * @param Shipment $shipment
     * @param array $data
     * @param User $actor
     * @return ShipmentException
     * @throws ValidationException
     */
    public function logException(Shipment $shipment, array $data, User $actor): ShipmentException
    {
        $validTypes = array_keys(config('cargotrace.exception_types', []));
        if (!in_array($data['exception_type'], $validTypes, true)) {
            throw ValidationException::withMessages([
                'exception_type' => 'Invalid exception type: ' . $data['exception_type'],
            ]);
        }

        $detectedAt = isset($data['detected_at']) ? Carbon::parse($data['detected_at']) : now();

        return DB::transaction(function () use ($shipment, $data, $actor, $detectedAt) {
            $exception = ShipmentException::create([
                'shipment_id' => $shipment->id,
                'exception_type' => $data['exception_type'],
                'severity' => $data['severity'] ?? 'MEDIUM',
                'status' => 'OPEN',
                'description' => $data['description'],
                'detected_at' => $detectedAt,
                'created_by' => $actor->id,
            ]);

            // Add corresponding exception tracking checkpoint (Slide 7 & 8)
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => 'EXCEPTION',
                'status' => 'EXCEPTION: ' . $data['exception_type'],
                'event_time' => $detectedAt,
                'location_name' => $shipment->currentLocation ? $shipment->currentLocation->name : 'In Transit Checkpoint',
                'location_id' => $shipment->current_location_id,
                'latitude' => $shipment->current_latitude,
                'longitude' => $shipment->current_longitude,
                'description' => "[{$exception->severity} PRIORITY] " . $exception->description,
                'is_exception' => true,
                'created_by' => $actor->id,
            ]);

            // Log audit
            $this->auditLogService->log(
                $actor,
                'logged_shipment_exception',
                $exception,
                null,
                $exception->toArray()
            );

            // Alert customer & staff
            $this->notificationService->notifyShipmentCustomer(
                $shipment,
                "Shipment Alert: {$exception->exception_type}",
                "An operational exception was flagged on shipment {$shipment->shipment_number}: {$exception->description}",
                'exception_alert'
            );

            $this->notificationService->notifyStaff(
                "Operational Exception: {$shipment->shipment_number}",
                "New {$exception->severity} exception {$exception->exception_type} reported for shipment {$shipment->shipment_number}.",
                'exception_alert'
            );

            return $exception;
        });
    }

    /**
     * Update exception status (e.g. INVESTIGATING or RESOLVED).
     *
     * @param ShipmentException $exception
     * @param array $data
     * @param User $actor
     * @return ShipmentException
     */
    public function updateExceptionStatus(ShipmentException $exception, array $data, User $actor): ShipmentException
    {
        return DB::transaction(function () use ($exception, $data, $actor) {
            $oldValues = $exception->toArray();
            $newStatus = $data['status'] ?? $exception->status;

            $updateData = [
                'status' => $newStatus,
                'description' => $data['description'] ?? $exception->description,
                'severity' => $data['severity'] ?? $exception->severity,
            ];

            if ($newStatus === 'RESOLVED') {
                $updateData['resolved_at'] = now();
                $updateData['resolved_by'] = $actor->id;
                $updateData['resolution_notes'] = $data['resolution_notes'] ?? 'Exception resolved by operator.';

                // Post a tracking event noting resolution
                TrackingEvent::create([
                    'shipment_id' => $exception->shipment_id,
                    'event_type' => 'EXCEPTION_RESOLVED',
                    'status' => 'EXCEPTION_RESOLVED',
                    'event_time' => now(),
                    'location_name' => $exception->shipment->currentLocation ? $exception->shipment->currentLocation->name : 'Operating Hub',
                    'location_id' => $exception->shipment->current_location_id,
                    'latitude' => $exception->shipment->current_latitude,
                    'longitude' => $exception->shipment->current_longitude,
                    'description' => "Resolved {$exception->exception_type}: " . ($data['resolution_notes'] ?? 'Normal handling resumed.'),
                    'is_exception' => false,
                    'created_by' => $actor->id,
                ]);
            }

            $exception->update($updateData);

            $this->auditLogService->log(
                $actor,
                'updated_shipment_exception',
                $exception,
                $oldValues,
                $exception->fresh()->toArray()
            );

            // Notify customer if resolved
            if ($newStatus === 'RESOLVED') {
                $this->notificationService->notifyShipmentCustomer(
                    $exception->shipment,
                    "Exception Resolved: {$exception->shipment->shipment_number}",
                    "The exception {$exception->exception_type} on your shipment has been successfully resolved.",
                    'exception_resolved'
                );
            }

            return $exception->fresh();
        });
    }
}
