<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Transaction;
use Hafez\Shop\Repositories\Contracts\TransactionRepositoryInterface;
use Hafez\Shop\Enums\TransactionStatusEnum;
use Hafez\Shop\Enums\PaymentMethodEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function getAllTransactions(Request $request): LengthAwarePaginator
    {
        $query = Transaction::query()->with('order');

        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }
        if ($request->filled('status')) {
            $status = TransactionStatusEnum::coerce($request->status);
            if ($status) {
                $query->where('status', $status->value);
            }
        }
        if ($request->filled('payment_method')) {
            $pm = PaymentMethodEnum::coerce($request->payment_method);
            if ($pm) {
                $query->where('payment_method', $pm->value);
            }
        }

        $query->orderBy($request->get('sort_by', 'created_at'), $request->get('sort_order', 'desc'));
        return $query->paginate($request->get('per_page', 15));
    }

    public function getTransactionById(string $uuid): ?Transaction
    {
        return Transaction::with('order')->find($uuid);
    }

    public function getOrFailTransactionById(string $uuid): Transaction
    {
        return Transaction::with('order')->findOrFail($uuid);
    }

    public function createTransaction(array $data): Transaction
    {
        DB::beginTransaction();
        try {
            $t = Transaction::create($data);
            DB::commit();
            return $t->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateTransaction(string $uuid, array $data): Transaction
    {
        $t = $this->getOrFailTransactionById($uuid);
        $t->update($data);
        return $t->fresh();
    }

    public function deleteTransaction(string $uuid): void
    {
        $this->getOrFailTransactionById($uuid)->delete();
    }
}
