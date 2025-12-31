<?php

namespace App\Http\Controllers\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Http\Resources\ProvinceResource;
use App\Repositories\Contracts\ProvinceCityRepositoryInterface;
use App\Classes\ApiResponseClass;
use OpenApi\Attributes as OA;

class ProvinceCityController extends Controller {

    public function __construct(
        private readonly ProvinceCityRepositoryInterface $provinceCityRepository,
    ) {
        //
    }


    #[OA\Get(
        path: "/system/v1/provinces",
        summary: "Get provinces List",
        description: "Retrieve a list of available provinces",
        tags: ["System:"],
        operationId: "admin-v1-provinces-list",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', properties: [
                                new OA\Property(property: "id", type: "integer", example: 1),
                                new OA\Property(property: "title", type: "string", example: "آذربایجان شرقی"),
                        ])),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]
    public function provinces_list(): JsonResponse {
        $provinces = $this->provinceCityRepository->getAllProvinces();
        return ApiResponseClass::sendResponse(ProvinceResource::collection($provinces));
    }

    #[OA\Get(
        path: "/system/v1/provinces/{province_id}",
        summary: "Get details of a single province",
        description: "Retrieves detailed information of a specific province.",
        tags: ["System:"],
        operationId: "admin-v1-provinces-single",
        parameters: [
            new OA\Parameter(name: "province_id", in: "path", required: true, schema: new OA\Schema(type: "integer"), example: 1),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(property: "id", type: "integer", example: 1),
                            new OA\Property(property: "title", type: "string", example: "آذربایجان شرقی"),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]
    public function province_single(int $province_id): JsonResponse {
        $province = $this->provinceCityRepository->getOrFailProvinceById($province_id);
        return ApiResponseClass::sendResponse(new ProvinceResource($province));
    }


    #[OA\Get(
        path: "/system/v1/provinces/{province_id}/cities",
        summary: "Get province cities List",
        description: "Retrieve a list of available province cities",
        tags: ["System:"],
        operationId: "admin-v1-province-cities-list",
        parameters: [
            new OA\Parameter(name: "province_id", in: "path", required: true, schema: new OA\Schema(type: "integer"), example: 1),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', properties: [
                                new OA\Property(property: "id", type: "integer", example: 1),
                                new OA\Property(property: "title", type: "string", example: "مشهد"),
                                new OA\Property(property: "province_id", type: "integer", example: 12),
                        ])),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]
    public function cities_for_province(int $province_id): JsonResponse {
        $cities = $this->provinceCityRepository->getCitiesForProvince($province_id);
        return ApiResponseClass::sendResponse(CityResource::collection($cities));
    }


    #[OA\Get(
        path: "/system/v1/cities",
        summary: "Get cities List",
        description: "Retrieve a list of available cities",
        tags: ["System:"],
        operationId: "admin-v1-cities-list",
        parameters: [
            new OA\Parameter(
                name: "page",
                description: "Page number for pagination",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1),
            ),
            new OA\Parameter(
                name: "per_page",
                description: "Number of items per page",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 10),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', properties: [
                                new OA\Property(property: "id", type: "integer", example: 1),
                                new OA\Property(property: "title", type: "string", example: "مشهد"),
                                new OA\Property(property: "province_id", type: "integer", example: 12),
                        ])),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]
    public function cities_list(Request $request): JsonResponse {
        $cities = $this->provinceCityRepository->getAllCitiesPaginated($request);
        return ApiResponseClass::sendResponse([
            'cities' => CityResource::collection($cities),
            ...get_pagination_info($cities),
        ]);
    }

}
