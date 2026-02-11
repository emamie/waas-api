<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface InvoiceRepositoryInterface
{
    public function getAllInvoices(Request $request): LengthAwarePaginator;

    public function getInvoiceById(string $uuid): ?Invoice;

    public function getOrFailInvoiceById(string $uuid): Invoice;

    public function createInvoice(array $data): Invoice;

    public function updateInvoice(string $uuid, array $data): Invoice;

    public function deleteInvoice(string $uuid): void;
}
