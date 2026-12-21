<?php

return [
    // Each trusted website must have its own API key and independent signing secret.
    // An unset/short signing secret leaves that provider disabled.
    'providers' => [
        'baddies' => [
            'api_key' => env('BADDIES_DIRECT_LOGIN_API_KEY', 'baddies_shop_auth_api'),
            'signing_secret' => env('BADDIES_DIRECT_LOGIN_SIGNING_SECRET'),
            'inventory_id' => (int) env('BADDIES_DIRECT_LOGIN_INVENTORY_ID', 2),
            'import_password_hash' => true,
        ],
    ],
    'token_minutes' => 480,
    'clock_skew_seconds' => 120,
];
