<?php

namespace App\Observers;

use App\Models\SystemSetting;
use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\Auth;

class SystemSettingObserver
{
    /**
     * Handle the SystemSetting "created" event.
     */
    public function created(SystemSetting $setting): void
    {
        $actorType = Auth::guard('admin')->check() ? 'admin' : 'system';
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : null;

        AdminAuditLog::log(
            action: 'system_setting.created',
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'SystemSetting',
            entityId: $setting->id,
            newValues: $setting->only(['key', 'value', 'type']),
            description: "System setting {$setting->key} created"
        );
    }

    /**
     * Handle the SystemSetting "updated" event.
     */
    public function updated(SystemSetting $setting): void
    {
        // Get changed attributes
        $changes = $setting->getChanges();
        $original = $setting->getOriginal();
        
        // Filter out timestamps
        $relevantChanges = array_diff_key($changes, array_flip(['updated_at', 'created_at']));
        
        if (empty($relevantChanges)) {
            return; // No relevant changes to log
        }

        $actorType = Auth::guard('admin')->check() ? 'admin' : 'system';
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : null;

        // Get old values for changed fields only
        $oldValues = array_intersect_key($original, $relevantChanges);

        AdminAuditLog::log(
            action: 'system_setting.updated',
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'SystemSetting',
            entityId: $setting->id,
            oldValues: $oldValues,
            newValues: $relevantChanges,
            description: "System setting {$setting->key} updated"
        );
    }

    /**
     * Handle the SystemSetting "deleted" event.
     */
    public function deleted(SystemSetting $setting): void
    {
        $actorType = Auth::guard('admin')->check() ? 'admin' : 'system';
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : null;

        AdminAuditLog::log(
            action: 'system_setting.deleted',
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'SystemSetting',
            entityId: $setting->id,
            oldValues: $setting->only(['key', 'value', 'type']),
            description: "System setting {$setting->key} deleted"
        );
    }
}
