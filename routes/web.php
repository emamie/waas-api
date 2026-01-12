<?php

use Emamie\Base\Services\PackageDomainService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return abort(404);
})->name('404');

if(!app()->isProduction()) {
    
    // General OpenAPI documentation (includes base + storage + active package)
    Route::get('openapi', function() {
        $paths = [
            base_path('packages/emamie/base/src'),
            base_path('packages/emamie/storage/src'), // Storage package always included
        ];
        
        // Only scan active package path
        $activePackage = app(PackageDomainService::class)->getActivePackage();
        if ($activePackage) {
            $packagePath = base_path('packages/' . $activePackage);
            if (is_dir($packagePath)) {
                $paths[] = $packagePath;
            }
        }
        
        if (empty($paths)) {
            abort(404, 'No active package configured');
        }
        
        $openapi = \OpenApi\Generator::scan($paths);
        header('Content-Type: application/x-yaml');
        echo $openapi->toYaml();
    });
}
