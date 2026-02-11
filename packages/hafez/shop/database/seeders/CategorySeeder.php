<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Shop\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'مواد غذایی', 'slug' => 'food', 'description' => 'محصولات غذایی', 'sort_order' => 1],
            ['name' => 'نوشیدنی', 'slug' => 'beverages', 'description' => 'انواع نوشیدنی', 'sort_order' => 2],
            ['name' => 'لبنیات', 'slug' => 'dairy', 'description' => 'محصولات لبنی', 'sort_order' => 3],
            ['name' => 'میوه و سبزی', 'slug' => 'fruits-vegetables', 'description' => 'میوه و سبزیجات تازه', 'sort_order' => 4],
            ['name' => 'خوراکی', 'slug' => 'snacks', 'description' => 'تنقلات و خوراکی', 'sort_order' => 5],
            ['name' => 'مواد اولیه', 'slug' => 'ingredients', 'description' => 'مواد اولیه آشپزخانه', 'sort_order' => 6],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        echo "Categories: " . Category::count() . "\n";
    }
}
