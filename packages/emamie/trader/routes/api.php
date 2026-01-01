<?php

use Illuminate\Support\Facades\Route;
use Emamie\Trader\Http\Controllers\App\V1\TradeController;
use Emamie\Trader\Http\Controllers\App\V1\SiteInfoController;

/*
|--------------------------------------------------------------------------
| Trader API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for the Trader package.
| These routes are loaded by the TraderServiceProvider.
|
*/

Route::prefix('app/v1')->group(function () {
    Route::apiResource('trades', TradeController::class);
    
    // Site Info Route
    Route::get('info', [SiteInfoController::class, 'info']);
});

