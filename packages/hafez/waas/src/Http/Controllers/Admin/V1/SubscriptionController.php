<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\SubscriptionRepositoryInterface;
use Hafez\Waas\Http\Resources\SubscriptionResource;
use Hafez\Waas\Http\Requests\StoreSubscriptionRequest;
use Hafez\Waas\Http\Requests\UpdateSubscriptionRequest;
use Hafez\Waas\Enums\PaymentStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Exception;

#[OA\Schema(
    schema: "Subscription",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "title", type: "string", nullable: true),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true),
        new OA\Property(property: "plan_id", type: "string", format: "uuid", nullable: true),
        new OA\Property(property: "duration_days", type: "integer", example: 30),
        new OA\Property(property: "duration_title", type: "string", example: "۳۰ روز"),
        new OA\Property(property: "site_id", type: "string", format: "uuid", nullable: true),
        new OA\Property(property: "start_date", type: "string", format: "date", nullable: true),
        new OA\Property(property: "end_date", type: "string", format: "date", nullable: true),
        new OA\Property(property: "amount", type: "number", format: "float", nullable: true),
        new OA\Property(property: "payment_status", type: "integer", example: 1),
        new OA\Property(property: "payment_status_title", type: "string", example: "در انتظار پرداخت"),
        new OA\Property(property: "is_active", type: "boolean", example: true),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class SubscriptionController extends Controller
{
    public function __construct(
        private readonly SubscriptionRepositoryInterface $subscriptionRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/subscriptions",
        summary: "Get a paginated list of subscriptions",
        description: "Retrieves a paginated list of subscriptions with their details. Supports filtering by customer, site, plan, duration, payment status, and active status. Also supports text search in title and description.",
        tags: ["WAAS Admin: Subscriptions"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-subscriptions-list",
        parameters: [
            new OA\Parameter(name: "page", in: "query", required: false, schema: new OA\Schema(type: "integer", example: 1), description: "Page number for pagination"),
            new OA\Parameter(name: "per_page", in: "query", required: false, schema: new OA\Schema(type: "integer", example: 10), description: "Number of items per page"),
            new OA\Parameter(name: "search", in: "query", required: false, schema: new OA\Schema(type: "string"), description: "Text search query for filtering subscriptions. Searches in: title, description"),
            new OA\Parameter(name: "customer_id", in: "query", required: false, schema: new OA\Schema(type: "string", format: "uuid"), description: "Filter by customer ID (UUID)"),
            new OA\Parameter(name: "plan_id", in: "query", required: false, schema: new OA\Schema(type: "string", format: "uuid"), description: "Filter by plan ID (UUID)"),
            new OA\Parameter(name: "site_id", in: "query", required: false, schema: new OA\Schema(type: "string", format: "uuid"), description: "Filter by site ID (UUID)"),
            new OA\Parameter(name: "duration_days", in: "query", required: false, schema: new OA\Schema(type: "integer", enum: [30, 90, 180, 365]), description: "Filter by subscription duration in days"),
            new OA\Parameter(name: "payment_status", in: "query", required: false, schema: new OA\Schema(type: "integer", enum: [1, 2, 3, 4]), description: "Filter by payment status. 1: Pending (در انتظار پرداخت), 2: Paid (پرداخت شده), 3: Failed (ناموفق), 4: Refunded (بازگشت وجه)"),
            new OA\Parameter(name: "is_active", in: "query", required: false, schema: new OA\Schema(type: "boolean"), description: "Filter by active status"),
            new OA\Parameter(name: "sort_by", in: "query", required: false, schema: new OA\Schema(type: "string", example: "created_at"), description: "Sort field"),
            new OA\Parameter(name: "sort_order", in: "query", required: false, schema: new OA\Schema(type: "string", example: "desc"), description: "Sort order (asc, desc)"),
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
                            new OA\Property(property: "subscriptions", type: "array", items: new OA\Items(ref: "#/components/schemas/Subscription")),
                            new OA\Property(property: 'pagination', type: 'object'),
                        ]),
                    ],
                )
            ),
        ]
    )]
    public function list(Request $request): JsonResponse
    {
        try {
            $subscriptions = $this->subscriptionRepository->getAllSubscriptions($request);
            return ApiResponseClass::sendResponse([
                'subscriptions' => SubscriptionResource::collection($subscriptions->items()),
                'pagination' => [
                    'current_page' => $subscriptions->currentPage(),
                    'per_page' => $subscriptions->perPage(),
                    'total' => $subscriptions->total(),
                    'last_page' => $subscriptions->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/subscriptions/{subscription_id}",
        summary: "Get details of a single subscription",
        tags: ["WAAS Admin: Subscriptions"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-subscriptions-single",
        parameters: [
            new OA\Parameter(name: "subscription_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(type: "object", properties: [
                new OA\Property(property: 'status', type: 'string', example: 'success'),
                new OA\Property(property: 'data', ref: "#/components/schemas/Subscription"),
            ])),
        ]
    )]
    public function single(string $subscription_id): JsonResponse
    {
        try {
            $subscription = $this->subscriptionRepository->getOrFailSubscriptionById($subscription_id);
            return ApiResponseClass::sendResponse(new SubscriptionResource($subscription));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/waas/admin/v1/subscriptions",
        summary: "Create a new subscription",
        tags: ["WAAS Admin: Subscriptions"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-subscriptions-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["duration_days"],
                properties: [
                    new OA\Property(property: "title", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "plan_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "duration_days", type: "integer", enum: [30, 90, 180, 365], example: 30),
                    new OA\Property(property: "site_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "start_date", type: "string", format: "date", nullable: true),
                    new OA\Property(property: "end_date", type: "string", format: "date", nullable: true),
                    new OA\Property(property: "amount", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "payment_status", type: "integer", enum: [1, 2, 3, 4], nullable: true),
                    new OA\Property(property: "is_active", type: "boolean", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Subscription created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StoreSubscriptionRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['payment_status'] = $validated['payment_status'] ?? PaymentStatusEnum::Pending->value;
            $validated['is_active'] = $validated['is_active'] ?? true;
            
            $subscription = $this->subscriptionRepository->createSubscription($validated);
            return ApiResponseClass::sendResponse(new SubscriptionResource($subscription));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/waas/admin/v1/subscriptions/{subscription_id}",
        summary: "Update an existing subscription",
        tags: ["WAAS Admin: Subscriptions"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-subscriptions-update",
        parameters: [
            new OA\Parameter(name: "subscription_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "title", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "plan_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "duration_days", type: "integer", enum: [30, 90, 180, 365], nullable: true),
                    new OA\Property(property: "site_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "start_date", type: "string", format: "date", nullable: true),
                    new OA\Property(property: "end_date", type: "string", format: "date", nullable: true),
                    new OA\Property(property: "amount", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "payment_status", type: "integer", enum: [1, 2, 3, 4], nullable: true),
                    new OA\Property(property: "is_active", type: "boolean", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Subscription updated successfully"),
            new OA\Response(response: 404, description: "Subscription not found"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function update(UpdateSubscriptionRequest $request, string $subscription_id): JsonResponse
    {
        try {
            $validated = $request->validated();
            $subscription = $this->subscriptionRepository->updateSubscription($subscription_id, $validated);
            return ApiResponseClass::sendResponse(new SubscriptionResource($subscription));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/waas/admin/v1/subscriptions/{subscription_id}",
        summary: "Delete a subscription",
        tags: ["WAAS Admin: Subscriptions"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-subscriptions-delete",
        parameters: [
            new OA\Parameter(name: "subscription_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Subscription not found"),
        ]
    )]
    public function delete(string $subscription_id): JsonResponse
    {
        try {
            $this->subscriptionRepository->deleteSubscription($subscription_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
