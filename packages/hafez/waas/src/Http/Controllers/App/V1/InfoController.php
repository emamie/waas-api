<?php

namespace Hafez\Waas\Http\Controllers\App\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class InfoController extends Controller
{
    #[OA\Get(
        path: "/api/waas/app/v1/info",
        summary: "Get WAAS API information",
        description: "Retrieves information about the WAAS API package including version and domain.",
        tags: ["WAAS App: Info"],
        operationId: "waas-app-v1-info",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'message', type: 'string', example: 'WAAS API is running'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'package', type: 'string', example: 'hafez/waas'),
                                new OA\Property(property: 'version', type: 'string', example: '1.0.0'),
                                new OA\Property(property: 'domain', type: 'string', example: 'api.waas.local'),
                                new OA\Property(property: 'timestamp', type: 'string', format: 'date-time', example: '2024-01-01T00:00:00+00:00'),
                            ]
                        ),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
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

