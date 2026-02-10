<?php

namespace Emamie\Trader\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Emamie\Base\Traits\HasPackageDomainRouting;
use Emamie\Trader\Repositories\Contracts\TraderRepositoryInterface;
use Emamie\Trader\Repositories\TraderRepository;
use Emamie\Trader\Services\Contracts\TraderServiceInterface;
use Emamie\Trader\Services\TraderService;
use Emamie\Trader\Services\Contracts\OtoTraderApiServiceInterface;
use Emamie\Trader\Services\OtoTraderApiService;
use Emamie\Trader\Services\Contracts\MessageWaySmsServiceInterface;
use Emamie\Trader\Services\MessageWaySmsService;
use Emamie\Trader\Http\Middleware\SetRlsContext;
use Emamie\Trader\Repositories\Contracts\SiteRepositoryInterface;
use Emamie\Trader\Repositories\SiteRepository;
use Emamie\Trader\Repositories\Contracts\SiteFundRepositoryInterface;
use Emamie\Trader\Repositories\SiteFundRepository;
use Emamie\Trader\Services\Contracts\SiteFundServiceInterface;
use Emamie\Trader\Services\SiteFundService;

class TraderServiceProvider extends ServiceProvider
{
    use HasPackageDomainRouting;

    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register configuration
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/trader.php',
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

        // Register OtoTrader API Service
        $this->app->bind(
            OtoTraderApiServiceInterface::class,
            OtoTraderApiService::class
        );

        // Register MessageWay SMS Service
        $this->app->bind(
            MessageWaySmsServiceInterface::class,
            MessageWaySmsService::class
        );

        // Register Site Repository
        $this->app->bind(
            SiteRepositoryInterface::class,
            SiteRepository::class
        );

        // Register Site Fund Repository
        $this->app->bind(
            SiteFundRepositoryInterface::class,
            SiteFundRepository::class
        );

        // Register Site Fund Service
        $this->app->bind(
            SiteFundServiceInterface::class,
            SiteFundService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publish configuration
        $this->publishes([
            __DIR__ . '/../../config/trader.php' => config_path('trader.php'),
        ], 'trader-config');

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../../database/migrations' => database_path('migrations/vendor/trader'),
        ], 'trader-migrations');

        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');

        // Load routes
        $this->loadRoutes();
    }

    /**
     * Load package routes
     */
    protected function loadRoutes(): void
    {
        // Check if this package should load routes based on active package configuration
        if (!$this->shouldLoadRoutes('emamie/trader')) {
            return;
        }

        // Apply RLS middleware to all trader routes
        Route::middleware(['api', SetRlsContext::class])
            ->prefix('api/trader')
            ->group(__DIR__ . '/../../routes/api.php');

        // Site info route with custom path
        Route::middleware(['api', SetRlsContext::class])
            ->get('api/v1/info', [\Emamie\Trader\Http\Controllers\App\V1\SiteInfoController::class, 'info']);

        Route::middleware(['web', SetRlsContext::class])
            ->group(__DIR__ . '/../../routes/web.php');

        // Load proxy routes with RLS middleware
        Route::middleware(['api', SetRlsContext::class])
            ->group(__DIR__ . '/../../routes/proxy.php');

        // Load system routes (for sysadmin only)
        Route::middleware(['api', SetRlsContext::class])
            ->group(__DIR__ . '/../../routes/system.php');

        // Load admin routes (for site owners)
        Route::middleware(['api', SetRlsContext::class])
            ->group(__DIR__ . '/../../routes/admin.php');
    }
}

