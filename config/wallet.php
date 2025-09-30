<?php

return [
    // Commission rates (decimal fractions). Keep small defaults for safety.
    'buyer_fee_rate' => env('WALLET_BUYER_FEE_RATE', 0.00), // e.g., 0.02 for 2%
    'supplier_fee_rate' => env('WALLET_SUPPLIER_FEE_RATE', 0.00), // e.g., 0.02 for 2%

    // Maximum allowed amount for a single top-up request
    'topup' => [
        'max_amount' => env('WALLET_TOPUP_MAX_AMOUNT', 100000),
        // --- [B2B Wallet Top-Up] Set to true to disable legacy immediate credit route /wallet/top-up ---
        'disable_legacy' => env('WALLET_TOPUP_DISABLE_LEGACY', true),
        // Supported modes for user-submitted top-ups
        'modes' => [
            'bank_transfer',
            'online_payment',
            'credit_debit_card',
            'paypal',
            'gcash',
            'over_the_counter',
            'other',
        ],
    ],
];
