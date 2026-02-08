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

    /*
    |--------------------------------------------------------------------------
    | External API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the external OtoTrader API
    |
    */
    'external_api' => [
        'url' => env('OTOTRADER_API_URL', 'https://api.ototrader.ir'),
        'timeout' => env('OTOTRADER_API_TIMEOUT', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | SMS Service Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for MessageWay SMS service
    | Get apiKey from https://msgway.com/dashboard/projects
    |
    */
    'sms' => [
        'messageway' => [
            'base_url' => env('MESSAGEWAY_BASE_URL', 'https://api.msgway.com'),
            'api_key' => env('SMS_APIKEY', env('MESSAGEWAY_API_KEY', '')),
            'accept_language' => env('MESSAGEWAY_ACCEPT_LANGUAGE', 'fa'),
            'timeout' => env('MESSAGEWAY_TIMEOUT', 30),
            'default_provider' => env('MESSAGEWAY_DEFAULT_PROVIDER', 1),
            'default_country_code' => env('MESSAGEWAY_DEFAULT_COUNTRY_CODE', null),
            'otp_pattern' => env('SMS_OTP_PATTERN', null),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Session Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for admin session storage in Redis
    |
    */
    'admin_session_ttl' => env('TRADER_ADMIN_SESSION_TTL', 86400*300), // 30days in seconds
];

