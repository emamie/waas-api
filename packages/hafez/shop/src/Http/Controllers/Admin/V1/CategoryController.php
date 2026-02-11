<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\CategoryRepositoryInterface;
use Hafez\Shop\Http\Resources\CategoryResource;
use Hafez\Shop\Http\Requests\StoreCategoryRequest;
use Hafez\Shop\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopCategory",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid"),
        new OA\Property(property: "parent_id", type: "string", format: "uuid", nullable: true),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "slug", type: "string", nullable: true),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "image", type: "string", nullable: true),
        new OA\Property(property: "sort_order", type: "integer"),
        new OA\Property(property: "is_active", type: "boolean"),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository
    ) {}

    #[OA\Get(
        path: "/api/shop/admin/v1/categories",
        summary: "Get a paginated list of categories",
        tags: ["Shop Admin: Categories"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-categories-list",
        parameters: [
            new OA\Parameter(name: "page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "per_page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "search", in: "query", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "parent_id", in: "query", required: false, schema: new OA\Schema(type: "string", format: "uuid")),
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
            $categories = $this->categoryRepository->getAllCategories($request);
            return ApiResponseClass::sendResponse([
                'categories' => CategoryResource::collection($categories->items()),
                'pagination' => [
                    'current_page' => $categories->currentPage(),
                    'per_page' => $categories->perPage(),
                    'total' => $categories->total(),
                    'last_page' => $categories->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/categories/{id}",
        summary: "Get details of a single category",
        tags: ["Shop Admin: Categories"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-categories-single",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Category not found"),
        ]
    )]
    public function single(string $id): JsonResponse
    {
        try {
            $category = $this->categoryRepository->getOrFailCategoryById($id);
            return ApiResponseClass::sendResponse(new CategoryResource($category));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/categories",
        summary: "Create a new category",
        tags: ["Shop Admin: Categories"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-categories-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["name"],
                properties: [
                    new OA\Property(property: "parent_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "slug", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "image", type: "string", nullable: true),
                    new OA\Property(property: "sort_order", type: "integer", nullable: true),
                    new OA\Property(property: "is_active", type: "boolean", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Category created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        try {
            $category = $this->categoryRepository->createCategory($request->validated());
            return ApiResponseClass::sendResponse(new CategoryResource($category));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/categories/{id}",
        summary: "Update an existing category",
        tags: ["Shop Admin: Categories"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-categories-update",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "parent_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "slug", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "image", type: "string", nullable: true),
                    new OA\Property(property: "sort_order", type: "integer", nullable: true),
                    new OA\Property(property: "is_active", type: "boolean", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Category updated successfully"),
            new OA\Response(response: 404, description: "Category not found"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function update(UpdateCategoryRequest $request, string $id): JsonResponse
    {
        try {
            $category = $this->categoryRepository->updateCategory($id, $request->validated());
            return ApiResponseClass::sendResponse(new CategoryResource($category));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/categories/{id}",
        summary: "Delete a category",
        tags: ["Shop Admin: Categories"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-categories-delete",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Category not found"),
        ]
    )]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->categoryRepository->deleteCategory($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
