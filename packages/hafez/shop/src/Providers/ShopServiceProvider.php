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
use Hafez\Shop\Repositories\Contracts\ModifierRepositoryInterface;
use Hafez\Shop\Repositories\ModifierRepository;
use Hafez\Shop\Repositories\Contracts\DiscountRepositoryInterface;
use Hafez\Shop\Repositories\DiscountRepository;
use Hafez\Shop\Repositories\Contracts\OrderRepositoryInterface;
use Hafez\Shop\Repositories\OrderRepository;
use Hafez\Shop\Repositories\Contracts\TransactionRepositoryInterface;
use Hafez\Shop\Repositories\TransactionRepository;
use Hafez\Shop\Repositories\Contracts\InvoiceRepositoryInterface;
use Hafez\Shop\Repositories\InvoiceRepository;
use Hafez\Shop\Repositories\Contracts\RoleRepositoryInterface;
use Hafez\Shop\Repositories\RoleRepository;
use Hafez\Shop\Repositories\Contracts\StaffRepositoryInterface;
use Hafez\Shop\Repositories\StaffRepository;
use Hafez\Shop\Repositories\Contracts\TimecardRepositoryInterface;
use Hafez\Shop\Repositories\TimecardRepository;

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

        $this->app->bind(
            ModifierRepositoryInterface::class,
            ModifierRepository::class
        );

        $this->app->bind(
            DiscountRepositoryInterface::class,
            DiscountRepository::class
        );

        $this->app->bind(
            OrderRepositoryInterface::class,
            OrderRepository::class
        );

        $this->app->bind(
            TransactionRepositoryInterface::class,
            TransactionRepository::class
        );

        $this->app->bind(
            InvoiceRepositoryInterface::class,
            InvoiceRepository::class
        );

        $this->app->bind(
            RoleRepositoryInterface::class,
            RoleRepository::class
        );

        $this->app->bind(
            StaffRepositoryInterface::class,
            StaffRepository::class
        );

        $this->app->bind(
            TimecardRepositoryInterface::class,
            TimecardRepository::class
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
