<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\BrandRepositoryInterface;
use Hafez\Shop\Http\Resources\BrandResource;
use Hafez\Shop\Http\Requests\StoreBrandRequest;
use Hafez\Shop\Http\Requests\UpdateBrandRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopBrand",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "slug", type: "string", nullable: true),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "logo", type: "string", nullable: true),
        new OA\Property(property: "sort_order", type: "integer"),
        new OA\Property(property: "is_active", type: "boolean"),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class BrandController extends Controller
{
    public function __construct(
        private readonly BrandRepositoryInterface $brandRepository
    ) {}

    #[OA\Get(
        path: "/api/shop/admin/v1/brands",
        summary: "Get a paginated list of brands",
        tags: ["Shop Admin: Brands"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-brands-list",
        parameters: [
            new OA\Parameter(name: "page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "per_page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "search", in: "query", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "is_active", in: "query", required: false, schema: new OA\Schema(type: "boolean")),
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
            $brands = $this->brandRepository->getAllBrands($request);
            return ApiResponseClass::sendResponse([
                'brands' => BrandResource::collection($brands->items()),
                'pagination' => [
                    'current_page' => $brands->currentPage(),
                    'per_page' => $brands->perPage(),
                    'total' => $brands->total(),
                    'last_page' => $brands->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/brands/{id}",
        summary: "Get details of a single brand",
        tags: ["Shop Admin: Brands"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-brands-single",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Brand not found"),
        ]
    )]
    public function single(string $id): JsonResponse
    {
        try {
            $brand = $this->brandRepository->getOrFailBrandById($id);
            return ApiResponseClass::sendResponse(new BrandResource($brand));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/brands",
        summary: "Create a new brand",
        tags: ["Shop Admin: Brands"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-brands-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["name"],
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "slug", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "logo", type: "string", nullable: true),
                    new OA\Property(property: "sort_order", type: "integer", nullable: true),
                    new OA\Property(property: "is_active", type: "boolean", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Brand created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StoreBrandRequest $request): JsonResponse
    {
        try {
            $brand = $this->brandRepository->createBrand($request->validated());
            return ApiResponseClass::sendResponse(new BrandResource($brand));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/brands/{id}",
        summary: "Update an existing brand",
        tags: ["Shop Admin: Brands"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-brands-update",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "slug", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "logo", type: "string", nullable: true),
                    new OA\Property(property: "sort_order", type: "integer", nullable: true),
                    new OA\Property(property: "is_active", type: "boolean", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Brand updated successfully"),
            new OA\Response(response: 404, description: "Brand not found"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function update(UpdateBrandRequest $request, string $id): JsonResponse
    {
        try {
            $brand = $this->brandRepository->updateBrand($id, $request->validated());
            return ApiResponseClass::sendResponse(new BrandResource($brand));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/brands/{id}",
        summary: "Delete a brand",
        tags: ["Shop Admin: Brands"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-brands-delete",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Brand not found"),
        ]
    )]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->brandRepository->deleteBrand($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
