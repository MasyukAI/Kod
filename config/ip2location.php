<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | IP2Location Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure your IP2Location settings including the download
    | token and database code. These settings are used by the download command
    | to fetch the latest IP2Location database.
    |
    */

    'token' => env('IP2LOCATION_TOKEN', ''),

    'database_code' => env('IP2LOCATION_DATABASE_CODE', 'DB11LITEBINIPV6'),

    'paths' => [
        'temp' => storage_path('app/temp/ip2location'),
        'database' => database_path('ip2location'),
    ],

    'download_url' => env('IP2LOCATION_DOWNLOAD_URL'),

    'download_url_direct' => env('IP2LOCATION_DOWNLOAD_URL_DIRECT'),
];
