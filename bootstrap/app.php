<?php

use App\Http\Middleware\AuthSystem;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Sentry\Laravel\Integration;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(

        using: function () {

            // System Routes
            Route::middleware(['api'])
                ->prefix('system/v1')
                ->group(base_path('routes/system/v1/api.php'));
            Route::middleware('web')->group(base_path('routes/web.php'));    
            Route::middleware('api')->group(base_path('routes/api.php'));                      
  
        },     
 
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'AuthSystem' => AuthSystem::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // sentry integrate
        Integration::handles($exceptions);
    })->create();
