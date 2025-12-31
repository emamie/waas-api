<?php

namespace Emamie\Trader\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Emamie\Trader\Repositories\Contracts\TraderRepositoryInterface;
use Emamie\Trader\Repositories\TraderRepository;
use Emamie\Trader\Services\Contracts\TraderServiceInterface;
use Emamie\Trader\Services\TraderService;

class TraderServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register configuration
        $this->mergeConfigFrom(
            __DIR__ . '/../../../config/trader.php',
            'trader'
        );

        // Register Repository bindings
        $this->app->bind(
            TraderRepositoryInterface::class,
            TraderRepository::class
        );

        // Register Service bindings
        $this->app->bind(
            TraderServiceInterface::class,
            TraderService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publish configuration
        $this->publishes([
            __DIR__ . '/../../../config/trader.php' => config_path('trader.php'),
        ], 'trader-config');

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../../../database/migrations' => database_path('migrations/vendor/trader'),
        ], 'trader-migrations');

        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../../../database/migrations');

        // Load routes
        $this->loadRoutes();
    }

    /**
     * Load package routes
     */
    protected function loadRoutes(): void
    {
        Route::middleware('api')
            ->prefix('api/trader/v1')
            ->group(__DIR__ . '/../../../routes/api.php');

        Route::middleware('web')
            ->group(__DIR__ . '/../../../routes/web.php');
    }
}

