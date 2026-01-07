<?php

namespace Hafez\Waas\Http\Controllers\App\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    /**
     * Get WAAS API information
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function info(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'WAAS API is running',
            'data' => [
                'package' => 'hafez/waas',
                'version' => config('waas.version', '1.0.0'),
                'domain' => $request->getHost(),
                'timestamp' => now()->toIso8601String(),
            ],
        ]);
    }
}

