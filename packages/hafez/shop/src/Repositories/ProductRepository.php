<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Product;
use Hafez\Shop\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class ProductRepository implements ProductRepositoryInterface
{
    public function getAllProducts(Request $request): LengthAwarePaginator
    {
        $query = Product::query()->with(['category', 'unit', 'modifiers']);

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'ILIKE', '%' . $term . '%')
                    ->orWhere('sku', 'ILIKE', '%' . $term . '%')
                    ->orWhere('description', 'ILIKE', '%' . $term . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($request->get('per_page', 15));
    }

    public function getProductById(string $uuid): ?Product
    {
        return Product::with(['category', 'unit', 'modifiers'])->find($uuid);
    }

    public function getOrFailProductById(string $uuid): Product
    {
        return Product::with(['category', 'unit', 'modifiers'])->findOrFail($uuid);
    }

    public function createProduct(array $data): Product
    {
        DB::beginTransaction();

        try {
            $modifiers = $data['modifiers'] ?? null;
            unset($data['modifiers']);

            $product = Product::create($data);

            if (is_array($modifiers) && !empty($modifiers)) {
                $syncData = [];
                foreach ($modifiers as $index => $modifier) {
                    $modifierId = is_array($modifier) ? ($modifier['id'] ?? $modifier) : $modifier;
                    $syncData[$modifierId] = [
                        'is_required' => is_array($modifier) ? ($modifier['is_required'] ?? false) : false,
                        'sort_order' => is_array($modifier) ? ($modifier['sort_order'] ?? $index) : $index,
                    ];
                }
                $product->modifiers()->sync($syncData);
            }

            DB::commit();
            return $product->fresh(['category', 'unit', 'modifiers']);
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateProduct(string $uuid, array $data): Product
    {
        DB::beginTransaction();

        try {
            $product = $this->getOrFailProductById($uuid);

            $modifiers = $data['modifiers'] ?? null;
            unset($data['modifiers']);

            $product->update($data);

            if (is_array($modifiers)) {
                $syncData = [];
                foreach ($modifiers as $index => $modifier) {
                    $modifierId = is_array($modifier) ? ($modifier['id'] ?? $modifier) : $modifier;
                    $syncData[$modifierId] = [
                        'is_required' => is_array($modifier) ? ($modifier['is_required'] ?? false) : false,
                        'sort_order' => is_array($modifier) ? ($modifier['sort_order'] ?? $index) : $index,
                    ];
                }
                $product->modifiers()->sync($syncData);
            }

            DB::commit();
            return $product->fresh(['category', 'unit', 'modifiers']);
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteProduct(string $uuid): void
    {
        $product = $this->getOrFailProductById($uuid);
        $product->delete();
    }
}
