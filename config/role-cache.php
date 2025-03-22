<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Role Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the caching settings for roles and permissions.
    |
    */

    // Cache duration in seconds (default: 1 hour)
    'ttl' => env('ROLE_CACHE_TTL', 3600),

    // Cache tags
    'tags' => [
        'user_roles',
        'permissions',
    ],

    // Whether to enable role caching
    'enabled' => env('ROLE_CACHE_ENABLED', true),

    // Cache store to use (uses the default cache store if not specified)
    'store' => env('ROLE_CACHE_STORE', null),
];
