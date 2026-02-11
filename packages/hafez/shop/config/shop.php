<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shop Package Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the Shop package.
    |
    */

    'version' => '1.0.0',
    'api_prefix' => 'api/shop',

    'database' => [
        'connection' => env('SHOP_DB_CONNECTION', 'pgsql'),
    ],
];
