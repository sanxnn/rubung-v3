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

    'rajongkir' => [
        'api_key' => env('RAJAONGKIR_API_KEY'),
        'origin_search' => env('RAJAONGKIR_ORIGIN_SEARCH', 'Sumbersari,Jember'),
        'courier' => env('RAJAONGKIR_COURIER', 'jnt'),
        'weight' => (int) env('RAJAONGKIR_WEIGHT', 2000),
    ],

    'storefront' => [
        'public_email' => env('STOREFRONT_EMAIL'),
        'android_apk_url' => 'https://github.com/sanxnn/batik_app/releases/download/v2.0.0/batik-app-v2.0.0.apk',
        'app_store_url' => env('STOREFRONT_APP_STORE_URL'),
    ],

    'contact' => [
        'email' => env('CONTACT_EMAIL', env('MAIL_FROM_ADDRESS')),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
