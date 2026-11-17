<?php

namespace App\Policies;

use App\Models\ShipmentException;
use App\Models\User;

class ShipmentExceptionPolicy
{
    public function view(User $user, ShipmentException $exception): bool
    {
        if ($user->canManageExceptions()) {
            return true;
        }

        return $user->id === $exception->shipment->customer_id;
    }

    public function update(User $user, ShipmentException $exception): bool
    {
        return $user->canManageExceptions();
    }
}
