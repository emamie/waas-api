<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Shop Package API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your package.
|
*/

Route::get('/', function () {
    return response()->json([
        'package' => 'hafez/shop',
        'version' => config('shop.version', '1.0.0'),
        'status' => 'active'
    ]);
});
