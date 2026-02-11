<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Shop\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'محلی', 'slug' => 'local', 'description' => 'محصولات محلی', 'sort_order' => 1],
            ['name' => 'خانگی', 'slug' => 'homemade', 'description' => 'محصولات خانگی', 'sort_order' => 2],
            ['name' => 'ارگانیک', 'slug' => 'organic', 'description' => 'محصولات ارگانیک', 'sort_order' => 3],
            ['name' => 'وارداتی', 'slug' => 'imported', 'description' => 'محصولات وارداتی', 'sort_order' => 4],
        ];

        foreach ($brands as $brand) {
            Brand::firstOrCreate(
                ['slug' => $brand['slug']],
                array_merge($brand, ['is_active' => true])
            );
        }

        echo "Brands: " . Brand::count() . "\n";
    }
}
