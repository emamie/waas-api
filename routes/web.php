<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return abort(404);
})->name('404');

if(!app()->isProduction()) {
    
    Route::get('openapi', function() {
        $openapi = \OpenApi\Generator::scan([app_path()]);
        header('Content-Type: application/x-yaml');
        echo $openapi->toYaml();
    });
}
