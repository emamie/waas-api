<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\ProductRepositoryInterface;
use Hafez\Shop\Http\Resources\ProductResource;
use Hafez\Shop\Http\Requests\StoreProductRequest;
use Hafez\Shop\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopProduct",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "sku", type: "string", nullable: true),
        new OA\Property(property: "category_id", type: "string", format: "uuid", nullable: true),
        new OA\Property(property: "unit_id", type: "string", format: "uuid", nullable: true),
        new OA\Property(property: "tax_rate", type: "number", format: "decimal"),
        new OA\Property(property: "image_url", type: "string", nullable: true),
        new OA\Property(property: "track_inventory", type: "boolean"),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class ProductController extends Controller
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository
    ) {}

    #[OA\Get(
        path: "/api/shop/admin/v1/products",
        summary: "Get a paginated list of products",
        tags: ["Shop Admin: Products"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-products-list",
        parameters: [
            new OA\Parameter(name: "page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "per_page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "search", in: "query", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "category_id", in: "query", required: false, schema: new OA\Schema(type: "string", format: "uuid")),
            new OA\Parameter(name: "sort_by", in: "query", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "sort_order", in: "query", required: false, schema: new OA\Schema(type: "string", enum: ["asc", "desc"])),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function list(Request $request): JsonResponse
    {
        try {
            $products = $this->productRepository->getAllProducts($request);
            return ApiResponseClass::sendResponse([
                'products' => ProductResource::collection($products->items()),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                    'last_page' => $products->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/products/{id}",
        summary: "Get details of a single product",
        tags: ["Shop Admin: Products"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-products-single",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Product not found"),
        ]
    )]
    public function single(string $id): JsonResponse
    {
        try {
            $product = $this->productRepository->getOrFailProductById($id);
            return ApiResponseClass::sendResponse(new ProductResource($product));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/products",
        summary: "Create a new product",
        tags: ["Shop Admin: Products"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-products-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["name"],
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "sku", type: "string", nullable: true),
                    new OA\Property(property: "category_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "unit_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "tax_rate", type: "number", format: "decimal", nullable: true),
                    new OA\Property(property: "image_url", type: "string", nullable: true),
                    new OA\Property(property: "track_inventory", type: "boolean", nullable: true),
                    new OA\Property(property: "variants", type: "array", items: new OA\Items(
                        type: "object",
                        properties: [
                            new OA\Property(property: "name", type: "string"),
                            new OA\Property(property: "price", type: "number"),
                            new OA\Property(property: "stock_quantity", type: "integer"),
                            new OA\Property(property: "sku", type: "string"),
                        ]
                    )),
                    new OA\Property(property: "modifiers", type: "array", items: new OA\Items(
                        type: "object",
                        properties: [
                            new OA\Property(property: "id", type: "string", format: "uuid"),
                            new OA\Property(property: "is_required", type: "boolean"),
                            new OA\Property(property: "sort_order", type: "integer"),
                        ]
                    )),
                    new OA\Property(property: "tag_ids", type: "array", items: new OA\Items(type: "string", format: "uuid")),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Product created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StoreProductRequest $request): JsonResponse
    {
        try {
            $product = $this->productRepository->createProduct($request->validated());
            return ApiResponseClass::sendResponse(new ProductResource($product));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/products/{id}",
        summary: "Update an existing product",
        tags: ["Shop Admin: Products"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-products-update",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "sku", type: "string", nullable: true),
                    new OA\Property(property: "category_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "unit_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "tax_rate", type: "number", format: "decimal", nullable: true),
                    new OA\Property(property: "image_url", type: "string", nullable: true),
                    new OA\Property(property: "track_inventory", type: "boolean", nullable: true),
                    new OA\Property(property: "variants", type: "array", items: new OA\Items(type: "object")),
                    new OA\Property(property: "modifiers", type: "array", items: new OA\Items(type: "object")),
                    new OA\Property(property: "tag_ids", type: "array", items: new OA\Items(type: "string", format: "uuid")),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Product updated successfully"),
            new OA\Response(response: 404, description: "Product not found"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function update(UpdateProductRequest $request, string $id): JsonResponse
    {
        try {
            $product = $this->productRepository->updateProduct($id, $request->validated());
            return ApiResponseClass::sendResponse(new ProductResource($product));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/products/{id}",
        summary: "Delete a product",
        tags: ["Shop Admin: Products"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-products-delete",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Product not found"),
        ]
    )]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->productRepository->deleteProduct($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
