<?php

namespace App\Observers;

use App\Models\Products;
use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\Auth;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Products $product): void
    {
        $actorType = Auth::guard('admin')->check() ? 'admin' : (Auth::check() ? 'user' : 'system');
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : Auth::id();

        AdminAuditLog::log(
            action: 'product.created',
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'Products',
            entityId: $product->id,
            newValues: $product->only(['name', 'description', 'price', 'is_approved']),
            description: "Product {$product->name} (ID {$product->id}) was created"
        );
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Products $product): void
    {
        // Get changed attributes
        $changes = $product->getChanges();
        $original = $product->getOriginal();
        
        // Filter out timestamps
        $relevantChanges = array_diff_key($changes, array_flip(['updated_at', 'created_at']));
        
        if (empty($relevantChanges)) {
            return; // No relevant changes to log
        }

        // Determine actor
        $actorType = Auth::guard('admin')->check() ? 'admin' : (Auth::check() ? 'user' : 'system');
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : Auth::id();

        // Determine specific action based on what changed
        $action = $this->determineProductAction($relevantChanges);

        // Get old values for changed fields only
        $oldValues = array_intersect_key($original, $relevantChanges);

        AdminAuditLog::log(
            action: $action,
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'Products',
            entityId: $product->id,
            oldValues: $oldValues,
            newValues: $relevantChanges,
            description: "Product {$product->name} (ID {$product->id}) {$action}"
        );
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Products $product): void
    {
        $actorType = Auth::guard('admin')->check() ? 'admin' : (Auth::check() ? 'user' : 'system');
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : Auth::id();

        AdminAuditLog::log(
            action: 'product.deleted',
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'Products',
            entityId: $product->id,
            oldValues: $product->only(['name', 'description', 'price', 'is_approved']),
            description: "Product {$product->name} (ID {$product->id}) was deleted"
        );
    }

    /**
     * Determine specific action based on what changed
     */
    private function determineProductAction(array $changes): string
    {
        if (isset($changes['is_approved'])) {
            return $changes['is_approved'] ? 'product.approved' : 'product.rejected';
        }
        
        return 'product.updated';
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Products $product): void
    {
        //
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Products $product): void
    {
        //
    }
}
