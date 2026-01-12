<?php

use Illuminate\Support\Facades\Route;
use Hafez\Waas\Http\Controllers\App\V1\InfoController;

/*
|--------------------------------------------------------------------------
| WAAS API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for the WAAS package.
| These routes are loaded by the WaasServiceProvider with 'api/waas' prefix.
|
| Final route structure:
| - App routes: /api/waas/app/v1/*
| - Admin routes: /api/waas/admin/v1/* (registered in WaasServiceProvider with api/waas prefix)
|
*/

Route::prefix('app/v1')->group(function () {
    // Info Route
    Route::get('info', [InfoController::class, 'info']);
});

