<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['buyer','seller','supplier']);
    }

    public function view(User $user, Invoice $invoice): bool
    {
        $order = $invoice->order;
        if (!$order) return false;
        return $user->id == $order->buyer_id || $user->id == $order->seller_id || $user->role === 'super_admin';
    }
}
