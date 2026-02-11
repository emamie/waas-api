<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\DiscountRepositoryInterface;
use Hafez\Shop\Http\Resources\DiscountResource;
use Hafez\Shop\Http\Requests\StoreDiscountRequest;
use Hafez\Shop\Http\Requests\UpdateDiscountRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopDiscount",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "name", type: "string", example: "Summer Sale"),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "type", type: "string", example: "percentage"),
        new OA\Property(property: "type_title", type: "string", example: "درصدی"),
        new OA\Property(property: "value", type: "number", format: "decimal", example: 20.00),
        new OA\Property(property: "min_purchase_amount", type: "number", format: "decimal", nullable: true),
        new OA\Property(property: "max_discount_amount", type: "number", format: "decimal", nullable: true),
        new OA\Property(property: "start_date", type: "string", format: "date-time"),
        new OA\Property(property: "end_date", type: "string", format: "date-time", nullable: true),
        new OA\Property(property: "is_active", type: "boolean", example: true),
        new OA\Property(property: "usage_limit", type: "integer", nullable: true),
        new OA\Property(property: "usage_count", type: "integer", example: 0),
        new OA\Property(property: "applicable_to", type: "string", example: "all"),
        new OA\Property(property: "applicable_items", type: "array", items: new OA\Items(type: "string"), nullable: true),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class DiscountController extends Controller
{
    public function __construct(
        private readonly DiscountRepositoryInterface $discountRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/discounts",
        summary: "Get a paginated list of discounts",
        tags: ["Shop Admin: Discounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-discounts-list",
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function list(Request $request): JsonResponse
    {
        try {
            $discounts = $this->discountRepository->getAllDiscounts($request);
            return ApiResponseClass::sendResponse([
                'discounts' => DiscountResource::collection($discounts->items()),
                'pagination' => [
                    'current_page' => $discounts->currentPage(),
                    'per_page' => $discounts->perPage(),
                    'total' => $discounts->total(),
                    'last_page' => $discounts->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/discounts/{discount_id}",
        summary: "Get details of a single discount",
        tags: ["Shop Admin: Discounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-discounts-single",
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Discount not found"),
        ]
    )]
    public function single(string $discount_id): JsonResponse
    {
        try {
            $discount = $this->discountRepository->getOrFailDiscountById($discount_id);
            return ApiResponseClass::sendResponse(new DiscountResource($discount));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/discounts",
        summary: "Create a new discount",
        tags: ["Shop Admin: Discounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-discounts-create",
        responses: [
            new OA\Response(response: 200, description: "Discount created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StoreDiscountRequest $request): JsonResponse
    {
        try {
            $discount = $this->discountRepository->createDiscount($request->validated());
            return ApiResponseClass::sendResponse(new DiscountResource($discount));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/discounts/{discount_id}",
        summary: "Update an existing discount",
        tags: ["Shop Admin: Discounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-discounts-update",
        responses: [
            new OA\Response(response: 200, description: "Discount updated successfully"),
            new OA\Response(response: 404, description: "Discount not found"),
        ]
    )]
    public function update(UpdateDiscountRequest $request, string $discount_id): JsonResponse
    {
        try {
            $discount = $this->discountRepository->updateDiscount($discount_id, $request->validated());
            return ApiResponseClass::sendResponse(new DiscountResource($discount));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/discounts/{discount_id}",
        summary: "Delete a discount",
        tags: ["Shop Admin: Discounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-discounts-delete",
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Discount not found"),
        ]
    )]
    public function delete(string $discount_id): JsonResponse
    {
        try {
            $this->discountRepository->deleteDiscount($discount_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
