<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WAAS Package Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the WAAS package.
    |
    */

    'version' => '1.0.0',
    'api_prefix' => 'api/waas',

    'database' => [
        'connection' => env('WAAS_DB_CONNECTION', 'pgsql'),
        'prefix' => env('WAAS_DB_PREFIX', 'waas_'),
    ],

    'pagination' => [
        'per_page' => env('WAAS_PER_PAGE', 15),
    ],
];
