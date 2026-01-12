<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | This option defines the default authentication "guard" and password
    | reset "broker" for your application. You may change these values
    | as required, but they're a perfect start for most applications.
    |
    */

    'defaults' => [
        'guard' => env('WAAS_GUARD', 'api'),
        'passwords' => env('WAAS_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Next, you may define every authentication guard for your application.
    | Of course, a great default configuration has been defined for you
    | which utilizes session storage plus the Eloquent user provider.
    |
    | All authentication guards have a user provider, which defines how the
    | users are actually retrieved out of your database or other storage
    | system used by the application. Typically, Eloquent is utilized.
    |
    | Supported: "session"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'api' => [
            'driver' => 'jwt',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | All authentication guards have a user provider, which defines how the
    | users are actually retrieved out of your database or other storage
    | system used by the application. Typically, Eloquent is utilized.
    |
    | If you have multiple user tables or models you may configure multiple
    | providers to represent the model / table. These providers may then
    | be assigned to any extra authentication guards you have defined.
    |
    | Supported: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('WAAS_MODEL', App\Models\User::class),
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | These configuration options specify the behavior of Laravel's password
    | reset functionality, including the table utilized for token storage
    | and the user provider that is invoked to actually retrieve users.
    |
    | The expiry time is the number of minutes that each reset token will be
    | considered valid. This security feature keeps tokens short-lived so
    | they have less time to be guessed. You may change this as needed.
    |
    | The throttle setting is the number of seconds a user must wait before
    | generating more password reset tokens. This prevents the user from
    | quickly generating a very large amount of password reset tokens.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('WAAS_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Here you may define the amount of seconds before a password confirmation
    | window expires and users are asked to re-enter their password via the
    | confirmation screen. By default, the timeout lasts for three hours.
    |
    */

    'password_timeout' => env('WAAS_PASSWORD_TIMEOUT', 10800),

    /*
    |--------------------------------------------------------------------------
    | Disable Authentication (Local Development Only)
    |--------------------------------------------------------------------------
    |
    | When set to true, authentication will be bypassed for all API endpoints.
    | This setting ONLY works in non-production environments for security.
    | Set AUTH_DISABLED=true in your .env file for local development.
    |
    */

    'disabled' => env('AUTH_DISABLED', false),

    'admin' => [
        // config for sso (clinet)
        'client_id' => env('WAAS_ADMIN_CLIENT_ID'), 
        'base_url' => env('WAAS_ADMIN_BASE_URL', 'https://haram-api.razavi.ir/auth'),
        'cache_keys_ttl' => env('WAAS_ADMIN_CACHE_KEYS_TTL', 36000),
        'issuer' => env('WAAS_ADMIN_ISSUER', 'http://haram-api.razavi.ir'),
        'leeway' => (int)env('WAAS_ADMIN_LEEWAY', 60),


        // config for admin create jwt for admin auth (server)
        'public_key' => env('WAAS_ADMIN_PUBLIC_KEY', ''),
        'private_key' => env('WAAS_ADMIN_PRIVATE_KEY', ''),
        'private_key_passphrase' => env('WAAS_ADMIN_PRIVATE_KEY_PASSPHRASE',''),
        'jwt_ttl' => (int)env('WAAS_ADMIN_JWT_TTL', 2592000),
        'jwt_refresh_ttl' => (int)env('WAAS_ADMIN_JWT_REFRESH_TTL', 2592000), // 30 days
        'issuer' => env('WAAS_ADMIN_ISSUER', 'http://haram-api.razavi.ir'),

    ],

    'app' => [
        // config for app create jwt for front auth (server)
        'public_key' => env('WAAS_APP_PUBLIC_KEY', ''),
        'private_key' => env('WAAS_APP_PRIVATE_KEY', ''),
        'private_key_passphrase' => env('WAAS_APP_PRIVATE_KEY_PASSPHRASE',''),
        'jwt_ttl' => (int)env('WAAS_APP_JWT_TTL', 2592000),
        'jwt_refresh_ttl' => (int)env('WAAS_APP_JWT_REFRESH_TTL', 2592000), // 30 days
        'issuer' => env('WAAS_APP_ISSUER', 'http://haram-api.razavi.ir'),

        // config for app sso (client)
        'base_url' => env('WAAS_APP_BASE_URL', 'https://haram-api.razavi.ir/auth'),
        'cache_keys_ttl' => env('WAAS_APP_CACHE_KEYS_TTL', 36000), // 10 hours
        // 'issuer' => env('WAAS_APP_ISSUER', 'http://haram-api.razavi.ir/auth/app/v1/verify'),
        'leeway' => (int)env('WAAS_APP_LEEWAY', 60), // 60 seconds
    ],

    'shad' => [
        'landing_id' => env('SHAD_LANDING_ID'),
        'username' => env('SHAD_USERNAME'),
        'password' => env('SHAD_PASSWORD'),
        'api_url' => env('SHAD_API_URL', 'https://shadapi.noyanet.com/api/v1'),
    ],

];
