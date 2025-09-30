<?php

namespace App\Services;

use App\Models\Order;

class CommissionService
{
    public function buyerFee(Order $order): float
    {
        $rate = (float) (config('wallet.buyer_fee_rate', 0.00));
        $amount = (float) $order->total_amount;
        return round($amount * $rate, 2);
    }

    public function supplierFee(Order $order): float
    {
        $rate = (float) (config('wallet.supplier_fee_rate', 0.00));
        $amount = (float) $order->total_amount;
        return round($amount * $rate, 2);
    }
}
