<?php

use Emamie\Base\Http\Controllers\Admin\V1\AdminAuthServerController;
use Emamie\Base\Http\Controllers\App\V1\AppAuthServerController;
use Emamie\Base\Http\Middleware\AuthorizeAdmin;
use Emamie\Base\Http\Middleware\AuthorizeApp;
use Illuminate\Support\Facades\Route;

// Admin Auth Routes
Route::prefix('admin')->group(function() {
    Route::prefix('v1')->group(function() {
        Route::get('keys', [AdminAuthServerController::class, 'keys']);
        Route::post('waas-refresh', [AdminAuthServerController::class, 'refreshTokens']);
        Route::post('waas-logout', [AdminAuthServerController::class, 'logout']);
        Route::post('waas-otp-login', [AdminAuthServerController::class, 'otpLogin']);
        Route::post('waas-otp-verify', [AdminAuthServerController::class, 'otpVerify']);

        Route::middleware([AuthorizeAdmin::class])->group(function () {
            Route::post('waas-logout-all', [AdminAuthServerController::class, 'logoutAll']);
        });
    });
});

// App Auth Routes
Route::prefix('app')->group(function() {
    Route::prefix('v1')->group(function() {
        Route::get('keys', [AppAuthServerController::class, 'keys']);
        Route::post('login', [AppAuthServerController::class, 'login']);
        Route::post('verify', [AppAuthServerController::class, 'verify']);
        Route::post('refresh', [AppAuthServerController::class, 'refreshTokens']);
        Route::post('logout', [AppAuthServerController::class, 'logout']);

        Route::middleware([AuthorizeApp::class])->group(function() {
            Route::post('logout-all', [AppAuthServerController::class, 'logoutAll']);
        });
    });
});
