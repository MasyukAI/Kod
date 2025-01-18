<?php

declare(strict_types=1);

return [
    /*
     * ---------------------------------------------------------------
     * Formatting
     * ---------------------------------------------------------------
     */
    'format_numbers' => env('LARAVEL_CART_FORMAT_VALUES', false),

    'decimals' => env('LARAVEL_CART_DECIMALS', 0),

    'round_mode' => env('LARAVEL_CART_ROUND_MODE', 'down'),

    /*
     * ---------------------------------------------------------------
     * Persistence
     * ---------------------------------------------------------------
     */
    'storage' => App\Services\DBStorage::class,

    /*
     * ---------------------------------------------------------------
     * Events
     * ---------------------------------------------------------------
     */
    'events' => null,
];
