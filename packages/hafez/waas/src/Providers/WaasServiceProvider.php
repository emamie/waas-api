<?php

namespace Hafez\Waas\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Traits\HasPackageDomainRouting;

class WaasServiceProvider extends ServiceProvider
{
    use HasPackageDomainRouting;

    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register configuration
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/waas.php',
            'waas'
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publish configuration
        $this->publishes([
            __DIR__ . '/../../config/waas.php' => config_path('waas.php'),
        ], 'waas-config');

        // Load routes
        $this->loadRoutes();
    }

    /**
     * Load package routes
     */
    protected function loadRoutes(): void
    {
        // Check if this package should load routes based on active package configuration
        if (!$this->shouldLoadRoutes('hafez/waas')) {
            return;
        }

        // Load API routes
        Route::middleware(['api'])
            ->prefix('api/waas/v1')
            ->group(__DIR__ . '/../../routes/api.php');
    }
}

