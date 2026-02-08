<?php

use Illuminate\Support\Facades\Route;
use Emamie\Trader\Http\Controllers\SiteController;
use Emamie\Trader\Http\Middleware\ExtractBearerToken;
use Emamie\Trader\Http\Middleware\AuthorizeSiteOwner;

/*
|--------------------------------------------------------------------------
| Admin Routes (Site Owner)
|--------------------------------------------------------------------------
|
| These routes are accessible only to site owners (admins).
| All routes require AuthorizeSiteOwner middleware authentication.
|
*/

Route::middleware(['api', ExtractBearerToken::class, AuthorizeSiteOwner::class])
    ->prefix('api/v1/admin')
    ->group(function () {
        
        // Site Settings Routes
        Route::prefix('site')->controller(SiteController::class)->group(function () {
            Route::get('settings', 'settings')->name('admin.site.settings');
            Route::post('settings', 'update')->name('admin.site.settings.post');
            Route::put('settings', 'update')->name('admin.site.settings.update');
            Route::patch('settings', 'update')->name('admin.site.settings.patch');
        });
    });
