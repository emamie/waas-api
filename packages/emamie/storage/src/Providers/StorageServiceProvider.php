<?php

namespace Emamie\Storage\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Emamie\Base\Traits\HasPackageDomainRouting;
use Emamie\Storage\Repositories\Contracts\FileRepositoryInterface;
use Emamie\Storage\Repositories\FileRepository;
use Emamie\Storage\Services\Contracts\FileServiceInterface;
use Emamie\Storage\Services\FileService;

class StorageServiceProvider extends ServiceProvider
{
    use HasPackageDomainRouting;

    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register configuration
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/storage.php',
            'storage'
        );

        // Register Repository bindings
        $this->app->bind(
            FileRepositoryInterface::class,
            FileRepository::class
        );

        // Register Service bindings
        $this->app->bind(
            FileServiceInterface::class,
            FileService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publish configuration
        $this->publishes([
            __DIR__ . '/../../config/storage.php' => config_path('storage.php'),
        ], 'storage-config');

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../../database/migrations' => database_path('migrations/vendor/storage'),
        ], 'storage-migrations');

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
        if (!$this->shouldLoadRoutes('emamie/storage')) {
            return;
        }

        // Load API routes with package prefix
        Route::middleware(['api'])
            ->prefix('api/storage')
            ->group(__DIR__ . '/../../routes/api.php');
    }
}
