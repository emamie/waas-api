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
        $query = Product::query()->with(['category', 'unit', 'variants', 'modifiers', 'tags']);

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
        return Product::with(['category', 'unit', 'variants', 'modifiers', 'tags'])->find($uuid);
    }

    public function getOrFailProductById(string $uuid): Product
    {
        return Product::with(['category', 'unit', 'variants', 'modifiers', 'tags'])->findOrFail($uuid);
    }

    public function createProduct(array $data): Product
    {
        DB::beginTransaction();

        try {
            $modifiers = $data['modifiers'] ?? null;
            $variants = $data['variants'] ?? null;
            $tag_ids = $data['tag_ids'] ?? null;
            unset($data['modifiers'], $data['variants'], $data['tag_ids']);

            $product = Product::create($data);

            if (is_array($variants) && !empty($variants)) {
                foreach ($variants as $variant) {
                    $product->variants()->create([
                        'name' => $variant['name'] ?? 'پیش‌فرض',
                        'price' => $variant['price'] ?? 0,
                        'stock_quantity' => $variant['stock_quantity'] ?? 0,
                        'sku' => $variant['sku'] ?? null,
                    ]);
                }
            }

            if (is_array($modifiers) && !empty($modifiers)) {
                $syncData = [];
                foreach ($modifiers as $index => $modifier) {
                    $modifierId = is_array($modifier) ? ($modifier['id'] ?? $modifier) : $modifier;
                    $syncData[$modifierId] = [
                        'is_required' => $modifier['is_required'] ?? false,
                        'sort_order' => $modifier['sort_order'] ?? $index,
                    ];
                }
                $product->modifiers()->sync($syncData);
            }

            if (is_array($tag_ids) && !empty($tag_ids)) {
                $product->tags()->sync($tag_ids);
            }

            DB::commit();
            return $product->fresh(['category', 'unit', 'variants', 'modifiers', 'tags']);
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
            $variants = $data['variants'] ?? null;
            $tag_ids = $data['tag_ids'] ?? null;
            unset($data['modifiers'], $data['variants'], $data['tag_ids']);

            $product->update($data);

            if (is_array($variants)) {
                $product->variants()->delete();
                foreach ($variants as $variant) {
                    $product->variants()->create([
                        'name' => $variant['name'] ?? 'پیش‌فرض',
                        'price' => $variant['price'] ?? 0,
                        'stock_quantity' => $variant['stock_quantity'] ?? 0,
                        'sku' => $variant['sku'] ?? null,
                    ]);
                }
            }

            if (is_array($modifiers)) {
                $syncData = [];
                foreach ($modifiers as $index => $modifier) {
                    $modifierId = is_array($modifier) ? ($modifier['id'] ?? $modifier) : $modifier;
                    $syncData[$modifierId] = [
                        'is_required' => $modifier['is_required'] ?? false,
                        'sort_order' => $modifier['sort_order'] ?? $index,
                    ];
                }
                $product->modifiers()->sync($syncData);
            }

            if (is_array($tag_ids)) {
                $product->tags()->sync($tag_ids);
            }

            DB::commit();
            return $product->fresh(['category', 'unit', 'variants', 'modifiers', 'tags']);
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
