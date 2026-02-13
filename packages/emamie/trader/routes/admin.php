<?php

use Illuminate\Support\Facades\Route;
use Emamie\Trader\Http\Controllers\SiteController;
use Emamie\Trader\Http\Controllers\Admin\V1\SiteFundController;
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

        // Site Funds Routes (nested under site: site/funds)
        Route::prefix('site/funds')->controller(SiteFundController::class)->group(function () {
            Route::get('/', 'list')->name('admin.site.funds.list');
            Route::post('/', 'store')->name('admin.site.funds.store');
            Route::put('reorder', 'reorder')->name('admin.site.funds.reorder');
            Route::get('{id}', 'single')->name('admin.site.funds.single')->whereUuid('id');
            Route::put('{id}', 'update')->name('admin.site.funds.update')->whereUuid('id');
            Route::delete('{id}', 'delete')->name('admin.site.funds.delete')->whereUuid('id');
        });
    });
