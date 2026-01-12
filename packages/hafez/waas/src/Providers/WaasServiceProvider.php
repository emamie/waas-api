<?php

namespace Hafez\Waas\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Emamie\Base\Traits\HasPackageDomainRouting;
use Hafez\Waas\Console\Commands\TestCustomersCommand;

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

        // Register repositories
        $this->app->bind(
            \Hafez\Waas\Repositories\Contracts\CustomerRepositoryInterface::class,
            \Hafez\Waas\Repositories\CustomerRepository::class
        );
        $this->app->bind(
            \Hafez\Waas\Repositories\Contracts\CustomerTagRepositoryInterface::class,
            \Hafez\Waas\Repositories\CustomerTagRepository::class
        );
        $this->app->bind(
            \Hafez\Waas\Repositories\Contracts\CustomerAccountRepositoryInterface::class,
            \Hafez\Waas\Repositories\CustomerAccountRepository::class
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

        // Register console commands
        $this->commands([
            TestCustomersCommand::class,
        ]);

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

        // Load app routes with api/waas prefix
        Route::middleware(['api'])
            ->prefix('api/waas')
            ->group(__DIR__ . '/../../routes/api.php');

        // Load admin routes with api/waas prefix
        // These routes will be protected by AuthorizeAdmin middleware
        Route::middleware(['api', \Emamie\Base\Http\Middleware\AuthorizeAdmin::class])
            ->prefix('api/waas/admin/v1')
            ->group(function () {
                // Customer routes
                Route::prefix('customers')->controller(\Hafez\Waas\Http\Controllers\Admin\V1\CustomerController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.customers.list');
                    Route::post('/', 'store')->name('admin.customers.store');
                    Route::get('{customer_id}', 'single')->name('admin.customers.single')->whereUuid('customer_id');
                    Route::put('{customer_id}', 'update')->name('admin.customers.update')->whereUuid('customer_id');
                    Route::delete('{customer_id}', 'delete')->name('admin.customers.delete')->whereUuid('customer_id');
                });

                // Customer Tag routes
                Route::prefix('customer-tags')->controller(\Hafez\Waas\Http\Controllers\Admin\V1\CustomerTagController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.customer-tags.list');
                    Route::post('/', 'store')->name('admin.customer-tags.store');
                    Route::get('{tag_id}', 'single')->name('admin.customer-tags.single')->whereUuid('tag_id');
                    Route::put('{tag_id}', 'update')->name('admin.customer-tags.update')->whereUuid('tag_id');
                    Route::delete('{tag_id}', 'delete')->name('admin.customer-tags.delete')->whereUuid('tag_id');
                });

                // Customer Account routes
                Route::prefix('customer-accounts')->controller(\Hafez\Waas\Http\Controllers\Admin\V1\CustomerAccountController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.customer-accounts.list');
                    Route::post('/', 'store')->name('admin.customer-accounts.store');
                    Route::get('{account_id}', 'single')->name('admin.customer-accounts.single')->whereUuid('account_id');
                    Route::put('{account_id}', 'update')->name('admin.customer-accounts.update')->whereUuid('account_id');
                    Route::delete('{account_id}', 'delete')->name('admin.customer-accounts.delete')->whereUuid('account_id');
                });
            });
    }
}

