<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Payment;
use Hafez\Waas\Repositories\Contracts\PaymentRepositoryInterface;
use Hafez\Waas\Enums\PaymentMethodEnum;
use Hafez\Waas\Enums\PaymentStatusEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class PaymentRepository implements PaymentRepositoryInterface
{
    /**
     * Get all payments paginated
     */
    public function getAllPayments(Request $request): LengthAwarePaginator
    {
        $query = Payment::with(['subscription', 'customer']);

        // Apply filters
        if ($request->filled('subscription_id')) {
            $query->where('subscription_id', $request->subscription_id);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('payment_method')) {
            $paymentMethodValue = (int) $request->payment_method;
            $paymentMethod = PaymentMethodEnum::coerce($paymentMethodValue);
            if ($paymentMethod) {
                $query->where('payment_method', $paymentMethod->value);
            }
        }

        if ($request->filled('status')) {
            $statusValue = (int) $request->status;
            $status = PaymentStatusEnum::coerce($statusValue);
            if ($status) {
                $query->where('status', $status->value);
            }
        }

        if ($request->filled('transaction_ref')) {
            $query->where('transaction_ref', 'ILIKE', '%' . $request->transaction_ref . '%');
        }

        if ($request->filled('min_amount')) {
            $query->where('amount', '>=', $request->min_amount);
        }

        if ($request->filled('max_amount')) {
            $query->where('amount', '<=', $request->max_amount);
        }

        if ($request->filled('paid_from')) {
            $query->where('paid_at', '>=', $request->paid_from);
        }

        if ($request->filled('paid_to')) {
            $query->where('paid_at', '<=', $request->paid_to);
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('transaction_ref', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('description', 'ILIKE', '%' . $searchTerm . '%');
                });
            }
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);

        return $query->paginate($perPage);
    }

    /**
     * Get payment by ID
     */
    public function getPaymentById(string $uuid): ?Payment
    {
        return Payment::with(['subscription', 'customer'])->find($uuid);
    }

    /**
     * Get payment by ID or fail
     */
    public function getOrFailPaymentById(string $uuid): Payment
    {
        return Payment::with(['subscription', 'customer'])->findOrFail($uuid);
    }

    /**
     * Create a new payment
     */
    public function createPayment(array $paymentData): Payment
    {
        DB::beginTransaction();

        try {
            $payment = Payment::create($paymentData);

            // Update subscription payment_status if payment is successful
            if (isset($paymentData['status']) && $paymentData['status'] == PaymentStatusEnum::Paid->value) {
                $subscription = $payment->subscription;
                if ($subscription) {
                    $subscription->update(['payment_status' => PaymentStatusEnum::Paid]);
                }
            }

            DB::commit();
            return $payment->fresh(['subscription', 'customer']);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update payment
     */
    public function updatePayment(string $uuid, array $paymentData): Payment
    {
        DB::beginTransaction();

        try {
            $payment = $this->getOrFailPaymentById($uuid);
            
            // If status is being updated to Paid, set paid_at if not already set
            if (isset($paymentData['status']) && $paymentData['status'] == PaymentStatusEnum::Paid->value) {
                if (empty($paymentData['paid_at']) && !$payment->paid_at) {
                    $paymentData['paid_at'] = now();
                }
                
                // Update subscription payment_status
                $subscription = $payment->subscription;
                if ($subscription) {
                    $subscription->update(['payment_status' => PaymentStatusEnum::Paid]);
                }
            }
            
            $payment->update($paymentData);

            DB::commit();
            return $payment->fresh(['subscription', 'customer']);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete payment (soft delete)
     */
    public function deletePayment(string $uuid): void
    {
        $payment = $this->getOrFailPaymentById($uuid);
        $payment->delete();
    }

    /**
     * Get payments by UUIDs
     */
    public function getPaymentsByUuids(array $uuids): Collection
    {
        return Payment::whereIn('id', $uuids)->get();
    }

    /**
     * Get payments by subscription ID
     */
    public function getPaymentsBySubscriptionId(string $subscriptionId): Collection
    {
        return Payment::where('subscription_id', $subscriptionId)->get();
    }

    /**
     * Get payments by customer ID
     */
    public function getPaymentsByCustomerId(string $customerId): Collection
    {
        return Payment::where('customer_id', $customerId)->get();
    }
}
