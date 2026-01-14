<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PaymentRepositoryInterface
{
    /**
     * Get all payments paginated
     */
    public function getAllPayments(Request $request): LengthAwarePaginator;

    /**
     * Get payment by ID
     */
    public function getPaymentById(string $uuid): ?Payment;

    /**
     * Get payment by ID or fail
     */
    public function getOrFailPaymentById(string $uuid): Payment;

    /**
     * Create a new payment
     */
    public function createPayment(array $paymentData): Payment;

    /**
     * Update payment
     */
    public function updatePayment(string $uuid, array $paymentData): Payment;

    /**
     * Delete payment (soft delete)
     */
    public function deletePayment(string $uuid): void;

    /**
     * Get payments by UUIDs
     */
    public function getPaymentsByUuids(array $uuids): Collection;

    /**
     * Get payments by subscription ID
     */
    public function getPaymentsBySubscriptionId(string $subscriptionId): Collection;

    /**
     * Get payments by customer ID
     */
    public function getPaymentsByCustomerId(string $customerId): Collection;
}
