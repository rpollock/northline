<?php

return [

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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'shopify' => [
        'webhook_secret' => env('SHOPIFY_WEBHOOK_SECRET'),
    ],

    'storefront' => [
        'origin' => env('STOREFRONT_ORIGIN', 'http://127.0.0.1:8000'),
        'origins' => array_values(array_filter(array_map(
            trim(...),
            explode(',', (string) env(
                'STOREFRONT_ORIGINS',
                'https://evorapharma.co.uk,https://www.evorapharma.co.uk,https://evorapharma.on-forge.com'
            ))
        ))),
    ],

    'catalogue' => [
        'url' => env('CATALOGUE_URL', 'https://evorapharma.co.uk'),
        'coupon_token' => env('COUPON_API_TOKEN'),
    ],

];
