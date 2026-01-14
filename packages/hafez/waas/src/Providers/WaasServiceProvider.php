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
        $this->app->bind(
            \Hafez\Waas\Repositories\Contracts\ServerRepositoryInterface::class,
            \Hafez\Waas\Repositories\ServerRepository::class
        );
        $this->app->bind(
            \Hafez\Waas\Repositories\Contracts\PlanRepositoryInterface::class,
            \Hafez\Waas\Repositories\PlanRepository::class
        );
        $this->app->bind(
            \Hafez\Waas\Repositories\Contracts\SiteRepositoryInterface::class,
            \Hafez\Waas\Repositories\SiteRepository::class
        );
        $this->app->bind(
            \Hafez\Waas\Repositories\Contracts\SubscriptionRepositoryInterface::class,
            \Hafez\Waas\Repositories\SubscriptionRepository::class
        );
        $this->app->bind(
            \Hafez\Waas\Repositories\Contracts\PaymentRepositoryInterface::class,
            \Hafez\Waas\Repositories\PaymentRepository::class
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
                    
                    // Nested Customer Accounts routes (RESTful approach)
                    // GET /api/waas/admin/v1/customers/{customer_id}/accounts
                    // POST /api/waas/admin/v1/customers/{customer_id}/accounts
                    // GET /api/waas/admin/v1/customers/{customer_id}/accounts/{account_id}
                    // PUT /api/waas/admin/v1/customers/{customer_id}/accounts/{account_id}
                    // DELETE /api/waas/admin/v1/customers/{customer_id}/accounts/{account_id}
                    $customerAccountController = \Hafez\Waas\Http\Controllers\Admin\V1\CustomerAccountController::class;
                    Route::prefix('{customer_id}/accounts')->controller($customerAccountController)->group(function () {
                        Route::get('/', 'listByCustomer')->name('admin.customers.accounts.list')->whereUuid('customer_id');
                        Route::post('/', 'storeForCustomer')->name('admin.customers.accounts.store')->whereUuid('customer_id');
                        Route::get('{account_id}', 'single')->name('admin.customers.accounts.single')->whereUuid(['customer_id', 'account_id']);
                        Route::put('{account_id}', 'update')->name('admin.customers.accounts.update')->whereUuid(['customer_id', 'account_id']);
                        Route::delete('{account_id}', 'delete')->name('admin.customers.accounts.delete')->whereUuid(['customer_id', 'account_id']);
                    });
                });

                // Customer Tag routes (with alias 'tags' for convenience)
                $tagController = \Hafez\Waas\Http\Controllers\Admin\V1\CustomerTagController::class;
                
                Route::prefix('customer-tags')->controller($tagController)->group(function () {
                    Route::get('/', 'list')->name('admin.customer-tags.list');
                    Route::post('/', 'store')->name('admin.customer-tags.store');
                    Route::get('{tag_id}', 'single')->name('admin.customer-tags.single')->whereUuid('tag_id');
                    Route::put('{tag_id}', 'update')->name('admin.customer-tags.update')->whereUuid('tag_id');
                    Route::delete('{tag_id}', 'delete')->name('admin.customer-tags.delete')->whereUuid('tag_id');
                });

                // Tags alias route (shorter path)
                Route::prefix('tags')->controller($tagController)->group(function () {
                    Route::get('/', 'list')->name('admin.tags.list');
                    Route::post('/', 'store')->name('admin.tags.store');
                    Route::get('{tag_id}', 'single')->name('admin.tags.single')->whereUuid('tag_id');
                    Route::put('{tag_id}', 'update')->name('admin.tags.update')->whereUuid('tag_id');
                    Route::delete('{tag_id}', 'delete')->name('admin.tags.delete')->whereUuid('tag_id');
                });

                // Customer Account routes
                $customerAccountController = \Hafez\Waas\Http\Controllers\Admin\V1\CustomerAccountController::class;
                Route::prefix('customer-accounts')->controller($customerAccountController)->group(function () {
                    Route::get('/', 'list')->name('admin.customer-accounts.list');
                    Route::post('/', 'store')->name('admin.customer-accounts.store');
                    Route::get('{account_id}', 'single')->name('admin.customer-accounts.single')->whereUuid('account_id');
                    Route::put('{account_id}', 'update')->name('admin.customer-accounts.update')->whereUuid('account_id');
                    Route::delete('{account_id}', 'delete')->name('admin.customer-accounts.delete')->whereUuid('account_id');
                });

                // Account Types route (for dropdowns/selects)
                Route::get('account-types', [$customerAccountController, 'accountTypes'])->name('admin.account-types.list');

                // Server routes
                Route::prefix('servers')->controller(\Hafez\Waas\Http\Controllers\Admin\V1\ServerController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.servers.list');
                    Route::post('/', 'store')->name('admin.servers.store');
                    Route::get('{server_id}', 'single')->name('admin.servers.single')->whereUuid('server_id');
                    Route::put('{server_id}', 'update')->name('admin.servers.update')->whereUuid('server_id');
                    Route::delete('{server_id}', 'delete')->name('admin.servers.delete')->whereUuid('server_id');
                });

                // Plan routes
                Route::prefix('plans')->controller(\Hafez\Waas\Http\Controllers\Admin\V1\PlanController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.plans.list');
                    Route::post('/', 'store')->name('admin.plans.store');
                    Route::get('{plan_id}', 'single')->name('admin.plans.single')->whereUuid('plan_id');
                    Route::put('{plan_id}', 'update')->name('admin.plans.update')->whereUuid('plan_id');
                    Route::delete('{plan_id}', 'delete')->name('admin.plans.delete')->whereUuid('plan_id');
                });

                // Site routes
                Route::prefix('sites')->controller(\Hafez\Waas\Http\Controllers\Admin\V1\SiteController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.sites.list');
                    Route::post('/', 'store')->name('admin.sites.store');
                    Route::get('{site_id}', 'single')->name('admin.sites.single')->whereUuid('site_id');
                    Route::put('{site_id}', 'update')->name('admin.sites.update')->whereUuid('site_id');
                    Route::delete('{site_id}', 'delete')->name('admin.sites.delete')->whereUuid('site_id');
                });

                // Subscription routes
                Route::prefix('subscriptions')->controller(\Hafez\Waas\Http\Controllers\Admin\V1\SubscriptionController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.subscriptions.list');
                    Route::post('/', 'store')->name('admin.subscriptions.store');
                    Route::get('{subscription_id}', 'single')->name('admin.subscriptions.single')->whereUuid('subscription_id');
                    Route::put('{subscription_id}', 'update')->name('admin.subscriptions.update')->whereUuid('subscription_id');
                    Route::delete('{subscription_id}', 'delete')->name('admin.subscriptions.delete')->whereUuid('subscription_id');
                });

                // Payment routes
                $paymentController = \Hafez\Waas\Http\Controllers\Admin\V1\PaymentController::class;
                Route::prefix('payments')->controller($paymentController)->group(function () {
                    Route::get('/', 'list')->name('admin.payments.list');
                    Route::post('/', 'store')->name('admin.payments.store');
                    Route::get('{payment_id}', 'single')->name('admin.payments.single')->whereUuid('payment_id');
                    Route::put('{payment_id}', 'update')->name('admin.payments.update')->whereUuid('payment_id');
                    Route::delete('{payment_id}', 'delete')->name('admin.payments.delete')->whereUuid('payment_id');
                });

                // Payment Methods route (for dropdowns/selects)
                Route::get('payment-methods', [$paymentController, 'paymentMethods'])->name('admin.payment-methods.list');
            });
    }
}

