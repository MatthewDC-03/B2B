<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view any orders.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['buyer', 'seller', 'supplier']);
    }

    /**
     * Determine whether the user can view a specific order.
     */
    public function view(User $user, Order $order): bool
    {
        return $user->role === 'super_admin'
            || (string)$user->id === (string)$order->buyer_id
            || (string)$user->id === (string)$order->seller_id;
    }

    /**
     * Determine whether the user can create a new order.
     */
    public function create(User $user): bool
    {
        return $user->role === 'buyer';
    }

    /**
     * Determine whether the user can update an order (seller actions like marking shipped).
     */
    public function update(User $user, Order $order): bool
    {
        return $user->role === 'super_admin'
            || (string)$user->id === (string)$order->seller_id;
    }

    /**
     * Determine whether the seller can approve/reject a pending order.
     */
    public function approve(User $user, Order $order): bool
    {
        $isSeller = in_array($user->role, ['seller', 'supplier']);
        return $isSeller && (string)$user->id === (string)$order->seller_id && $order->status === 'pending';
    }

    /**
     * Determine whether the seller can mark an order as shipped.
     */
    public function ship(User $user, Order $order): bool
    {
        $isSeller = in_array($user->role, ['seller', 'supplier']);
        return $isSeller && (string)$user->id === (string)$order->seller_id && in_array($order->status, ['approved', 'confirmed']);
    }

    /**
     * Determine whether the seller can mark an order as completed.
     */
    public function complete(User $user, Order $order): bool
    {
        $isSeller = in_array($user->role, ['seller', 'supplier']);
        return $isSeller && (string)$user->id === (string)$order->seller_id && $order->status === 'shipped';
    }

    /**
     * Determine whether the user can cancel their order.
     */
    public function cancel(User $user, Order $order): bool
    {
        return $user->role === 'buyer'
            && (string)$user->id === (string)$order->buyer_id
            && $order->status === 'pending';
    }

    /**
     * Determine whether the user can delete an order.
     */
    public function delete(User $user, Order $order): bool
    {
        return $user->role === 'super_admin';
    }

    /**
     * Restore is not allowed.
     */
    public function restore(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Force delete is not allowed.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        return false;
    }
}
