<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface PaymentRepositoryInterface
{
    public function getAllPayments(Request $request): LengthAwarePaginator;

    public function getOrFailPaymentById(string $uuid): Payment;

    public function createPayment(array $data): Payment;

    public function updatePayment(string $uuid, array $data): Payment;

    public function deletePayment(string $uuid): void;
}
