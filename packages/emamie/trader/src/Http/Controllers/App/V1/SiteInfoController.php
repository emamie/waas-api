<?php

namespace Emamie\Trader\Http\Controllers\App\V1;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Http\Resources\SiteResource;
use Emamie\Trader\Models\Site;
use Emamie\Trader\Services\RlsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SiteInfoController extends Controller
{
    #[OA\Get(
        path: "/api/trader/app/v1/info",
        summary: "Get site information",
        description: "Retrieves site information based on the domain extracted from the request host. The domain is automatically detected by the SetRlsContext middleware.",
        tags: ["App: Site Info"],
        security: [['AppToken' => []]],
        operationId: "app-v1-site-info",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                ref: "#/components/responses/site-info-response"
            ),
            new OA\Response(response: 404, description: "Site not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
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

            // Load site funds (exclude inactive, order by display_order)
            $site->load(['siteFunds' => function ($q) {
                $q->whereIn('status', [1, 3])->orderBy('display_order');
            }]);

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

