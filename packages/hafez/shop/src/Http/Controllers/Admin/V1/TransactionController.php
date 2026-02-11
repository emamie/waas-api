<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\TransactionRepositoryInterface;
use Hafez\Shop\Http\Resources\TransactionResource;
use Hafez\Shop\Http\Requests\StoreTransactionRequest;
use Hafez\Shop\Http\Requests\UpdateTransactionRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopTransaction",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid"),
        new OA\Property(property: "transaction_number", type: "string"),
        new OA\Property(property: "order_id", type: "string", format: "uuid"),
        new OA\Property(property: "payment_method", type: "string"),
        new OA\Property(property: "payment_method_title", type: "string"),
        new OA\Property(property: "amount", type: "number", format: "decimal"),
        new OA\Property(property: "status", type: "string"),
        new OA\Property(property: "status_title", type: "string"),
        new OA\Property(property: "transaction_reference", type: "string", nullable: true),
        new OA\Property(property: "processed_at", type: "string", format: "date-time", nullable: true),
        new OA\Property(property: "refunded_at", type: "string", format: "date-time", nullable: true),
        new OA\Property(property: "notes", type: "string", nullable: true),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class TransactionController extends Controller
{
    public function __construct(
        private readonly TransactionRepositoryInterface $transactionRepository
    ) {}

    #[OA\Get(
        path: "/api/shop/admin/v1/transactions",
        summary: "Get a paginated list of transactions",
        tags: ["Shop Admin: Transactions"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-transactions-list",
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function list(Request $request): JsonResponse
    {
        try {
            $transactions = $this->transactionRepository->getAllTransactions($request);
            return ApiResponseClass::sendResponse([
                'transactions' => TransactionResource::collection($transactions->items()),
                'pagination' => [
                    'current_page' => $transactions->currentPage(),
                    'per_page' => $transactions->perPage(),
                    'total' => $transactions->total(),
                    'last_page' => $transactions->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/transactions/{id}",
        summary: "Get details of a single transaction",
        tags: ["Shop Admin: Transactions"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-transactions-single",
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Transaction not found"),
        ]
    )]
    public function single(string $id): JsonResponse
    {
        try {
            $t = $this->transactionRepository->getOrFailTransactionById($id);
            return ApiResponseClass::sendResponse(new TransactionResource($t));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/transactions",
        summary: "Create a new transaction",
        tags: ["Shop Admin: Transactions"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-transactions-create",
        responses: [
            new OA\Response(response: 200, description: "Transaction created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StoreTransactionRequest $request): JsonResponse
    {
        try {
            $t = $this->transactionRepository->createTransaction($request->validated());
            return ApiResponseClass::sendResponse(new TransactionResource($t));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/transactions/{id}",
        summary: "Update an existing transaction",
        tags: ["Shop Admin: Transactions"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-transactions-update",
        responses: [
            new OA\Response(response: 200, description: "Transaction updated successfully"),
            new OA\Response(response: 404, description: "Transaction not found"),
        ]
    )]
    public function update(UpdateTransactionRequest $request, string $id): JsonResponse
    {
        try {
            $t = $this->transactionRepository->updateTransaction($id, $request->validated());
            return ApiResponseClass::sendResponse(new TransactionResource($t));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/transactions/{id}",
        summary: "Delete a transaction",
        tags: ["Shop Admin: Transactions"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-transactions-delete",
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Transaction not found"),
        ]
    )]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->transactionRepository->deleteTransaction($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
