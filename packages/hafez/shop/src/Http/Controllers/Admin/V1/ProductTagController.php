<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\ProductTagRepositoryInterface;
use Hafez\Shop\Http\Resources\ProductTagResource;
use Hafez\Shop\Http\Requests\StoreProductTagRequest;
use Hafez\Shop\Http\Requests\UpdateProductTagRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopProductTag",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "slug", type: "string", nullable: true),
        new OA\Property(property: "color", type: "string", nullable: true),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class ProductTagController extends Controller
{
    public function __construct(
        private readonly ProductTagRepositoryInterface $productTagRepository
    ) {}

    #[OA\Get(
        path: "/api/shop/admin/v1/product-tags",
        summary: "Get a paginated list of product tags",
        tags: ["Shop Admin: Product Tags"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-product-tags-list",
        parameters: [
            new OA\Parameter(name: "page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "per_page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "search", in: "query", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "color", in: "query", required: false, schema: new OA\Schema(type: "string")),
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
            $tags = $this->productTagRepository->getAllProductTags($request);
            return ApiResponseClass::sendResponse([
                'product_tags' => ProductTagResource::collection($tags->items()),
                'pagination' => [
                    'current_page' => $tags->currentPage(),
                    'per_page' => $tags->perPage(),
                    'total' => $tags->total(),
                    'last_page' => $tags->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/product-tags/{id}",
        summary: "Get details of a single product tag",
        tags: ["Shop Admin: Product Tags"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-product-tags-single",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Product tag not found"),
        ]
    )]
    public function single(string $id): JsonResponse
    {
        try {
            $tag = $this->productTagRepository->getOrFailProductTagById($id);
            return ApiResponseClass::sendResponse(new ProductTagResource($tag));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/product-tags",
        summary: "Create a new product tag",
        tags: ["Shop Admin: Product Tags"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-product-tags-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["name"],
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "slug", type: "string", nullable: true),
                    new OA\Property(property: "color", type: "string", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Product tag created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StoreProductTagRequest $request): JsonResponse
    {
        try {
            $tag = $this->productTagRepository->createProductTag($request->validated());
            return ApiResponseClass::sendResponse(new ProductTagResource($tag));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/product-tags/{id}",
        summary: "Update an existing product tag",
        tags: ["Shop Admin: Product Tags"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-product-tags-update",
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
                    new OA\Property(property: "color", type: "string", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Product tag updated successfully"),
            new OA\Response(response: 404, description: "Product tag not found"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function update(UpdateProductTagRequest $request, string $id): JsonResponse
    {
        try {
            $tag = $this->productTagRepository->updateProductTag($id, $request->validated());
            return ApiResponseClass::sendResponse(new ProductTagResource($tag));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/product-tags/{id}",
        summary: "Delete a product tag",
        tags: ["Shop Admin: Product Tags"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-product-tags-delete",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Product tag not found"),
        ]
    )]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->productTagRepository->deleteProductTag($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
