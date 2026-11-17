<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

class AuditLogService
{
    /**
     * Record an audit log entry for security and change tracking.
     * Slide 10: Catat aktor, aksi, waktu, dan entity terkait.
     *
     * @param User|null $actor
     * @param string $action
     * @param Model $auditable
     * @param array|null $oldValues
     * @param array|null $newValues
     * @return AuditLog
     */
    public function log(?User $actor, string $action, Model $auditable, ?array $oldValues = null, ?array $newValues = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => $actor ? $actor->id : null,
            'action' => $action,
            'auditable_type' => get_class($auditable),
            'auditable_id' => $auditable->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip() ?? '127.0.0.1',
            'user_agent' => Request::userAgent() ?? 'System / CLI',
            'created_at' => now(),
        ]);
    }
}
