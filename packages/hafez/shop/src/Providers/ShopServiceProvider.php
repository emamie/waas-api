<?php

namespace Hafez\Shop\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Emamie\Base\Traits\HasPackageDomainRouting;
use Hafez\Shop\Repositories\Contracts\BrandRepositoryInterface;
use Hafez\Shop\Repositories\BrandRepository;
use Hafez\Shop\Repositories\Contracts\CategoryRepositoryInterface;
use Hafez\Shop\Repositories\CategoryRepository;
use Hafez\Shop\Repositories\Contracts\CustomerRepositoryInterface;
use Hafez\Shop\Repositories\CustomerRepository;
use Hafez\Shop\Repositories\Contracts\CustomerAccountRepositoryInterface;
use Hafez\Shop\Repositories\CustomerAccountRepository;
use Hafez\Shop\Repositories\Contracts\CustomerTagRepositoryInterface;
use Hafez\Shop\Repositories\CustomerTagRepository;
use Hafez\Shop\Repositories\Contracts\ProductRepositoryInterface;
use Hafez\Shop\Repositories\ProductRepository;
use Hafez\Shop\Repositories\Contracts\ProductTagRepositoryInterface;
use Hafez\Shop\Repositories\ProductTagRepository;
use Hafez\Shop\Repositories\Contracts\ProductVariantRepositoryInterface;
use Hafez\Shop\Repositories\ProductVariantRepository;
use Hafez\Shop\Repositories\Contracts\UnitRepositoryInterface;
use Hafez\Shop\Repositories\UnitRepository;

class ShopServiceProvider extends ServiceProvider
{
    use HasPackageDomainRouting;

    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register configuration
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/shop.php',
            'shop'
        );

        // Register Repository bindings
        $this->app->bind(
            BrandRepositoryInterface::class,
            BrandRepository::class
        );

        $this->app->bind(
            CategoryRepositoryInterface::class,
            CategoryRepository::class
        );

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
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

        $this->app->bind(
            ProductTagRepositoryInterface::class,
            ProductTagRepository::class
        );

        $this->app->bind(
            ProductVariantRepositoryInterface::class,
            ProductVariantRepository::class
        );

        $this->app->bind(
            UnitRepositoryInterface::class,
            UnitRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publish configuration
        $this->publishes([
            __DIR__ . '/../../config/shop.php' => config_path('shop.php'),
        ], 'shop-config');

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../../database/migrations' => database_path('migrations/vendor/shop'),
        ], 'shop-migrations');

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
        if (!$this->shouldLoadRoutes('hafez/shop')) {
            return;
        }

        // Load API routes with package prefix
        Route::middleware(['api'])
            ->prefix('api/shop')
            ->group(__DIR__ . '/../../routes/api.php');
    }
}
