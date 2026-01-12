<?php

namespace Emamie\Storage\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Emamie\Storage\Repositories\Contracts\FileRepositoryInterface;
use Emamie\Storage\Repositories\FileRepository;
use Emamie\Storage\Services\Contracts\FileServiceInterface;
use Emamie\Storage\Services\FileService;

class StorageServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register repository binding
        $this->app->bind(
            FileRepositoryInterface::class,
            FileRepository::class
        );

        // Register service binding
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
        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');

        // Load routes (storage package routes always load)
        $this->loadRoutes();

        // Publish config
        $this->publishes([
            __DIR__ . '/../../config/storage.php' => config_path('storage.php'),
        ], 'storage-config');
    }

    /**
     * Load package routes
     * Storage package routes always load regardless of active package configuration
     */
    protected function loadRoutes(): void
    {
        Route::middleware(['api'])
            ->prefix('api/storage')
            ->group(__DIR__ . '/../../routes/api.php');
    }
}
