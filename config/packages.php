<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Active Package Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration determines which package is currently active.
    | When developing, set this to the package you want to work on.
    | Set to null or empty to load all packages (production mode).
    |
    | Available packages:
    | - 'emamie/trader' - Trader package
    | - 'hafez/waas' - WAAS package
    |
    */

    'active_package' => env('ACTIVE_PACKAGE', null),

    /*
    |--------------------------------------------------------------------------
    | Package Routing Mode
    |--------------------------------------------------------------------------
    |
    | When set to true, only the active package will load its routes.
    | When set to false, all packages will load regardless of active_package.
    | Set to false in production to load all packages.
    |
    */

    'package_routing_enabled' => env('PACKAGE_ROUTING_ENABLED', true),
];

