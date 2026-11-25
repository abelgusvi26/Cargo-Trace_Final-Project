<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'transport_mode',
        'contact_email',
        'contact_phone',
        'website',
        'is_active',
    ];

    public function isAir(): bool
    {
        return ($this->transport_mode ?? 'SEA') === 'AIR';
    }

    public function isSea(): bool
    {
        return ($this->transport_mode ?? 'SEA') === 'SEA';
    }

    public function getModeBadgeAttribute(): string
    {
        return $this->isAir() ? 'Jalur Udara ✈️' : 'Jalur Laut 🚢';
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }
}
