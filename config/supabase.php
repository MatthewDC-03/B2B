<?php

return [
    'url' => env('SUPABASE_URL'),
    // Prefer SUPABASE_KEY, fallback to SUPABASE_SERVICE_ROLE_KEY for backward compatibility
    'service_key' => env('SUPABASE_KEY', env('SUPABASE_SERVICE_ROLE_KEY')),
    // Default bucket for product/variant images (backward compatible)
    'bucket' => env('SUPABASE_BUCKET', 'products'),
    // Dedicated bucket for company logos
    'bucket_company_logo' => env('SUPABASE_BUCKET_COMPANY_LOGO', 'company_logo'),
    // Private bucket for payment receipts (wallet transactions & top-ups)
    'bucket_payment_receipts' => env('SUPABASE_BUCKET_PAYMENT_RECEIPTS', 'payment_receipts'),
];
