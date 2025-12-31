<?php


use Illuminate\Support\Facades\Route;



//users routes
Route::middleware(['AuthSystem'])->prefix('users')->name('users.')->group(function () {
    Route::post('/', [\App\Http\Controllers\System\V1\UserController::class, 'create_user_by_mobile'] );
});


