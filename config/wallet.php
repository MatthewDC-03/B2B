<?php

return [
    // Maximum allowed amount for a single top-up request
    'topup' => [
        'max_amount' => env('WALLET_TOPUP_MAX_AMOUNT', 100000),
        // --- [B2B Wallet Top-Up] Set to true to disable legacy immediate credit route /wallet/top-up ---
        'disable_legacy' => env('WALLET_TOPUP_DISABLE_LEGACY', false),
    ],
];
