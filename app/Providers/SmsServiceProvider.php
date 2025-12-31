<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Contracts\SendSmsServiceInterface;

class SmsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SendSmsServiceInterface::class, function ($app) {
            $driver = config('sms.driver');
            $class = config('sms.drivers.' . $driver);

            return new $class;
        });
    }

    // boot method
    public function boot(): void
    {
        
    }
}
