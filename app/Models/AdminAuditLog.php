<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminAuditLog extends Model
{
    protected $fillable = [
        'admin_id',
        'user_id',
        'actor_type',
        'action',
        'entity_type',
        'entity_id',
        'old_values',
        'new_values',
        'description',
        'ip_address',
        'user_agent',
        'source',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    /**
     * Get the admin who performed the action
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /**
     * Get the user who performed the action (for user activities)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the actor (admin or user) dynamically
     */
    public function actor()
    {
        if ($this->actor_type === 'admin' && $this->admin_id) {
            return $this->admin;
        }
        if ($this->actor_type === 'user' && $this->user_id) {
            return $this->user;
        }
        return null;
    }

    /**
     * Get actor name
     */
    public function getActorNameAttribute()
    {
        $actor = $this->actor();
        if ($actor) {
            return $actor->email ?? $actor->name ?? 'Unknown';
        }
        return 'System';
    }

    /**
     * Log an admin action (backward compatible)
     */
    public static function logAction(
        $adminId,
        string $action,
        string $entityType = null,
        $entityId = null,
        array $oldValues = null,
        array $newValues = null
    ) {
        return self::create([
            'admin_id' => $adminId,
            'actor_type' => 'admin',
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'source' => 'web',
        ]);
    }

    /**
     * Unified logging method for both admins and users
     */
    public static function log(
        string $action,
        string $actorType = 'user',
        $actorId = null,
        string $entityType = null,
        $entityId = null,
        array $oldValues = null,
        array $newValues = null,
        string $description = null,
        string $source = 'web'
    ) {
        $data = [
            'actor_type' => $actorType,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'source' => $source,
        ];

        if ($actorType === 'admin') {
            $data['admin_id'] = $actorId;
        } else {
            $data['user_id'] = $actorId;
        }

        return self::create($data);
    }
}
