<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function getAllProducts(Request $request): LengthAwarePaginator;

    public function getProductById(string $uuid): ?Product;

    public function getOrFailProductById(string $uuid): Product;

    public function createProduct(array $data): Product;

    public function updateProduct(string $uuid, array $data): Product;

    public function deleteProduct(string $uuid): void;
}
