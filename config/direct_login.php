<?php

return [
    // Reuse the product API credentials for request signing. Keep the token server-side.
    'providers' => [
        'baddies' => [
            'api_key' => 'inventory_products_api',
            'inventory_id' => (int) env('BADDIES_DIRECT_LOGIN_INVENTORY_ID', 1),
            'import_password_hash' => true,
        ],
    ],
    'token_minutes' => 480,
    'clock_skew_seconds' => 120,
];
