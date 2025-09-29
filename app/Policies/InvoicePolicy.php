<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        // Allow broader access for listing invoices in buyer area.
        // Some users may have null or alternative role labels; treat null as 'buyer'.
        $role = strtolower((string)($user->role ?? 'buyer'));
        return in_array($role, ['buyer','seller','supplier','user','customer','admin','super_admin'], true);
    }

    public function view(User $user, Invoice $invoice): bool
    {
        $order = $invoice->order;
        if (!$order) return false;
        return $user->id == $order->buyer_id || $user->id == $order->seller_id || $user->role === 'super_admin';
    }
}
