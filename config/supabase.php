<?php

return [
    'url' => env('SUPABASE_URL'),
    'service_key' => env('SUPABASE_SERVICE_ROLE_KEY'),
    'bucket' => env('SUPABASE_BUCKET', 'products'),
];
