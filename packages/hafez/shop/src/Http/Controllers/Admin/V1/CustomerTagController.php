<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\CustomerTagRepositoryInterface;
use Hafez\Shop\Http\Resources\CustomerTagResource;
use Hafez\Shop\Http\Requests\StoreCustomerTagRequest;
use Hafez\Shop\Http\Requests\UpdateCustomerTagRequest;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopCustomerTag",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "name", type: "string", example: "VIP"),
        new OA\Property(property: "slug", type: "string", example: "vip"),
        new OA\Property(property: "color", type: "string", nullable: true, example: "#FF5733"),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "customers_count", type: "integer", example: 10),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class CustomerTagController extends Controller
{
    public function __construct(
        private readonly CustomerTagRepositoryInterface $customerTagRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/customer-tags",
        summary: "Get a paginated list of customer tags",
        description: "Retrieves a paginated list of customer tags with their details. Supports text search and filtering.",
        tags: ["Shop Admin: Customer Tags"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customer-tags-list",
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
            new OA\Parameter(
                name: "search",
                description: "Text search query for filtering tags. Searches in: name, slug, description",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "VIP"),
            ),
            new OA\Parameter(
                name: "color",
                description: "Filter by color",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "#FF5733"),
            ),
            new OA\Parameter(
                name: "sort_by",
                description: "Sort field",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "created_at"),
            ),
            new OA\Parameter(
                name: "sort_order",
                description: "Sort order (asc, desc)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "desc"),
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
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(
                                property: "tags",
                                type: "array",
                                items: new OA\Items(ref: "#/components/schemas/ShopCustomerTag")
                            ),
                            new OA\Property(
                                property: 'pagination',
                                type: 'object',
                                description: "Pagination information",
                                properties: [
                                    new OA\Property(property: "current_page", type: "integer", example: 1),
                                    new OA\Property(property: "per_page", type: "integer", example: 10),
                                    new OA\Property(property: "total", type: "integer", example: 100),
                                    new OA\Property(property: "last_page", type: "integer", example: 10),
                                ]
                            ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function list(\Illuminate\Http\Request $request): JsonResponse
    {
        try {
            $tags = $this->customerTagRepository->getAllCustomerTags($request);
            return ApiResponseClass::sendResponse([
                'tags' => CustomerTagResource::collection($tags->items()),
                'pagination' => [
                    'current_page' => $tags->currentPage(),
                    'per_page' => $tags->perPage(),
                    'total' => $tags->total(),
                    'last_page' => $tags->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/customer-tags/{tag_id}",
        summary: "Get details of a single customer tag",
        description: "Retrieves detailed information of a specific customer tag.",
        tags: ["Shop Admin: Customer Tags"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customer-tags-single",
        parameters: [
            new OA\Parameter(name: "tag_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', ref: "#/components/schemas/ShopCustomerTag"),
                    ],
                )
            ),
            new OA\Response(response: 404, description: "Tag not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $tag_id): JsonResponse
    {
        try {
            $tag = $this->customerTagRepository->getOrFailCustomerTagById($tag_id);
            return ApiResponseClass::sendResponse(new CustomerTagResource($tag));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/customer-tags",
        summary: "Create a new customer tag",
        description: "Creates a new customer tag with validation.",
        tags: ["Shop Admin: Customer Tags"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customer-tags-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["name"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "VIP", description: "نام تگ"),
                    new OA\Property(property: "slug", type: "string", nullable: true, example: "vip", description: "Slug (auto-generated if not provided)"),
                    new OA\Property(property: "color", type: "string", nullable: true, example: "#FF5733", description: "رنگ تگ"),
                    new OA\Property(property: "description", type: "string", nullable: true, description: "توضیحات"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Tag created successfully"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function store(StoreCustomerTagRequest $request): JsonResponse
    {
        try {
            $tagData = $request->validated();
            $tag = $this->customerTagRepository->createCustomerTag($tagData);
            return ApiResponseClass::sendResponse(new CustomerTagResource($tag));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/customer-tags/{tag_id}",
        summary: "Update an existing customer tag",
        description: "Updates a customer tag's details with validation.",
        tags: ["Shop Admin: Customer Tags"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customer-tags-update",
        parameters: [
            new OA\Parameter(name: "tag_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string", nullable: true, example: "VIP", description: "نام تگ"),
                    new OA\Property(property: "slug", type: "string", nullable: true, example: "vip", description: "Slug"),
                    new OA\Property(property: "color", type: "string", nullable: true, example: "#FF5733", description: "رنگ تگ"),
                    new OA\Property(property: "description", type: "string", nullable: true, description: "توضیحات"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Tag updated successfully"),
            new OA\Response(response: 404, description: "Tag not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(UpdateCustomerTagRequest $request, string $tag_id): JsonResponse
    {
        try {
            $tagData = $request->validated();
            $tag = $this->customerTagRepository->updateCustomerTag($tag_id, $tagData);
            return ApiResponseClass::sendResponse(new CustomerTagResource($tag));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/customer-tags/{tag_id}",
        summary: "Delete a customer tag",
        description: "Deletes a specific customer tag from the system.",
        tags: ["Shop Admin: Customer Tags"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customer-tags-delete",
        parameters: [
            new OA\Parameter(name: "tag_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Tag not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $tag_id): JsonResponse
    {
        try {
            $this->customerTagRepository->deleteCustomerTag($tag_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
