<?php

namespace App\Services;

use App\Models\Order;
use App\Services\SettingsService;

class CommissionService
{
    public function buyerFee(Order $order): float
    {
        $amount = (float) $order->total_amount;
        /** @var SettingsService $settings */
        $settings = app(SettingsService::class);
        $type = (string) $settings->get('transaction_buyer_type', 'percentage');
        $value = (float) $settings->get('transaction_buyer_value', null);

        if ($value === null) {
            // Fallback to config rate when no setting stored
            $rate = (float) (config('wallet.buyer_fee_rate', 0.00));
            return round($amount * $rate, 2);
        }

        if ($type === 'flat') {
            return round(max(0, $value), 2);
        }

        // percentage: stored as decimal fraction (e.g., 0.02 for 2%)
        return round($amount * max(0, $value), 2);
    }

    public function supplierFee(Order $order): float
    {
        $amount = (float) $order->total_amount;
        /** @var SettingsService $settings */
        $settings = app(SettingsService::class);
        $type = (string) $settings->get('transaction_supplier_type', 'percentage');
        $value = (float) $settings->get('transaction_supplier_value', null);

        if ($value === null) {
            // Fallback to config rate when no setting stored
            $rate = (float) (config('wallet.supplier_fee_rate', 0.00));
            return round($amount * $rate, 2);
        }

        if ($type === 'flat') {
            return round(max(0, $value), 2);
        }

        // percentage: stored as decimal fraction (e.g., 0.02 for 2%)
        return round($amount * max(0, $value), 2);
    }
}
