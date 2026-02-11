<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Shop\Models\Discount;
use Hafez\Shop\Models\Category;
use Hafez\Shop\Enums\DiscountTypeEnum;

class DiscountSeeder extends Seeder
{
    public function run(): void
    {
        $beverageCategory = Category::where('slug', 'beverages')->first();

        $discounts = [
            [
                'name' => 'تخفیف ده درصد',
                'description' => '۱۰ درصد تخفیف برای خرید بالای ۱۰۰ هزار تومان',
                'type' => DiscountTypeEnum::Percentage,
                'value' => 10,
                'min_purchase_amount' => 100000,
                'max_discount_amount' => 50000,
                'start_date' => now(),
                'end_date' => now()->addYear(),
                'applicable_to' => 'all',
                'usage_limit' => 100,
            ],
            [
                'name' => 'تخفیف ۵۰۰۰ تومانی',
                'description' => '۵ هزار تومان تخفیف برای خرید بالای ۵۰ هزار تومان',
                'type' => DiscountTypeEnum::Fixed,
                'value' => 5000,
                'min_purchase_amount' => 50000,
                'max_discount_amount' => null,
                'start_date' => now(),
                'end_date' => now()->addMonths(6),
                'applicable_to' => 'all',
                'usage_limit' => null,
            ],
            [
                'name' => 'تخفیف ویژه زمستان',
                'description' => '۱۵ درصد تخفیف برای نوشیدنی‌ها',
                'type' => DiscountTypeEnum::Percentage,
                'value' => 15,
                'min_purchase_amount' => 20000,
                'max_discount_amount' => 30000,
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'applicable_to' => 'categories',
                'applicable_items' => $beverageCategory ? [$beverageCategory->id] : null,
                'usage_limit' => 50,
            ],
        ];

        foreach ($discounts as $discount) {
            Discount::firstOrCreate(
                ['name' => $discount['name']],
                array_merge($discount, ['is_active' => true])
            );
        }

        echo "Discounts: " . Discount::count() . "\n";
    }
}
