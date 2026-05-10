<?php

declare(strict_types=1);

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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_SES_ACCESS_KEY_ID'),
        'secret' => env('AWS_SES_SECRET_ACCESS_KEY'),
        'region' => env('AWS_SES_DEFAULT_REGION') ?: env('AWS_DEFAULT_REGION', 'ap-southeast-1'),
    ],

    'github' => [
        'client_id' => env('GITHUB_CLIENT_ID'),
        'client_secret' => env('GITHUB_CLIENT_SECRET'),
        'redirect' => env('GITHUB_REDIRECT_URI'),
        'scopes' => ['read:user'],
    ],

    'twitter' => [
        'client_id' => env('TWITTER_CLIENT_ID'),
        'client_secret' => env('TWITTER_CLIENT_SECRET'),
        'redirect' => env('TWITTER_REDIRECT_URI'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
        'scopes' => ['openid', 'profile', 'email'],
        'cloud' => [
            'project_id' => env('GOOGLE_CLOUD_PROJECT_ID'),
            'credentials_path' => env('GOOGLE_CLOUD_CREDENTIALS_PATH'),
            'vision_api' => [
                'enabled' => env('GOOGLE_CLOUD_VISION_ENABLED', true),
                'region' => env('GOOGLE_CLOUD_REGION', 'global'),
            ],
        ],
    ],

    'apple' => [
        'client_id' => env('APPLE_CLIENT_ID'),
        'client_secret' => env('APPLE_CLIENT_SECRET'),
        'redirect' => env('APPLE_REDIRECT_URI'),
    ],

    'microsoft' => [
        'client_id' => env('MICROSOFT_CLIENT_ID'),
        'client_secret' => env('MICROSOFT_CLIENT_SECRET'),
        'redirect' => env('MICROSOFT_REDIRECT_URI'),
        'proxy' => env('MICROSOFT_PROXY'),  // Optional, will be used for all requests
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'senangpay' => [
        'merchant_id' => env('SENANGPAY_MERCHANT_ID'),
        'secret_key' => env('SENANGPAY_SECRET_KEY'),
        'url' => env('SENANGPAY_URL'),
        'get_tokenization' => env('SENANGPAY_GET_TOKENIZATION'),
        'url_default' => env('SENANGPAY_URL_DEFAULT'),
    ],
];
