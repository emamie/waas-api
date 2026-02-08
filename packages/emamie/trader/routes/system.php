<?php

use Illuminate\Support\Facades\Route;
use Emamie\Trader\Http\Controllers\System\V1\SiteController;
use Emamie\Trader\Http\Middleware\ExtractBearerToken;
use Emamie\Trader\Http\Middleware\SysAdmin;

/*
|--------------------------------------------------------------------------
| System Admin Routes
|--------------------------------------------------------------------------
|
| These routes are accessible only to system administrators.
| All routes require SysAdmin middleware authentication.
|
*/

Route::middleware(['api', ExtractBearerToken::class, SysAdmin::class])
    ->prefix('system/v1')
    ->group(function () {
        
        // Sites CRUD Routes
        Route::prefix('sites')->controller(SiteController::class)->group(function () {
            Route::get('/', 'list')->name('system.sites.list');
            Route::post('/', 'store')->name('system.sites.store');
            Route::get('{id}', 'single')->name('system.sites.single')->whereUuid('id');
            Route::put('{id}', 'update')->name('system.sites.update')->whereUuid('id');
            Route::delete('{id}', 'delete')->name('system.sites.delete')->whereUuid('id');
        });
    });
