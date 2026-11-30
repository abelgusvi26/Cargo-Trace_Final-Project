<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->user() && $this->user()->isCustomer()) {
            $this->merge([
                'customer_id' => $this->user()->id,
            ]);
        }

        // Auto-calculate schedule if customer or if departure/arrival omitted
        if ((empty($this->expected_departure) || empty($this->expected_arrival)) && !empty($this->origin_id) && !empty($this->destination_id)) {
            try {
                $origin = \App\Models\Location::find($this->origin_id);
                $destination = \App\Models\Location::find($this->destination_id);
                if ($origin && $destination) {
                    $carrier = !empty($this->carrier_id) ? \App\Models\Carrier::find($this->carrier_id) : null;
                    $mode = $this->transport_mode ?: ($carrier?->transport_mode ?: ($origin->type === 'airport' ? 'AIR' : 'SEA'));
                    $schedule = app(\App\Services\ShipmentService::class)->calculateAutomaticSchedule($origin, $destination, $mode);

                    $this->merge([
                        'expected_departure' => $this->expected_departure ?: $schedule['expected_departure']->format('Y-m-d\TH:i'),
                        'expected_arrival' => $this->expected_arrival ?: $schedule['expected_arrival']->format('Y-m-d\TH:i'),
                    ]);
                }
            } catch (\Throwable $e) {
                // Ignore fallback
            }
        }
    }

    public function rules(): array
    {
        return [
            'shipment_number' => ['nullable', 'string', 'max:50', 'unique:shipments,shipment_number'],
            'customer_id' => ['required', 'exists:users,id'],
            'carrier_id' => ['required', 'exists:carriers,id'],
            'origin_id' => ['required', 'exists:locations,id'],
            'destination_id' => ['required', 'exists:locations,id', 'different:origin_id'],
            'transport_mode' => ['nullable', 'in:SEA,AIR'],
            'cargo_type' => ['required', 'string', 'max:100'],
            'weight' => ['required', 'numeric', 'min:0.1'],
            'volume' => ['nullable', 'numeric', 'min:0'],
            'total_cost' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'expected_departure' => ['nullable', 'date'],
            'expected_arrival' => ['nullable', 'date', 'after:expected_departure'],
            'estimated_arrival' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['nullable', 'array'],
            'items.*.item_name' => ['required_with:items', 'string', 'max:191'],
            'items.*.hs_code' => ['nullable', 'string', 'max:50'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
            'items.*.weight' => ['nullable', 'numeric', 'min:0'],
            'items.*.dimensions' => ['nullable', 'string', 'max:100'],
        ];
    }
}
