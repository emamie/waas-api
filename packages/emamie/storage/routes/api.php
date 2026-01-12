<?php

use Emamie\Storage\Http\Controllers\Admin\V1\FileController as AdminFileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Storage API Routes
|--------------------------------------------------------------------------
|
| Routes for file upload and management functionality
|
*/

// Admin routes
Route::prefix('admin/v1')->group(function () {
    Route::prefix('files')->controller(AdminFileController::class)->group(function () {
        Route::get('/', 'list')->name('admin.files.list');
        Route::post('/upload', 'upload')->name('admin.files.upload');
        Route::post('/bulk-upload', 'bulkUpload')->name('admin.files.bulk-upload');
        Route::get('/by-entity/{fileable_type}/{fileable_id}', 'getByEntity')->name('admin.files.by-entity');
        Route::get('/{id}', 'single')->name('admin.files.single')->whereUuid('id');
        Route::put('/{id}', 'update')->name('admin.files.update')->whereUuid('id');
        Route::post('/bulk-update', 'bulkUpdate')->name('admin.files.bulk-update');
        Route::delete('/{id}', 'delete')->name('admin.files.delete')->whereUuid('id');
        Route::post('/bulk-delete', 'bulkDelete')->name('admin.files.bulk-delete');
    });
});

// App routes (can be added similarly)
// Route::prefix('app/v1')->middleware(['auth:api'])->group(function () {
//     Route::prefix('files')->controller(AppFileController::class)->group(function () {
//         // App-specific routes
//     });
// });

// System routes (can be added similarly)
// Route::prefix('system/v1')->middleware(['auth:system'])->group(function () {
//     Route::prefix('files')->controller(SystemFileController::class)->group(function () {
//         // System-specific routes
//     });
// });
