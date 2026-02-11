<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function getAllOrders(Request $request): LengthAwarePaginator;

    public function getOrderById(string $uuid): ?Order;

    public function getOrFailOrderById(string $uuid): Order;

    public function createOrder(array $orderData): Order;

    public function updateOrder(string $uuid, array $orderData): Order;

    public function deleteOrder(string $uuid): void;
}
