<?php

namespace Hafez\Waas\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Emamie\Base\Traits\HasPackageDomainRouting;
use Hafez\Waas\Repositories\Contracts\CustomerRepositoryInterface;
use Hafez\Waas\Repositories\CustomerRepository;
use Hafez\Waas\Repositories\Contracts\CustomerAccountRepositoryInterface;
use Hafez\Waas\Repositories\CustomerAccountRepository;
use Hafez\Waas\Repositories\Contracts\CustomerTagRepositoryInterface;
use Hafez\Waas\Repositories\CustomerTagRepository;
use Hafez\Waas\Repositories\Contracts\PaymentRepositoryInterface;
use Hafez\Waas\Repositories\PaymentRepository;
use Hafez\Waas\Repositories\Contracts\PlanRepositoryInterface;
use Hafez\Waas\Repositories\PlanRepository;
use Hafez\Waas\Repositories\Contracts\ServerRepositoryInterface;
use Hafez\Waas\Repositories\ServerRepository;
use Hafez\Waas\Repositories\Contracts\SiteRepositoryInterface;
use Hafez\Waas\Repositories\SiteRepository;
use Hafez\Waas\Repositories\Contracts\SubscriptionRepositoryInterface;
use Hafez\Waas\Repositories\SubscriptionRepository;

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

        // Register Repository bindings
        $this->app->bind(
            CustomerRepositoryInterface::class,
            CustomerRepository::class
        );

        $this->app->bind(
            CustomerAccountRepositoryInterface::class,
            CustomerAccountRepository::class
        );

        $this->app->bind(
            CustomerTagRepositoryInterface::class,
            CustomerTagRepository::class
        );

        $this->app->bind(
            PaymentRepositoryInterface::class,
            PaymentRepository::class
        );

        $this->app->bind(
            PlanRepositoryInterface::class,
            PlanRepository::class
        );

        $this->app->bind(
            ServerRepositoryInterface::class,
            ServerRepository::class
        );

        $this->app->bind(
            SiteRepositoryInterface::class,
            SiteRepository::class
        );

        $this->app->bind(
            SubscriptionRepositoryInterface::class,
            SubscriptionRepository::class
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

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../../database/migrations' => database_path('migrations/vendor/waas'),
        ], 'waas-migrations');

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
        if (!$this->shouldLoadRoutes('hafez/waas')) {
            return;
        }

        // Load API routes with package prefix
        Route::middleware(['api'])
            ->prefix('api/waas')
            ->group(__DIR__ . '/../../routes/api.php');
    }
}
