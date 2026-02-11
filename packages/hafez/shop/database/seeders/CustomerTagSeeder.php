<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Shop\Models\CustomerTag;

class CustomerTagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'VIP', 'slug' => 'vip', 'color' => '#eab308', 'description' => 'مشتریان ویژه'],
            ['name' => 'بازگشتی', 'slug' => 'returning', 'color' => '#3b82f6', 'description' => 'مشتریان ثابت'],
            ['name' => 'جدید', 'slug' => 'new', 'color' => '#22c55e', 'description' => 'مشتریان جدید'],
            ['name' => 'عمده', 'slug' => 'wholesale', 'color' => '#8b5cf6', 'description' => 'خریداران عمده'],
        ];

        foreach ($tags as $tag) {
            CustomerTag::firstOrCreate(
                ['slug' => $tag['slug']],
                $tag
            );
        }

        echo "Customer Tags: " . CustomerTag::count() . "\n";
    }
}
