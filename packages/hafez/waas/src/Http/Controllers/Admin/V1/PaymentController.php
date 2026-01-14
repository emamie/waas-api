<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\PaymentRepositoryInterface;
use Hafez\Waas\Http\Resources\PaymentResource;
use Hafez\Waas\Http\Requests\StorePaymentRequest;
use Hafez\Waas\Http\Requests\UpdatePaymentRequest;
use Hafez\Waas\Enums\PaymentStatusEnum;
use Hafez\Waas\Enums\PaymentMethodEnum;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Exception;

#[OA\Schema(
    schema: "Payment",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "subscription_id", type: "string", format: "uuid"),
        new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true),
        new OA\Property(property: "payment_method", type: "integer", example: 1, description: "1: نقدی, 2: کارت به کارت, 3: زرین‌پال, 4: سامان, 5: ملت, 6: پارسیان, 7: پی‌آی‌آر, 8: آی‌دی پی, 9: نکست پی"),
        new OA\Property(property: "payment_method_title", type: "string", example: "نقدی"),
        new OA\Property(property: "amount", type: "number", format: "float", example: 100000.00),
        new OA\Property(property: "status", type: "integer", example: 1, description: "1: در انتظار پرداخت, 2: پرداخت شده, 3: ناموفق, 4: بازگشت وجه"),
        new OA\Property(property: "status_title", type: "string", example: "در انتظار پرداخت"),
        new OA\Property(property: "transaction_ref", type: "string", nullable: true, example: "1234567890"),
        new OA\Property(property: "gateway_response", type: "object", nullable: true),
        new OA\Property(property: "paid_at", type: "string", format: "date-time", nullable: true),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "payment_data", type: "object", nullable: true),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/payments",
        summary: "Get a paginated list of payments",
        description: "Retrieves a paginated list of payments with their details. Supports text search and filtering by subscription, customer, payment method, status, and amount range.",
        tags: ["WAAS Admin: Payments"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-payments-list",
        parameters: [
            new OA\Parameter(name: "page", in: "query", required: false, schema: new OA\Schema(type: "integer", example: 1), description: "Page number for pagination"),
            new OA\Parameter(name: "per_page", in: "query", required: false, schema: new OA\Schema(type: "integer", example: 10), description: "Number of items per page"),
            new OA\Parameter(name: "search", in: "query", required: false, schema: new OA\Schema(type: "string", example: "123456"), description: "Text search query for filtering payments. Searches in: transaction_ref, description"),
            new OA\Parameter(name: "subscription_id", in: "query", required: false, schema: new OA\Schema(type: "string", format: "uuid"), description: "Filter by subscription ID (UUID)"),
            new OA\Parameter(name: "customer_id", in: "query", required: false, schema: new OA\Schema(type: "string", format: "uuid"), description: "Filter by customer ID (UUID)"),
            new OA\Parameter(name: "payment_method", in: "query", required: false, schema: new OA\Schema(type: "integer", enum: [1, 2, 3, 4, 5, 6, 7, 8, 9], example: 1), description: "Filter by payment method"),
            new OA\Parameter(name: "status", in: "query", required: false, schema: new OA\Schema(type: "integer", enum: [1, 2, 3, 4], example: 1), description: "Filter by payment status"),
            new OA\Parameter(name: "transaction_ref", in: "query", required: false, schema: new OA\Schema(type: "string"), description: "Filter by transaction reference (partial match)"),
            new OA\Parameter(name: "min_amount", in: "query", required: false, schema: new OA\Schema(type: "number"), description: "Minimum amount filter"),
            new OA\Parameter(name: "max_amount", in: "query", required: false, schema: new OA\Schema(type: "number"), description: "Maximum amount filter"),
            new OA\Parameter(name: "paid_from", in: "query", required: false, schema: new OA\Schema(type: "string", format: "date-time"), description: "Filter payments paid from this date"),
            new OA\Parameter(name: "paid_to", in: "query", required: false, schema: new OA\Schema(type: "string", format: "date-time"), description: "Filter payments paid until this date"),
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
                            new OA\Property(property: "payments", type: "array", items: new OA\Items(ref: "#/components/schemas/Payment")),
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
            $payments = $this->paymentRepository->getAllPayments($request);
            return ApiResponseClass::sendResponse([
                'payments' => PaymentResource::collection($payments->items()),
                'pagination' => [
                    'current_page' => $payments->currentPage(),
                    'per_page' => $payments->perPage(),
                    'total' => $payments->total(),
                    'last_page' => $payments->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/payments/{payment_id}",
        summary: "Get details of a single payment",
        tags: ["WAAS Admin: Payments"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-payments-single",
        parameters: [
            new OA\Parameter(name: "payment_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(type: "object", properties: [
                new OA\Property(property: 'status', type: 'string', example: 'success'),
                new OA\Property(property: 'data', ref: "#/components/schemas/Payment"),
            ])),
        ]
    )]
    public function single(string $payment_id): JsonResponse
    {
        try {
            $payment = $this->paymentRepository->getOrFailPaymentById($payment_id);
            return ApiResponseClass::sendResponse(new PaymentResource($payment));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/waas/admin/v1/payments",
        summary: "Create a new payment",
        tags: ["WAAS Admin: Payments"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-payments-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["subscription_id", "payment_method", "amount"],
                properties: [
                    new OA\Property(property: "subscription_id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
                    new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "payment_method", type: "integer", enum: [1, 2, 3, 4, 5, 6, 7, 8, 9], example: 1),
                    new OA\Property(property: "amount", type: "number", format: "float", example: 100000.00),
                    new OA\Property(property: "status", type: "integer", enum: [1, 2, 3, 4], nullable: true),
                    new OA\Property(property: "transaction_ref", type: "string", nullable: true),
                    new OA\Property(property: "gateway_response", type: "object", nullable: true),
                    new OA\Property(property: "paid_at", type: "string", format: "date-time", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "payment_data", type: "object", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Payment created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StorePaymentRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['status'] = $validated['status'] ?? PaymentStatusEnum::Pending->value;
            
            $payment = $this->paymentRepository->createPayment($validated);
            return ApiResponseClass::sendResponse(new PaymentResource($payment));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/waas/admin/v1/payments/{payment_id}",
        summary: "Update an existing payment",
        tags: ["WAAS Admin: Payments"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-payments-update",
        parameters: [
            new OA\Parameter(name: "payment_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "subscription_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "payment_method", type: "integer", enum: [1, 2, 3, 4, 5, 6, 7, 8, 9], nullable: true),
                    new OA\Property(property: "amount", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "status", type: "integer", enum: [1, 2, 3, 4], nullable: true),
                    new OA\Property(property: "transaction_ref", type: "string", nullable: true),
                    new OA\Property(property: "gateway_response", type: "object", nullable: true),
                    new OA\Property(property: "paid_at", type: "string", format: "date-time", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "payment_data", type: "object", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Payment updated successfully"),
            new OA\Response(response: 404, description: "Payment not found"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function update(UpdatePaymentRequest $request, string $payment_id): JsonResponse
    {
        try {
            $validated = $request->validated();
            $payment = $this->paymentRepository->updatePayment($payment_id, $validated);
            return ApiResponseClass::sendResponse(new PaymentResource($payment));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/waas/admin/v1/payments/{payment_id}",
        summary: "Delete a payment",
        tags: ["WAAS Admin: Payments"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-payments-delete",
        parameters: [
            new OA\Parameter(name: "payment_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Payment not found"),
        ]
    )]
    public function delete(string $payment_id): JsonResponse
    {
        try {
            $this->paymentRepository->deletePayment($payment_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/payment-methods",
        summary: "Get list of available payment methods",
        description: "Retrieves a list of available payment methods for payments.",
        tags: ["WAAS Admin: Payments"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-payment-methods-list",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: "value", type: "integer", example: 1),
                                    new OA\Property(property: "title_fa", type: "string", example: "نقدی"),
                                ]
                            )
                        ),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function paymentMethods(): JsonResponse
    {
        try {
            $paymentMethods = PaymentMethodEnum::getAllMethods();
            return ApiResponseClass::sendResponse($paymentMethods);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }
}
