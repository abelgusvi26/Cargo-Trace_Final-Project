<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'company',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Role Helper Methods (Slide 5: User roles & permissions)
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOperator(): bool
    {
        return $this->role === 'operator';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function assignedCountry(): ?string
    {
        if ($this->email === 'operator.my@cargotrace.test' || str_contains($this->email, '.my@') || str_contains($this->company ?? '', 'Malaysia')) {
            return 'Malaysia';
        }

        return null;
    }

    public function isRegionalOperator(): bool
    {
        return $this->isOperator() && $this->assignedCountry() !== null;
    }

    public function regionLabel(): string
    {
        if ($this->isRegionalOperator()) {
            return '🇲🇾 Agen Malaysia (' . $this->assignedCountry() . ')';
        }

        if ($this->isOperator()) {
            return '🇮🇩 Hub Padang (Indonesia)';
        }

        return match ($this->role) {
            'admin' => 'Administrator Global',
            'customer' => 'Customer Konsinyasi',
            default => ucfirst($this->role),
        };
    }

    public function canManageShipments(): bool
    {
        return in_array($this->role, ['admin', 'operator'], true);
    }

    public function canManageExceptions(): bool
    {
        return in_array($this->role, ['admin', 'operator'], true);
    }

    public function canViewAuditLogs(): bool
    {
        return $this->isAdmin();
    }

    public function canManageUsers(): bool
    {
        return $this->isAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'customer_id');
    }

    public function createdTrackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class, 'created_by');
    }

    public function createdExceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class, 'created_by');
    }

    public function resolvedExceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class, 'resolved_by');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id')->latest();
    }

    public function unreadNotifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id')->whereNull('read_at')->latest();
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }
}
