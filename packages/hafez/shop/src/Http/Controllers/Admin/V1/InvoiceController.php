<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\InvoiceRepositoryInterface;
use Hafez\Shop\Http\Resources\InvoiceResource;
use Hafez\Shop\Http\Requests\StoreInvoiceRequest;
use Hafez\Shop\Http\Requests\UpdateInvoiceRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopInvoice",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid"),
        new OA\Property(property: "invoice_number", type: "string"),
        new OA\Property(property: "order_id", type: "string", format: "uuid"),
        new OA\Property(property: "status", type: "string"),
        new OA\Property(property: "status_title", type: "string"),
        new OA\Property(property: "due_date", type: "string", format: "date", nullable: true),
        new OA\Property(property: "issued_at", type: "string", format: "date-time"),
        new OA\Property(property: "paid_at", type: "string", format: "date-time", nullable: true),
        new OA\Property(property: "notes", type: "string", nullable: true),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class InvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $invoiceRepository
    ) {}

    #[OA\Get(
        path: "/api/shop/admin/v1/invoices",
        summary: "Get a paginated list of invoices",
        tags: ["Shop Admin: Invoices"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-invoices-list",
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function list(Request $request): JsonResponse
    {
        try {
            $invoices = $this->invoiceRepository->getAllInvoices($request);
            return ApiResponseClass::sendResponse([
                'invoices' => InvoiceResource::collection($invoices->items()),
                'pagination' => [
                    'current_page' => $invoices->currentPage(),
                    'per_page' => $invoices->perPage(),
                    'total' => $invoices->total(),
                    'last_page' => $invoices->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/invoices/{id}",
        summary: "Get details of a single invoice",
        tags: ["Shop Admin: Invoices"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-invoices-single",
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Invoice not found"),
        ]
    )]
    public function single(string $id): JsonResponse
    {
        try {
            $inv = $this->invoiceRepository->getOrFailInvoiceById($id);
            return ApiResponseClass::sendResponse(new InvoiceResource($inv));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/invoices",
        summary: "Create a new invoice",
        tags: ["Shop Admin: Invoices"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-invoices-create",
        responses: [
            new OA\Response(response: 200, description: "Invoice created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        try {
            $inv = $this->invoiceRepository->createInvoice($request->validated());
            return ApiResponseClass::sendResponse(new InvoiceResource($inv));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/invoices/{id}",
        summary: "Update an existing invoice",
        tags: ["Shop Admin: Invoices"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-invoices-update",
        responses: [
            new OA\Response(response: 200, description: "Invoice updated successfully"),
            new OA\Response(response: 404, description: "Invoice not found"),
        ]
    )]
    public function update(UpdateInvoiceRequest $request, string $id): JsonResponse
    {
        try {
            $inv = $this->invoiceRepository->updateInvoice($id, $request->validated());
            return ApiResponseClass::sendResponse(new InvoiceResource($inv));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/invoices/{id}",
        summary: "Delete an invoice",
        tags: ["Shop Admin: Invoices"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-invoices-delete",
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Invoice not found"),
        ]
    )]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->invoiceRepository->deleteInvoice($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
