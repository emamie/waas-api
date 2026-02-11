<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Payment;
use Hafez\Waas\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function getAllPayments(Request $request): LengthAwarePaginator
    {
        $query = Payment::query();
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        return $query->paginate($request->get('per_page', 15));
    }

    public function getOrFailPaymentById(string $uuid): Payment
    {
        return Payment::findOrFail($uuid);
    }

    public function createPayment(array $data): Payment
    {
        return Payment::create($data);
    }

    public function updatePayment(string $uuid, array $data): Payment
    {
        $payment = $this->getOrFailPaymentById($uuid);
        $payment->update($data);
        return $payment->fresh();
    }

    public function deletePayment(string $uuid): void
    {
        $this->getOrFailPaymentById($uuid)->delete();
    }
}
