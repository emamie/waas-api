<?php

use Illuminate\Support\Facades\Route;
use Hafez\Waas\Http\Controllers\Admin\V1\CustomerController;
use Hafez\Waas\Http\Controllers\Admin\V1\CustomerAccountController;
use Hafez\Waas\Http\Controllers\Admin\V1\CustomerTagController;
use Hafez\Waas\Http\Controllers\Admin\V1\PaymentController;
use Hafez\Waas\Http\Controllers\Admin\V1\PlanController;
use Hafez\Waas\Http\Controllers\Admin\V1\ServerController;
use Hafez\Waas\Http\Controllers\Admin\V1\SiteController;
use Hafez\Waas\Http\Controllers\Admin\V1\SubscriptionController;
use Emamie\Base\Http\Middleware\AuthorizeAdmin;

/*
|--------------------------------------------------------------------------
| WAAS Package API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your package.
|
*/

Route::get('/', function () {
    return response()->json([
        'package' => 'hafez/waas',
        'version' => config('waas.version', '1.0.0'),
        'status' => 'active'
    ]);
});

// Admin Routes
Route::prefix('admin/v1')->middleware([AuthorizeAdmin::class])->group(function () {
    // Customers Routes
    Route::prefix('customers')->controller(CustomerController::class)->group(function () {
        Route::get('/', 'list')->name('waas.admin.customers.list');
        Route::post('/', 'store')->name('waas.admin.customers.store');
        Route::get('{id}', 'single')->name('waas.admin.customers.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('waas.admin.customers.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('waas.admin.customers.delete')->whereUuid('id');
    });
    
    // Customer Accounts Routes
    Route::prefix('customer-accounts')->controller(CustomerAccountController::class)->group(function () {
        Route::get('/', 'list')->name('waas.admin.customer-accounts.list');
        Route::post('/', 'store')->name('waas.admin.customer-accounts.store');
        Route::get('{id}', 'single')->name('waas.admin.customer-accounts.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('waas.admin.customer-accounts.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('waas.admin.customer-accounts.delete')->whereUuid('id');
    });
    
    // Customer Tags Routes
    Route::prefix('customer-tags')->controller(CustomerTagController::class)->group(function () {
        Route::get('/', 'list')->name('waas.admin.customer-tags.list');
        Route::post('/', 'store')->name('waas.admin.customer-tags.store');
        Route::get('{id}', 'single')->name('waas.admin.customer-tags.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('waas.admin.customer-tags.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('waas.admin.customer-tags.delete')->whereUuid('id');
    });
    
    // Payments Routes
    Route::prefix('payments')->controller(PaymentController::class)->group(function () {
        Route::get('/', 'list')->name('waas.admin.payments.list');
        Route::post('/', 'store')->name('waas.admin.payments.store');
        Route::get('{id}', 'single')->name('waas.admin.payments.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('waas.admin.payments.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('waas.admin.payments.delete')->whereUuid('id');
    });
    
    // Plans Routes
    Route::prefix('plans')->controller(PlanController::class)->group(function () {
        Route::get('/', 'list')->name('waas.admin.plans.list');
        Route::post('/', 'store')->name('waas.admin.plans.store');
        Route::get('{id}', 'single')->name('waas.admin.plans.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('waas.admin.plans.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('waas.admin.plans.delete')->whereUuid('id');
    });
    
    // Servers Routes
    Route::prefix('servers')->controller(ServerController::class)->group(function () {
        Route::get('/', 'list')->name('waas.admin.servers.list');
        Route::post('/', 'store')->name('waas.admin.servers.store');
        Route::get('{id}', 'single')->name('waas.admin.servers.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('waas.admin.servers.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('waas.admin.servers.delete')->whereUuid('id');
    });
    
    // Sites Routes
    Route::prefix('sites')->controller(SiteController::class)->group(function () {
        Route::get('/', 'list')->name('waas.admin.sites.list');
        Route::post('/', 'store')->name('waas.admin.sites.store');
        Route::get('{id}', 'single')->name('waas.admin.sites.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('waas.admin.sites.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('waas.admin.sites.delete')->whereUuid('id');
    });
    
    // Subscriptions Routes
    Route::prefix('subscriptions')->controller(SubscriptionController::class)->group(function () {
        Route::get('/', 'list')->name('waas.admin.subscriptions.list');
        Route::post('/', 'store')->name('waas.admin.subscriptions.store');
        Route::get('{id}', 'single')->name('waas.admin.subscriptions.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('waas.admin.subscriptions.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('waas.admin.subscriptions.delete')->whereUuid('id');
    });
});
