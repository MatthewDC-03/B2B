<?php

namespace App\Observers;

use App\Models\Invoice;
use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\Auth;

class InvoiceObserver
{
    /**
     * Handle the Invoice "created" event.
     */
    public function created(Invoice $invoice): void
    {
        $actorType = Auth::guard('admin')->check() ? 'admin' : (Auth::check() ? 'user' : 'system');
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : Auth::id();

        AdminAuditLog::log(
            action: 'invoice.created',
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'Invoice',
            entityId: $invoice->id,
            newValues: $invoice->only(['invoice_number', 'total_amount', 'status']),
            description: "Invoice {$invoice->invoice_number} created"
        );
    }

    /**
     * Handle the Invoice "updated" event.
     */
    public function updated(Invoice $invoice): void
    {
        // Get changed attributes
        $changes = $invoice->getChanges();
        $original = $invoice->getOriginal();
        
        // Filter out timestamps
        $relevantChanges = array_diff_key($changes, array_flip(['updated_at', 'created_at']));
        
        if (empty($relevantChanges)) {
            return; // No relevant changes to log
        }

        $actorType = Auth::guard('admin')->check() ? 'admin' : (Auth::check() ? 'user' : 'system');
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : Auth::id();

        // Determine specific action based on what changed
        $action = $this->determineInvoiceAction($relevantChanges);

        // Get old values for changed fields only
        $oldValues = array_intersect_key($original, $relevantChanges);

        AdminAuditLog::log(
            action: $action,
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'Invoice',
            entityId: $invoice->id,
            oldValues: $oldValues,
            newValues: $relevantChanges,
            description: "Invoice {$invoice->invoice_number} {$action}"
        );
    }

    /**
     * Handle the Invoice "deleted" event.
     */
    public function deleted(Invoice $invoice): void
    {
        $actorType = Auth::guard('admin')->check() ? 'admin' : (Auth::check() ? 'user' : 'system');
        $actorId = Auth::guard('admin')->check() ? Auth::guard('admin')->id() : Auth::id();

        AdminAuditLog::log(
            action: 'invoice.deleted',
            actorType: $actorType,
            actorId: $actorId,
            entityType: 'Invoice',
            entityId: $invoice->id,
            oldValues: $invoice->only(['invoice_number', 'total_amount', 'status']),
            description: "Invoice {$invoice->invoice_number} deleted"
        );
    }

    /**
     * Determine specific action based on what changed
     */
    private function determineInvoiceAction(array $changes): string
    {
        if (isset($changes['status'])) {
            return match($changes['status']) {
                'paid' => 'invoice.marked_paid',
                'void' => 'invoice.voided',
                default => 'invoice.updated'
            };
        }
        
        if (isset($changes['total_amount'])) {
            return 'invoice.regenerated';
        }
        
        return 'invoice.updated';
    }
}
