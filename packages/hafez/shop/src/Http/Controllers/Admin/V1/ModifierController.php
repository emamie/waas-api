<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\ModifierRepositoryInterface;
use Hafez\Shop\Http\Resources\ModifierResource;
use Hafez\Shop\Http\Requests\StoreModifierRequest;
use Hafez\Shop\Http\Requests\UpdateModifierRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopModifier",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "name", type: "string", example: "Extra Cheese"),
        new OA\Property(property: "display_name", type: "string", nullable: true, example: "پنیر اضافی"),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "type", type: "string", example: "addon"),
        new OA\Property(property: "type_title", type: "string", example: "افزودنی"),
        new OA\Property(property: "price", type: "number", format: "decimal", example: 5000.00),
        new OA\Property(property: "is_active", type: "boolean", example: true),
        new OA\Property(property: "sort_order", type: "integer", example: 0),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class ModifierController extends Controller
{
    public function __construct(
        private readonly ModifierRepositoryInterface $modifierRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/modifiers",
        summary: "Get a paginated list of modifiers",
        description: "Retrieves a paginated list of modifiers with their details. Supports text search and filtering by type and status.",
        tags: ["Shop Admin: Modifiers"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-modifiers-list",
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
                description: "Text search query for filtering modifiers",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "cheese"),
            ),
            new OA\Parameter(
                name: "type",
                description: "Filter by modifier type (addon, optional)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["addon", "optional"], example: "addon"),
            ),
            new OA\Parameter(
                name: "is_active",
                description: "Filter by active status",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "boolean", example: true),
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
                                property: "modifiers",
                                type: "array",
                                items: new OA\Items(ref: "#/components/schemas/ShopModifier")
                            ),
                            new OA\Property(
                                property: 'pagination',
                                type: 'object',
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
    public function list(Request $request): JsonResponse
    {
        try {
            $modifiers = $this->modifierRepository->getAllModifiers($request);
            return ApiResponseClass::sendResponse([
                'modifiers' => ModifierResource::collection($modifiers->items()),
                'pagination' => [
                    'current_page' => $modifiers->currentPage(),
                    'per_page' => $modifiers->perPage(),
                    'total' => $modifiers->total(),
                    'last_page' => $modifiers->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/modifiers/{modifier_id}",
        summary: "Get details of a single modifier",
        description: "Retrieves detailed information of a specific modifier.",
        tags: ["Shop Admin: Modifiers"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-modifiers-single",
        parameters: [
            new OA\Parameter(name: "modifier_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', ref: "#/components/schemas/ShopModifier"),
                    ],
                )
            ),
            new OA\Response(response: 404, description: "Modifier not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $modifier_id): JsonResponse
    {
        try {
            $modifier = $this->modifierRepository->getOrFailModifierById($modifier_id);
            return ApiResponseClass::sendResponse(new ModifierResource($modifier));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/modifiers",
        summary: "Create a new modifier",
        description: "Creates a new modifier with validation and data processing.",
        tags: ["Shop Admin: Modifiers"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-modifiers-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["name", "type", "price"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "Extra Cheese"),
                    new OA\Property(property: "display_name", type: "string", nullable: true, example: "پنیر اضافی"),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "type", type: "string", enum: ["addon", "optional"], example: "addon"),
                    new OA\Property(property: "price", type: "number", format: "decimal", example: 5000.00),
                    new OA\Property(property: "is_active", type: "boolean", example: true),
                    new OA\Property(property: "sort_order", type: "integer", example: 0),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Modifier created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function store(StoreModifierRequest $request): JsonResponse
    {
        try {
            $modifier = $this->modifierRepository->createModifier($request->validated());
            return ApiResponseClass::sendResponse(new ModifierResource($modifier));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/modifiers/{modifier_id}",
        summary: "Update an existing modifier",
        description: "Updates a modifier's details with validation and data processing.",
        tags: ["Shop Admin: Modifiers"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-modifiers-update",
        parameters: [
            new OA\Parameter(name: "modifier_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string", example: "Extra Cheese"),
                    new OA\Property(property: "display_name", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "type", type: "string", enum: ["addon", "optional"]),
                    new OA\Property(property: "price", type: "number", format: "decimal"),
                    new OA\Property(property: "is_active", type: "boolean"),
                    new OA\Property(property: "sort_order", type: "integer"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Modifier updated successfully"),
            new OA\Response(response: 404, description: "Modifier not found"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(UpdateModifierRequest $request, string $modifier_id): JsonResponse
    {
        try {
            $modifier = $this->modifierRepository->updateModifier($modifier_id, $request->validated());
            return ApiResponseClass::sendResponse(new ModifierResource($modifier));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/modifiers/{modifier_id}",
        summary: "Delete a modifier",
        description: "Deletes a specific modifier from the system.",
        tags: ["Shop Admin: Modifiers"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-modifiers-delete",
        parameters: [
            new OA\Parameter(name: "modifier_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Modifier not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $modifier_id): JsonResponse
    {
        try {
            $this->modifierRepository->deleteModifier($modifier_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
