<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'microservices'=>[
        'auth' => env('AUTH_SERVICE_URL'),
        'product' => env('PRODUCT_SERVICE_URL'),
        'order' => env('ORDER_SERVICE_URL'),
        'inventory' => env('INVENTORY_SERVICE_URL'),
        'payment' => env('PAYMENT_SERVICE_URL'),
    ],
    'endpoints'=>[
        'order_endpoint'=>env('ORDER_SERVICE_API_ENDPOINT'),
        'payment_endpoint'=>env('PAYMENT_SERVICE_API_ENDPOINT'),
        'inventory_endpoint'=>env('INVENTORY_SERVICE_API_ENDPOINT'),
        'product_endpoint'=>env('PRODUCT_SERVICE_API_ENDPOINT'),
        'auth_endpoint'=>env('AUTH_SERVICE_API_ENDPOINT'),
    ],

];
