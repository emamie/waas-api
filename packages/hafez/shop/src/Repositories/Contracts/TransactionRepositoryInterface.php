<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TransactionRepositoryInterface
{
    public function getAllTransactions(Request $request): LengthAwarePaginator;

    public function getTransactionById(string $uuid): ?Transaction;

    public function getOrFailTransactionById(string $uuid): Transaction;

    public function createTransaction(array $data): Transaction;

    public function updateTransaction(string $uuid, array $data): Transaction;

    public function deleteTransaction(string $uuid): void;
}
