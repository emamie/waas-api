<?php

use Illuminate\Support\Facades\Route;
use Hafez\Shop\Http\Controllers\Admin\V1\BrandController;
use Hafez\Shop\Http\Controllers\Admin\V1\CategoryController;
use Hafez\Shop\Http\Controllers\Admin\V1\CustomerController;
use Hafez\Shop\Http\Controllers\Admin\V1\ProductController;
use Hafez\Shop\Http\Controllers\Admin\V1\ProductTagController;
use Hafez\Shop\Http\Controllers\Admin\V1\TimecardController;
use Hafez\Shop\Http\Controllers\Admin\V1\UnitController;
use Hafez\Shop\Http\Controllers\Admin\V1\CustomerAccountController;
use Hafez\Shop\Http\Controllers\Admin\V1\CustomerTagController;
use Hafez\Shop\Http\Controllers\Admin\V1\ModifierController;
use Hafez\Shop\Http\Controllers\Admin\V1\DiscountController;
use Hafez\Shop\Http\Controllers\Admin\V1\OrderController;
use Hafez\Shop\Http\Controllers\Admin\V1\TransactionController;
use Hafez\Shop\Http\Controllers\Admin\V1\InvoiceController;
use Hafez\Shop\Http\Controllers\Admin\V1\RoleController;
use Hafez\Shop\Http\Controllers\Admin\V1\StaffController;
use Emamie\Base\Http\Middleware\AuthorizeAdmin;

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

// Admin Routes
Route::prefix('admin/v1')->middleware([AuthorizeAdmin::class])->group(function () {
    // Customers Routes
    Route::prefix('customers')->controller(CustomerController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.customers.list');
        Route::post('/', 'store')->name('shop.admin.customers.store');
        Route::get('{id}', 'single')->name('shop.admin.customers.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.customers.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.customers.delete')->whereUuid('id');
        
        // Nested Customer Accounts Routes
        Route::prefix('{customer_id}/accounts')->controller(CustomerAccountController::class)->group(function () {
            Route::get('/', 'listByCustomer')->name('shop.admin.customers.accounts.list')->whereUuid('customer_id');
            Route::post('/', 'storeForCustomer')->name('shop.admin.customers.accounts.store')->whereUuid('customer_id');
        });
    });
    
    // Customer Accounts Routes
    Route::prefix('customer-accounts')->controller(CustomerAccountController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.customer-accounts.list');
        Route::post('/', 'store')->name('shop.admin.customer-accounts.store');
        Route::get('{id}', 'single')->name('shop.admin.customer-accounts.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.customer-accounts.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.customer-accounts.delete')->whereUuid('id');
    });
    
    // Account Types Route
    Route::get('account-types', [CustomerAccountController::class, 'accountTypes'])->name('shop.admin.account-types.list');
    
    // Customer Tags Routes
    Route::prefix('customer-tags')->controller(CustomerTagController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.customer-tags.list');
        Route::post('/', 'store')->name('shop.admin.customer-tags.store');
        Route::get('{id}', 'single')->name('shop.admin.customer-tags.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.customer-tags.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.customer-tags.delete')->whereUuid('id');
    });

    // Categories Routes
    Route::prefix('categories')->controller(CategoryController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.categories.list');
        Route::post('/', 'store')->name('shop.admin.categories.store');
        Route::get('{id}', 'single')->name('shop.admin.categories.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.categories.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.categories.delete')->whereUuid('id');
    });

    // Brands Routes
    Route::prefix('brands')->controller(BrandController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.brands.list');
        Route::post('/', 'store')->name('shop.admin.brands.store');
        Route::get('{id}', 'single')->name('shop.admin.brands.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.brands.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.brands.delete')->whereUuid('id');
    });

    // Product Tags Routes
    Route::prefix('product-tags')->controller(ProductTagController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.product-tags.list');
        Route::post('/', 'store')->name('shop.admin.product-tags.store');
        Route::get('{id}', 'single')->name('shop.admin.product-tags.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.product-tags.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.product-tags.delete')->whereUuid('id');
    });

    // Units Routes
    Route::prefix('units')->controller(UnitController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.units.list');
        Route::post('/', 'store')->name('shop.admin.units.store');
        Route::get('{id}', 'single')->name('shop.admin.units.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.units.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.units.delete')->whereUuid('id');
    });

    // Products Routes
    Route::prefix('products')->controller(ProductController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.products.list');
        Route::post('/', 'store')->name('shop.admin.products.store');
        Route::get('{id}', 'single')->name('shop.admin.products.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.products.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.products.delete')->whereUuid('id');
    });

    // Modifiers Routes
    Route::prefix('modifiers')->controller(ModifierController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.modifiers.list');
        Route::post('/', 'store')->name('shop.admin.modifiers.store');
        Route::get('{id}', 'single')->name('shop.admin.modifiers.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.modifiers.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.modifiers.delete')->whereUuid('id');
    });

    // Discounts Routes
    Route::prefix('discounts')->controller(DiscountController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.discounts.list');
        Route::post('/', 'store')->name('shop.admin.discounts.store');
        Route::get('{id}', 'single')->name('shop.admin.discounts.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.discounts.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.discounts.delete')->whereUuid('id');
    });

    // Orders Routes
    Route::prefix('orders')->controller(OrderController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.orders.list');
        Route::post('/', 'store')->name('shop.admin.orders.store');
        Route::get('{id}', 'single')->name('shop.admin.orders.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.orders.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.orders.delete')->whereUuid('id');
    });

    // Transactions Routes
    Route::prefix('transactions')->controller(TransactionController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.transactions.list');
        Route::post('/', 'store')->name('shop.admin.transactions.store');
        Route::get('{id}', 'single')->name('shop.admin.transactions.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.transactions.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.transactions.delete')->whereUuid('id');
    });

    // Invoices Routes
    Route::prefix('invoices')->controller(InvoiceController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.invoices.list');
        Route::post('/', 'store')->name('shop.admin.invoices.store');
        Route::get('{id}', 'single')->name('shop.admin.invoices.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.invoices.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.invoices.delete')->whereUuid('id');
    });

    // Roles Routes
    Route::prefix('roles')->controller(RoleController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.roles.list');
        Route::post('/', 'store')->name('shop.admin.roles.store');
        Route::get('{id}', 'single')->name('shop.admin.roles.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.roles.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.roles.delete')->whereUuid('id');
    });

    // Staff Routes
    Route::prefix('staff')->controller(StaffController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.staff.list');
        Route::post('/', 'store')->name('shop.admin.staff.store');
        Route::get('{id}', 'single')->name('shop.admin.staff.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.staff.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.staff.delete')->whereUuid('id');
    });

    // Timecards Routes
    Route::prefix('timecards')->controller(TimecardController::class)->group(function () {
        Route::get('/', 'list')->name('shop.admin.timecards.list');
        Route::post('/', 'store')->name('shop.admin.timecards.store');
        Route::get('{id}', 'single')->name('shop.admin.timecards.single')->whereUuid('id');
        Route::put('{id}', 'update')->name('shop.admin.timecards.update')->whereUuid('id');
        Route::delete('{id}', 'delete')->name('shop.admin.timecards.delete')->whereUuid('id');
    });

});
