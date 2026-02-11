<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Shop\Models\ProductTag;

class ProductTagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'پرفروش', 'slug' => 'best-seller', 'color' => '#22c55e'],
            ['name' => 'جدید', 'slug' => 'new', 'color' => '#3b82f6'],
            ['name' => 'تخفیف دار', 'slug' => 'on-sale', 'color' => '#ef4444'],
            ['name' => 'ارگانیک', 'slug' => 'organic', 'color' => '#10b981'],
            ['name' => 'بدون گلوتن', 'slug' => 'gluten-free', 'color' => '#f59e0b'],
            ['name' => 'محلی', 'slug' => 'local', 'color' => '#8b5cf6'],
        ];

        foreach ($tags as $tag) {
            ProductTag::firstOrCreate(
                ['slug' => $tag['slug']],
                $tag
            );
        }

        echo "Product Tags: " . ProductTag::count() . "\n";
    }
}
