<?php

namespace App\Observers;

use App\Models\User;
use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\Auth;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $actorType = Auth::guard('admin')->check() ? 'admin' : 'user';
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : $user->id;

        AdminAuditLog::log(
            action: 'user.created',
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'User',
            entityId: $user->id,
            newValues: $user->only(['email', 'companyname', 'role', 'is_approved']),
            description: "User {$user->email} (ID {$user->id}) registered"
        );
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        // Get changed attributes
        $changes = $user->getChanges();
        $original = $user->getOriginal();
        
        // Filter out timestamps and irrelevant fields
        $relevantChanges = array_diff_key($changes, array_flip(['updated_at', 'last_seen_at', 'remember_token', 'is_online']));
        
        if (empty($relevantChanges)) {
            return; // No relevant changes to log
        }

        // Determine actor
        $actorType = Auth::guard('admin')->check() ? 'admin' : (Auth::check() ? 'user' : 'system');
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : (Auth::id() ?? $user->id);

        // Determine specific action based on what changed
        $action = $this->determineUserAction($relevantChanges);

        // Get old values for changed fields only
        $oldValues = array_intersect_key($original, $relevantChanges);

        AdminAuditLog::log(
            action: $action,
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'User',
            entityId: $user->id,
            oldValues: $oldValues,
            newValues: $relevantChanges,
            description: "User {$user->email} (ID {$user->id}) {$action}"
        );
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        $actorType = Auth::guard('admin')->check() ? 'admin' : (Auth::check() ? 'user' : 'system');
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : (Auth::id() ?? $user->id);

        AdminAuditLog::log(
            action: 'user.deleted',
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'User',
            entityId: $user->id,
            oldValues: $user->only(['email', 'companyname', 'role', 'is_approved', 'status']),
            description: "User {$user->email} (ID {$user->id}) deleted"
        );
    }

    /**
     * Determine specific action based on what changed
     */
    private function determineUserAction(array $changes): string
    {
        if (isset($changes['is_approved'])) {
            return $changes['is_approved'] ? 'user.approved' : 'user.rejected';
        }
        if (isset($changes['status'])) {
            return match($changes['status']) {
                'active' => 'user.activated',
                'inactive' => 'user.deactivated',
                'suspended' => 'user.suspended',
                default => 'user.updated'
            };
        }
        if (isset($changes['password'])) {
            return 'user.password_reset';
        }
        
        return 'user.updated';
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
