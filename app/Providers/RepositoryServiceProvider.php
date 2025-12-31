<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repositories\GroupRepository;
use App\Repositories\UserRepository;
use App\Repositories\RoleInGroupRepository;

use App\Repositories\Contracts\GroupRepositoryInterface;
use App\Repositories\Contracts\ProvinceCityRepositoryInterface;
use App\Repositories\Contracts\RoleInGroupRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\ProvinceCityRepository;

class RepositoryServiceProvider extends ServiceProvider {

    /**
     * Register services.
     *
     * @return void
     */
    public function register() {

        $this->app->bind(GroupRepositoryInterface::class, GroupRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(RoleInGroupRepositoryInterface::class, RoleInGroupRepository::class);
        $this->app->bind(ProvinceCityRepositoryInterface::class, ProvinceCityRepository::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot() {
        //
    }
}
