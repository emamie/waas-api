<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Storage Package Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the Storage package.
    |
    */

    'version' => '1.0.0',
    'api_prefix' => 'api/storage',

    'database' => [
        'connection' => env('STORAGE_DB_CONNECTION', 'pgsql'),
        'prefix' => env('STORAGE_DB_PREFIX', 'storage_'),
    ],

    'pagination' => [
        'per_page' => env('STORAGE_PER_PAGE', 15),
    ],

    'files' => [
        'disk' => env('STORAGE_DISK', 'local'),
        'path' => env('STORAGE_PATH', 'storage/files'),
        'max_size' => env('STORAGE_MAX_SIZE', 10240), // in KB
    ],
];
