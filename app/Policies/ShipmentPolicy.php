<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    /**
     * Determine whether the user can view any shipments.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the shipment.
     * Slide 5 & 13: Customer only sees own shipment; Regional operator only sees shipments connected to their assigned country.
     */
    public function view(User $user, Shipment $shipment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isRegionalOperator()) {
            return $this->matchesRegion($user, $shipment);
        }

        if ($user->canManageShipments()) {
            return true;
        }

        return $user->id === $shipment->customer_id;
    }

    /**
     * Determine whether the user can create shipments.
     * Both logistics operators and customers (ordering consignments) can create shipments.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the shipment.
     */
    public function update(User $user, Shipment $shipment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isRegionalOperator()) {
            return $this->matchesRegion($user, $shipment);
        }

        return $user->canManageShipments();
    }

    /**
     * Determine whether the user can delete the shipment.
     */
    public function delete(User $user, Shipment $shipment): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can add tracking event to shipment.
     */
    public function addTracking(User $user, Shipment $shipment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isRegionalOperator()) {
            return $this->matchesRegion($user, $shipment);
        }

        return $user->canManageShipments();
    }

    /**
     * Determine whether the user can log an exception on the shipment.
     */
    public function logException(User $user, Shipment $shipment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isRegionalOperator()) {
            return $this->matchesRegion($user, $shipment);
        }

        return $user->canManageExceptions();
    }

    /**
     * Helper to verify if shipment matches regional operator's jurisdiction.
     */
    protected function matchesRegion(User $user, Shipment $shipment): bool
    {
        if (!$user->isRegionalOperator()) {
            return true;
        }

        $country = $user->assignedCountry();
        $destCountry = $shipment->destination?->country;
        $origCountry = $shipment->origin?->country;

        return $destCountry === $country || $origCountry === $country;
    }
}
