<?php

namespace App\Policies;

use App\Models\ShipmentException;
use App\Models\User;

class ShipmentExceptionPolicy
{
    protected function matchesRegion(User $user, ShipmentException $exception): bool
    {
        if (!$user->isRegionalOperator()) {
            return true;
        }

        $country = $user->assignedCountry();
        $destCountry = $exception->shipment?->destination?->country;
        $origCountry = $exception->shipment?->origin?->country;

        return $destCountry === $country || $origCountry === $country;
    }

    public function view(User $user, ShipmentException $exception): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isRegionalOperator()) {
            return $this->matchesRegion($user, $exception);
        }

        if ($user->canManageExceptions()) {
            return true;
        }

        return $user->id === $exception->shipment->customer_id;
    }

    public function update(User $user, ShipmentException $exception): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isRegionalOperator()) {
            return $this->matchesRegion($user, $exception);
        }

        return $user->canManageExceptions();
    }
}
