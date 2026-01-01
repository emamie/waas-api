<?php

namespace Emamie\Trader\Http\Controllers\App\V1;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Http\Resources\SiteResource;
use Emamie\Trader\Models\Site;
use Emamie\Trader\Services\RlsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SiteInfoController extends Controller
{
    /**
     * Get site information by domain (extracted from request host by middleware)
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function info(Request $request): JsonResponse
    {
        try {
            // Get site from request attributes (set by SetRlsContext middleware)
            $site = $request->attributes->get('trader_site');
            
            if (!$site) {
                // Get domain from request attributes (set by middleware)
                $domain = $request->attributes->get('trader_domain', $request->getHost());
                return response()->json([
                    'status' => 'error',
                    'message' => 'Site not found for domain: ' . $domain,
                ], 404);
            }

            return ApiResponseClass::sendResponse(
                new SiteResource($site),
                'Site information retrieved successfully'
            );
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}

