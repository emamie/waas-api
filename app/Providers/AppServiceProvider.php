<?php

namespace App\Providers;

use App\Repositories\AdminAdminRoleRepository;
use App\Repositories\AdminLoginRepository;
use App\Repositories\AdminRepository;
use App\Repositories\AdminRoleRepository;
use App\Repositories\ChannelRepository;
use App\Repositories\Contracts\AdminAdminRoleRepositoryInterface;
use App\Repositories\Contracts\AdminLoginRepositoryInterface;
use App\Repositories\Contracts\AdminRepositoryInterface;
use App\Repositories\Contracts\AdminRoleRepositoryInterface;
use App\Repositories\Contracts\ChannelRepositoryInterface;
use App\Repositories\Contracts\DepartmentRepositoryInterface;
use App\Repositories\Contracts\OtpRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\ServiceSuperAdminRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\DepartmentRepository;
use App\Repositories\OtpRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\ServiceSuperAdminRepository;
use App\Repositories\UserRepository;
use App\Services\Contracts\OtpServiceInterface;
use App\Services\Contracts\SendSmsServiceInterface;
use App\Services\NeginSendSmsService;
use App\Services\OtpService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Http;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(OtpRepositoryInterface::class,OtpRepository::class);
        $this->app->bind(UserRepositoryInterface::class,UserRepository::class);
        $this->app->bind(OtpServiceInterface::class,OtpService::class);
        $this->app->bind(AdminLoginRepositoryInterface::class, AdminLoginRepository::class);
        $this->app->bind(AdminRepositoryInterface::class, AdminRepository::class);
        $this->app->bind(ServiceRepositoryInterface::class, ServiceRepository::class);
        $this->app->bind(AdminRoleRepositoryInterface::class, AdminRoleRepository::class);
        $this->app->bind(ChannelRepositoryInterface::class, ChannelRepository::class);
        $this->app->bind(DepartmentRepositoryInterface::class, DepartmentRepository::class);
        $this->app->bind(ServiceSuperAdminRepositoryInterface::class, ServiceSuperAdminRepository::class);
        $this->app->bind(AdminAdminRoleRepositoryInterface::class, AdminAdminRoleRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Relation::enforceMorphMap([
            // 'User' => \App\Models\User::class,
            'User' => \App\Models\User::class,
        ]);

        Http::macro('toApi', function () {
            return Http::withOptions([
                'version' => 1.1,
                'timeout' => 30,
            ]);
        });
    }
}
