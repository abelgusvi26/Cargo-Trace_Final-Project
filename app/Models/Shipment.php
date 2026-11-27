<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shipment_number',
        'customer_id',
        'carrier_id',
        'origin_id',
        'destination_id',
        'current_location_id',
        'cargo_type',
        'transport_mode',
        'weight',
        'volume',
        'total_cost',
        'payment_status',
        'payment_method',
        'payment_reference',
        'paid_at',
        'expected_departure',
        'expected_arrival',
        'actual_departure',
        'actual_arrival',
        'estimated_arrival',
        'current_status',
        'delay_status',
        'delay_severity',
        'delay_duration_minutes',
        'delay_reason',
        'weather_safety_status',
        'weather_note',
        'current_latitude',
        'current_longitude',
        'notes',
    ];

    public const RATE_PER_KG_SEA = 25000;
    public const RATE_PER_KG_AIR = 85000;

    protected static function booted(): void
    {
        static::creating(function (Shipment $shipment) {
            if (empty($shipment->total_cost) || (float) $shipment->total_cost <= 0) {
                $rate = $shipment->isAir() ? self::RATE_PER_KG_AIR : self::RATE_PER_KG_SEA;
                $shipment->total_cost = round(((float) ($shipment->weight ?? 0)) * $rate);
            }
        });

        static::updating(function (Shipment $shipment) {
            if ((empty($shipment->total_cost) || (float) $shipment->total_cost <= 0) && (float) ($shipment->weight ?? 0) > 0) {
                $rate = $shipment->isAir() ? self::RATE_PER_KG_AIR : self::RATE_PER_KG_SEA;
                $shipment->total_cost = round(((float) $shipment->weight) * $rate);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'expected_departure' => 'datetime',
            'expected_arrival' => 'datetime',
            'actual_departure' => 'datetime',
            'actual_arrival' => 'datetime',
            'estimated_arrival' => 'datetime',
            'weight' => 'decimal:2',
            'volume' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'paid_at' => 'datetime',
            'delay_duration_minutes' => 'integer',
            'current_latitude' => 'float',
            'current_longitude' => 'float',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships (Slide 11)
    |--------------------------------------------------------------------------
    */

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class, 'carrier_id');
    }

    public function origin(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_id');
    }

    public function currentLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'current_location_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('event_time', 'asc');
    }

    public function latestTrackingEvent(): HasOne
    {
        return $this->hasOne(TrackingEvent::class)->latestOfMany('event_time');
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class)->latest('detected_at');
    }

    public function openExceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class)->where('status', '!=', 'RESOLVED');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes (Slide 5, 10, 13)
    |--------------------------------------------------------------------------
    */

    public function scopeAccessibleBy(Builder $query, ?User $user): Builder
    {
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isCustomer()) {
            return $query->where('customer_id', $user->id);
        }

        // Regional operator restriction (e.g. Malaysia agent only manages shipments connected to Malaysia)
        if ($user->isRegionalOperator()) {
            $country = $user->assignedCountry();
            return $query->where(function (Builder $q) use ($country) {
                $q->whereHas('destination', function (Builder $dest) use ($country) {
                    $dest->where('country', $country);
                })->orWhereHas('origin', function (Builder $orig) use ($country) {
                    $orig->where('country', $country);
                });
            });
        }

        return $query;
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('current_status', $filters['status']);
        }

        if (!empty($filters['transport_mode'])) {
            $query->where('transport_mode', $filters['transport_mode']);
        }

        if (!empty($filters['weather_safety_status'])) {
            $query->where('weather_safety_status', $filters['weather_safety_status']);
        }

        if (!empty($filters['carrier_id'])) {
            $query->where('carrier_id', $filters['carrier_id']);
        }

        if (!empty($filters['origin_id'])) {
            $query->where('origin_id', $filters['origin_id']);
        }

        if (!empty($filters['destination_id'])) {
            $query->where('destination_id', $filters['destination_id']);
        }

        if (!empty($filters['delay_status'])) {
            $query->where('delay_status', $filters['delay_status']);
        }

        if (!empty($filters['from_date'])) {
            $query->whereDate('expected_departure', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $query->whereDate('expected_arrival', '<=', $filters['to_date']);
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Business Rule Helpers (Slide 6, 8)
    |--------------------------------------------------------------------------
    */

    public function isTerminal(): bool
    {
        $terminals = config('cargotrace.terminal_statuses', ['DELIVERED', 'CANCELLED']);
        return in_array($this->current_status, $terminals, true);
    }

    public function canTransitionTo(string $targetStatus): bool
    {
        if ($this->current_status === $targetStatus) {
            return true;
        }

        $transitions = config('cargotrace.allowed_transitions', []);
        $allowed = $transitions[$this->current_status] ?? [];

        return in_array($targetStatus, $allowed, true);
    }

    public function isDelayed(): bool
    {
        return $this->delay_status === 'DELAYED';
    }

    public function isAir(): bool
    {
        return ($this->transport_mode ?? 'SEA') === 'AIR';
    }

    public function isSea(): bool
    {
        return ($this->transport_mode ?? 'SEA') === 'SEA';
    }

    public function isWeatherHold(): bool
    {
        return ($this->weather_safety_status ?? 'CLEAR_TO_PROCEED') === 'WEATHER_HOLD';
    }

    public function getTransportModeLabel(): string
    {
        return $this->isAir() ? 'Jalur Udara (Air Freight)' : 'Jalur Laut (Sea Freight)';
    }

    public function getTransportIcon(): string
    {
        return $this->isAir() ? '✈️' : '🚢';
    }

    public function getVehicleName(): string
    {
        return $this->isAir() ? 'Pesawat Kargo' : 'Kapal Peti Kemas';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'PAID';
    }

    public function isUnpaid(): bool
    {
        return empty($this->payment_status) || $this->payment_status === 'UNPAID';
    }

    public function isWaitingVerification(): bool
    {
        return $this->payment_status === 'WAITING_VERIFICATION';
    }

    /**
     * Get price rate per kg based on transport mode.
     */
    public function getRatePerKgAttribute(): float
    {
        return (float) ($this->isAir() ? self::RATE_PER_KG_AIR : self::RATE_PER_KG_SEA);
    }

    public function getFormattedRatePerKgAttribute(): string
    {
        return 'Rp ' . number_format($this->rate_per_kg, 0, ',', '.') . ' / kg';
    }

    /**
     * Ensure total_cost is calculated as weight * rate_per_kg if 0 or not stored.
     */
    public function getTotalCostAttribute($value): float
    {
        $cost = (float) $value;
        if ($cost <= 0 && (float) ($this->attributes['weight'] ?? 0) > 0) {
            return (float) round(((float) $this->attributes['weight']) * $this->rate_per_kg);
        }
        return $cost;
    }

    /**
     * Textual calculation formula: e.g. "20,00 kg × Rp 25.000 / kg = Rp 500.000"
     */
    public function getCostCalculationFormulaAttribute(): string
    {
        $weightStr = number_format((float) ($this->weight ?? 0), 2, ',', '.') . ' kg';
        $rateStr = 'Rp ' . number_format($this->rate_per_kg, 0, ',', '.') . ' / kg';
        return "{$weightStr} × {$rateStr}";
    }

    public function getFormattedTotalCostAttribute(): string
    {
        return 'Rp ' . number_format($this->total_cost ?? 0, 0, ',', '.');
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        return match ($this->payment_status) {
            'PAID' => '<span class="badge bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2.5 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1"><i class="fas fa-check-circle"></i> Lunas</span>',
            'WAITING_VERIFICATION' => '<span class="badge bg-amber-500/10 text-amber-400 border border-amber-500/20 px-2.5 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1"><i class="fas fa-clock"></i> Verifikasi</span>',
            default => '<span class="badge bg-rose-500/10 text-rose-400 border border-rose-500/20 px-2.5 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> Belum Bayar</span>',
        };
    }

    /**
     * Build coordinate path for Leaflet map:
     * Origin -> all tracking events with lat/lng -> Destination
     */
    public function getMapWaypoints(): array
    {
        $points = [];

        if ($this->origin) {
            $points[] = [
                'type' => 'origin',
                'name' => $this->origin->name,
                'city' => $this->origin->city,
                'country' => $this->origin->country,
                'lat' => (float) $this->origin->latitude,
                'lng' => (float) $this->origin->longitude,
                'label' => 'Origin: ' . $this->origin->name,
            ];
        }

        foreach ($this->trackingEvents as $event) {
            if ($event->latitude && $event->longitude) {
                $points[] = [
                    'type' => $event->is_exception ? 'exception' : 'tracking',
                    'name' => $event->location_name,
                    'time' => $event->event_time->format('Y-m-d H:i'),
                    'status' => $event->status,
                    'description' => $event->description,
                    'lat' => (float) $event->latitude,
                    'lng' => (float) $event->longitude,
                    'label' => $event->status . ' - ' . $event->location_name,
                ];
            }
        }

        if ($this->destination) {
            $points[] = [
                'type' => 'destination',
                'name' => $this->destination->name,
                'city' => $this->destination->city,
                'country' => $this->destination->country,
                'lat' => (float) $this->destination->latitude,
                'lng' => (float) $this->destination->longitude,
                'label' => 'Destination: ' . $this->destination->name,
            ];
        }

        return $points;
    }
}
