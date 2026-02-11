<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Shop\Models\Product;
use Hafez\Shop\Models\ProductVariant;
use Hafez\Shop\Models\Category;
use Hafez\Shop\Models\Unit;
use Hafez\Shop\Models\ProductTag;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $units = Unit::all();
        $productTags = ProductTag::all();

        if ($categories->isEmpty() || $units->isEmpty()) {
            echo "Please run UnitSeeder and CategorySeeder first.\n";
            return;
        }

        $products = [
            ['name' => 'نان سنگک', 'sku' => 'BREAD-001', 'tax_rate' => 0],
            ['name' => 'شیر تازه', 'sku' => 'DAIRY-001', 'tax_rate' => 9],
            ['name' => 'پنیر سفید', 'sku' => 'DAIRY-002', 'tax_rate' => 9],
            ['name' => 'ماست سنتی', 'sku' => 'DAIRY-003', 'tax_rate' => 9],
            ['name' => 'آب پرتقال', 'sku' => 'BEV-001', 'tax_rate' => 9],
            ['name' => 'دوغ', 'sku' => 'BEV-002', 'tax_rate' => 9],
            ['name' => 'چای', 'sku' => 'BEV-003', 'tax_rate' => 9],
            ['name' => 'قهوه', 'sku' => 'BEV-004', 'tax_rate' => 9],
            ['name' => 'سیب', 'sku' => 'FRUIT-001', 'tax_rate' => 0],
            ['name' => 'پرتقال', 'sku' => 'FRUIT-002', 'tax_rate' => 0],
            ['name' => 'گوجه فرنگی', 'sku' => 'VEG-001', 'tax_rate' => 0],
            ['name' => 'خیار', 'sku' => 'VEG-002', 'tax_rate' => 0],
            ['name' => 'برنج', 'sku' => 'ING-001', 'tax_rate' => 0],
            ['name' => 'روغن', 'sku' => 'ING-002', 'tax_rate' => 9],
            ['name' => 'قند', 'sku' => 'ING-003', 'tax_rate' => 9],
        ];

        foreach ($products as $index => $productData) {
            $product = Product::firstOrCreate(
                ['sku' => $productData['sku']],
                [
                    'name' => $productData['name'],
                    'description' => 'محصول ' . $productData['name'],
                    'category_id' => $categories->random()->id,
                    'unit_id' => $units->random()->id,
                    'tax_rate' => $productData['tax_rate'],
                    'track_inventory' => true,
                ]
            );

            if ($product->variants()->count() === 0) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'name' => 'پیش‌فرض',
                    'price' => rand(5000, 150000),
                    'stock_quantity' => rand(10, 200),
                    'sku' => $product->sku . '-V1',
                ]);
            }

            if ($productTags->isNotEmpty() && $product->tags()->count() === 0) {
                $tags = $productTags->random(min(2, $productTags->count()));
                $product->tags()->attach($tags->pluck('id'));
            }
        }

        echo "Products: " . Product::count() . ", Variants: " . ProductVariant::count() . "\n";
    }
}
