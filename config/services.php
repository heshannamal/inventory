<?php

return [
    'shopify' => [
        'store' => env('SHOPIFY_STORE'),
        'token' => env('SHOPIFY_ACCESS_TOKEN'),
        'client_id' => env('SHOPIFY_CLIENT_ID'),
        'client_secret' => env('SHOPIFY_CLIENT_SECRET'),
        'export_product_ids' => env('SHOPIFY_EXPORT_PRODUCT_IDS', ''),
    ],


    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_REDIRECT_URL'),
    ],

    'shippo' => [
        'key' => env('SHIPPO_API_KEY')
    ],

    'usps' => [
        'base_url' => env('USPS_BASE_URL', 'https://apis.usps.com'),
        'oauth_url' => env('USPS_OAUTH_URL', env('USPS_BASE_URL', 'https://apis.usps.com')),
        'payment_url' => env('USPS_PAYMENT_URL', env('USPS_BASE_URL', 'https://apis.usps.com')),
        'api_url' => env('USPS_API_URL', env('USPS_BASE_URL', 'https://apis.usps.com')),
        'consumer_key' => env('USPS_CONSUMER_KEY'),
        'consumer_secret' => env('USPS_CONSUMER_SECRET'),
        'origin_zip' => env('USPS_ORIGIN_ZIP', '94901'),
        'crid' => env('USPS_CRID'),
        'mid' => env('USPS_MID'),
        'manifest_mid' => env('USPS_MANIFEST_MID'),
        'account_type' => env('USPS_ACCOUNT_TYPE', 'EPS'),
        'account_number' => env('USPS_ACCOUNT_NUMBER'),
    ],

    // 'usps' => [
    //     'base_url' =>'https://api.usps.com',
    //     'consumer_key' => 'FTWdsyp7TdAi7sEAwrvsBPnUogV8nUl7e3CkM8E4tgFpCWo8',
    //     'consumer_secret' => 'AbsxmNKMoHmDd6Dk0nkwCTKqZSiHvrR1wqvniz5jCZc4fktuB6dLsMxYAxT6D0N8',
    //     'origin_zip' => '94901',
    // ],

    'geoverio' => [
        'key' => env('GEOVERIO_API_KEY'),
        'url' => env('GEOVERIO_API_URL', 'https://tax.geoverio.com/v1/tax'),
    ],
    'qbo' => [
        'client_id' => env('QBO_CLIENT_ID'),
        'client_secret' => env('QBO_CLIENT_SECRET'),
        'redirect_uri' => env('QBO_REDIRECT_URI'),
        'environment' => env('QBO_ENVIRONMENT', 'sandbox'),
    ],
];
