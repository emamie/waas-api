<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\OrderRepositoryInterface;
use Hafez\Shop\Http\Resources\OrderResource;
use Hafez\Shop\Http\Requests\StoreOrderRequest;
use Hafez\Shop\Http\Requests\UpdateOrderRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: "ShopOrder", type: "object", properties: [
    new OA\Property(property: "id", type: "string", format: "uuid"),
    new OA\Property(property: "order_number", type: "string"),
    new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true),
    new OA\Property(property: "staff_id", type: "string", format: "uuid", nullable: true),
    new OA\Property(property: "status", type: "string"),
    new OA\Property(property: "fulfillment_type", type: "string"),
    new OA\Property(property: "total_amount", type: "number"),
    new OA\Property(property: "payment_status", type: "string"),
])]
class OrderController extends Controller
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository
    ) {}

    #[OA\Get(path: "/api/shop/admin/v1/orders", summary: "List orders", tags: ["Shop Admin: Orders"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success")])]
    public function list(Request $request): JsonResponse
    {
        try {
            $orders = $this->orderRepository->getAllOrders($request);
            return ApiResponseClass::sendResponse([
                'orders' => OrderResource::collection($orders->items()),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                    'last_page' => $orders->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(path: "/api/shop/admin/v1/orders/{id}", summary: "Get single order", tags: ["Shop Admin: Orders"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 404, description: "Not found")])]
    public function single(string $id): JsonResponse
    {
        try {
            $order = $this->orderRepository->getOrFailOrderById($id);
            return ApiResponseClass::sendResponse(new OrderResource($order));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(path: "/api/shop/admin/v1/orders", summary: "Create order", tags: ["Shop Admin: Orders"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 422, description: "Validation error")])]
    public function store(StoreOrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orderRepository->createOrder($request->validated());
            return ApiResponseClass::sendResponse(new OrderResource($order));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(path: "/api/shop/admin/v1/orders/{id}", summary: "Update order", tags: ["Shop Admin: Orders"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 404, description: "Not found")])]
    public function update(UpdateOrderRequest $request, string $id): JsonResponse
    {
        try {
            $order = $this->orderRepository->updateOrder($id, $request->validated());
            return ApiResponseClass::sendResponse(new OrderResource($order));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(path: "/api/shop/admin/v1/orders/{id}", summary: "Delete order", tags: ["Shop Admin: Orders"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Deleted"), new OA\Response(response: 404, description: "Not found")])]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->orderRepository->deleteOrder($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
