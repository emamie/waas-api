<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Invoice;
use Hafez\Shop\Repositories\Contracts\InvoiceRepositoryInterface;
use Hafez\Shop\Enums\InvoiceStatusEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function getAllInvoices(Request $request): LengthAwarePaginator
    {
        $query = Invoice::query()->with('order');

        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }
        if ($request->filled('status')) {
            $status = InvoiceStatusEnum::coerce($request->status);
            if ($status) {
                $query->where('status', $status->value);
            }
        }

        $query->orderBy($request->get('sort_by', 'created_at'), $request->get('sort_order', 'desc'));
        return $query->paginate($request->get('per_page', 15));
    }

    public function getInvoiceById(string $uuid): ?Invoice
    {
        return Invoice::with('order')->find($uuid);
    }

    public function getOrFailInvoiceById(string $uuid): Invoice
    {
        return Invoice::with('order')->findOrFail($uuid);
    }

    public function createInvoice(array $data): Invoice
    {
        DB::beginTransaction();
        try {
            $inv = Invoice::create($data);
            DB::commit();
            return $inv->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateInvoice(string $uuid, array $data): Invoice
    {
        $inv = $this->getOrFailInvoiceById($uuid);
        $inv->update($data);
        return $inv->fresh();
    }

    public function deleteInvoice(string $uuid): void
    {
        $this->getOrFailInvoiceById($uuid)->delete();
    }
}
