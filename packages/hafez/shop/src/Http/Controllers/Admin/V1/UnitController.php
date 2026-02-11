<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\UnitRepositoryInterface;
use Hafez\Shop\Http\Resources\UnitResource;
use Hafez\Shop\Http\Requests\StoreUnitRequest;
use Hafez\Shop\Http\Requests\UpdateUnitRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopUnit",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "symbol", type: "string"),
        new OA\Property(property: "precision", type: "integer", nullable: true),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class UnitController extends Controller
{
    public function __construct(
        private readonly UnitRepositoryInterface $unitRepository
    ) {}

    #[OA\Get(
        path: "/api/shop/admin/v1/units",
        summary: "Get a paginated list of units",
        tags: ["Shop Admin: Units"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-units-list",
        parameters: [
            new OA\Parameter(name: "page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "per_page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "search", in: "query", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "sort_by", in: "query", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "sort_order", in: "query", required: false, schema: new OA\Schema(type: "string", enum: ["asc", "desc"])),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function list(Request $request): JsonResponse
    {
        try {
            $units = $this->unitRepository->getAllUnits($request);
            return ApiResponseClass::sendResponse([
                'units' => UnitResource::collection($units->items()),
                'pagination' => [
                    'current_page' => $units->currentPage(),
                    'per_page' => $units->perPage(),
                    'total' => $units->total(),
                    'last_page' => $units->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/units/{id}",
        summary: "Get details of a single unit",
        tags: ["Shop Admin: Units"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-units-single",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Unit not found"),
        ]
    )]
    public function single(string $id): JsonResponse
    {
        try {
            $unit = $this->unitRepository->getOrFailUnitById($id);
            return ApiResponseClass::sendResponse(new UnitResource($unit));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/units",
        summary: "Create a new unit",
        tags: ["Shop Admin: Units"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-units-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["name", "symbol"],
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "symbol", type: "string"),
                    new OA\Property(property: "precision", type: "integer", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Unit created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StoreUnitRequest $request): JsonResponse
    {
        try {
            $unit = $this->unitRepository->createUnit($request->validated());
            return ApiResponseClass::sendResponse(new UnitResource($unit));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/units/{id}",
        summary: "Update an existing unit",
        tags: ["Shop Admin: Units"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-units-update",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "symbol", type: "string"),
                    new OA\Property(property: "precision", type: "integer", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Unit updated successfully"),
            new OA\Response(response: 404, description: "Unit not found"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function update(UpdateUnitRequest $request, string $id): JsonResponse
    {
        try {
            $unit = $this->unitRepository->updateUnit($id, $request->validated());
            return ApiResponseClass::sendResponse(new UnitResource($unit));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/units/{id}",
        summary: "Delete a unit",
        tags: ["Shop Admin: Units"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-units-delete",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Unit not found"),
        ]
    )]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->unitRepository->deleteUnit($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
