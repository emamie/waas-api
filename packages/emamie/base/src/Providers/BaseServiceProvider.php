<?php

namespace Emamie\Base\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Emamie\Base\Console\Commands\ListPackages;
use Emamie\Base\Console\Commands\ServePackage;
use Emamie\Base\Console\Commands\PublishPackage;
use Emamie\Base\Services\PackageDomainService;

class BaseServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register PackageDomainService as singleton
        $this->app->singleton(PackageDomainService::class, function ($app) {
            return new PackageDomainService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');

        // Load routes (base package routes always load)
        $this->loadRoutes();

        // Register console commands
        $this->commands([
            ListPackages::class,
            ServePackage::class,
            PublishPackage::class,
        ]);
    }

    /**
     * Load package routes
     * Base package routes always load regardless of active package configuration
     */
    protected function loadRoutes(): void
    {
        Route::middleware(['api'])
            ->prefix('api/base')
            ->group(__DIR__ . '/../../routes/api.php');
    }
}
