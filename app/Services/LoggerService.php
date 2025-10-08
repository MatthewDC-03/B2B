<?php

namespace App\Services;

use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\Auth;

/**
 * Unified Logger Service
 * 
 * This service now uses AdminAuditLog for all logging (admin and user activities)
 * Legacy Log model is deprecated
 */
class LoggerService
{
    /**
     * Log an action (unified for both admins and users)
     * 
     * @param string $action Action performed (login, logout, create, update, delete, etc.)
     * @param string|null $description Optional description
     * @param int|null $userId User or Admin ID (auto-detected if null)
     * @param string $actorType 'user' or 'admin'
     * @param string $source 'web', 'api', 'mobile'
     * @param string|null $entityType Optional entity type (User, Product, Order, etc.)
     * @param int|null $entityId Optional entity ID
     * @param array|null $oldValues Optional old values for change tracking
     * @param array|null $newValues Optional new values for change tracking
     */
    public static function log(
        string $action,
        string $description = null,
        $userId = null,
        string $actorType = 'user',
        string $source = 'web',
        string $entityType = null,
        $entityId = null,
        array $oldValues = null,
        array $newValues = null
    ) {
        // Auto-detect user ID if not provided
        if (!$userId) {
            if ($actorType === 'admin' && Auth::guard('admin')->check()) {
                $userId = Auth::guard('admin')->id();
            } elseif (Auth::check()) {
                $userId = Auth::id();
            }
        }

        return AdminAuditLog::log(
            action: $action,
            actorType: $actorType,
            actorId: $userId,
            entityType: $entityType,
            entityId: $entityId,
            oldValues: $oldValues,
            newValues: $newValues,
            description: $description,
            source: $source
        );
    }

    /**
     * Quick log for user actions
     */
    public static function logUser(
        string $action,
        string $description = null,
        $userId = null,
        string $entityType = null,
        $entityId = null
    ) {
        return self::log(
            action: $action,
            description: $description,
            userId: $userId,
            actorType: 'user',
            entityType: $entityType,
            entityId: $entityId
        );
    }

    /**
     * Quick log for admin actions
     */
    public static function logAdmin(
        string $action,
        string $description = null,
        $adminId = null,
        string $entityType = null,
        $entityId = null
    ) {
        return self::log(
            action: $action,
            description: $description,
            userId: $adminId,
            actorType: 'admin',
            entityType: $entityType,
            entityId: $entityId
        );
    }
}
