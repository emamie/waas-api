<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Trader Package Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the Trader package
    |
    */

    'database' => [
        'connection' => env('TRADER_DB_CONNECTION', 'pgsql'),
        'prefix' => env('TRADER_DB_PREFIX', 'trader_'),
    ],

    'api' => [
        'version' => 'v1',
        'prefix' => 'api/trader',
    ],

    'pagination' => [
        'per_page' => env('TRADER_PER_PAGE', 15),
    ],
];

