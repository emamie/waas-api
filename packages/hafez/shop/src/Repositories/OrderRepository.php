<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Order;
use Hafez\Shop\Repositories\Contracts\OrderRepositoryInterface;
use Hafez\Shop\Enums\OrderStatusEnum;
use Hafez\Shop\Enums\PaymentStatusEnum;
use Hafez\Shop\Enums\FulfillmentTypeEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderRepository implements OrderRepositoryInterface
{
    public function getAllOrders(Request $request): LengthAwarePaginator
    {
        $query = Order::query()->with(['customer', 'staff', 'orderItems']);

        if ($request->filled('status')) {
            $status = OrderStatusEnum::coerce($request->status);
            if ($status) {
                $query->where('status', $status->value);
            }
        }

        if ($request->filled('payment_status')) {
            $ps = PaymentStatusEnum::coerce($request->payment_status);
            if ($ps) {
                $query->where('payment_status', $ps->value);
            }
        }

        if ($request->filled('fulfillment_type')) {
            $ft = FulfillmentTypeEnum::coerce($request->fulfillment_type);
            if ($ft) {
                $query->where('fulfillment_type', $ft->value);
            }
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'ILIKE', '%' . $term . '%');
            });
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($request->get('per_page', 15));
    }

    public function getOrderById(string $uuid): ?Order
    {
        return Order::with(['customer', 'staff', 'orderItems', 'transactions', 'invoice'])->find($uuid);
    }

    public function getOrFailOrderById(string $uuid): Order
    {
        return Order::with(['customer', 'staff', 'orderItems', 'transactions', 'invoice'])->findOrFail($uuid);
    }

    public function createOrder(array $orderData): Order
    {
        DB::beginTransaction();
        try {
            $order = Order::create($orderData);
            if (!empty($orderData['items'])) {
                foreach ($orderData['items'] as $item) {
                    $order->orderItems()->create($item);
                }
            }
            DB::commit();
            return $order->fresh(['customer', 'staff', 'orderItems']);
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateOrder(string $uuid, array $orderData): Order
    {
        DB::beginTransaction();
        try {
            $order = $this->getOrFailOrderById($uuid);
            $items = $orderData['items'] ?? null;
            unset($orderData['items']);
            $order->update($orderData);
            if ($items !== null) {
                $order->orderItems()->delete();
                foreach ($items as $item) {
                    $order->orderItems()->create($item);
                }
            }
            DB::commit();
            return $order->fresh(['customer', 'staff', 'orderItems']);
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteOrder(string $uuid): void
    {
        $order = $this->getOrFailOrderById($uuid);
        $order->delete();
    }
}
