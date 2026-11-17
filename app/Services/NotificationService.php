<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send in-app notification and optional email log.
     */
    public function notifyUser(User $user, string $title, string $message, string $type = 'general', ?string $link = null): Notification
    {
        $notification = Notification::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link,
            'read_at' => null,
        ]);

        // Email simulation / logging for advanced notification feature (Slide 10)
        Log::info("Notification dispatched to {$user->email}: [{$title}] {$message}");

        return $notification;
    }

    /**
     * Send notification to customer owner of a shipment.
     */
    public function notifyShipmentCustomer(Shipment $shipment, string $title, string $message, string $type = 'shipment_status'): ?Notification
    {
        if ($shipment->customer) {
            $link = route('shipments.show', $shipment->id);
            return $this->notifyUser($shipment->customer, $title, $message, $type, $link);
        }

        return null;
    }

    /**
     * Notify all logistics operators and administrators about critical events (e.g., exceptions).
     */
    public function notifyStaff(string $title, string $message, string $type = 'exception_alert', ?string $link = null): void
    {
        $staff = User::whereIn('role', ['admin', 'operator'])->get();
        foreach ($staff as $user) {
            $this->notifyUser($user, $title, $message, $type, $link);
        }
    }
}
