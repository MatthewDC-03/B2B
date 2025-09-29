<?php

return [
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
