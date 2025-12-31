<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Trader Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for the Trader package.
| These routes are loaded by the TraderServiceProvider.
|
*/

Route::get('/trader', function () {
    return view('trader::welcome');
})->name('trader.welcome');

