<?php

return [
    // Reuse the product API key; every trusted website needs an independent signing secret.
    // An unset/short signing secret leaves that provider disabled.
    'providers' => [
        'baddies' => [
            'api_key' => 'inventory_products_api',
            'signing_secret' => env('BADDIES_DIRECT_LOGIN_SIGNING_SECRET'),
            'inventory_id' => (int) env('BADDIES_DIRECT_LOGIN_INVENTORY_ID', 1),
            'import_password_hash' => true,
        ],
    ],
    'token_minutes' => 480,
    'clock_skew_seconds' => 120,
];
