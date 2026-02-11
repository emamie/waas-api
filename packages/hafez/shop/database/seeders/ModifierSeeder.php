<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Shop\Models\Modifier;
use Hafez\Shop\Enums\ModifierTypeEnum;

class ModifierSeeder extends Seeder
{
    public function run(): void
    {
        $modifiers = [
            ['name' => 'شکر اضافه', 'display_name' => 'شکر', 'type' => ModifierTypeEnum::Addon, 'price' => 0, 'sort_order' => 1],
            ['name' => 'شیر اضافه', 'display_name' => 'شیر', 'type' => ModifierTypeEnum::Addon, 'price' => 5000, 'sort_order' => 2],
            ['name' => 'خامه اضافه', 'display_name' => 'خامه', 'type' => ModifierTypeEnum::Addon, 'price' => 15000, 'sort_order' => 3],
            ['name' => 'شات اضافه', 'display_name' => 'شات اسپرسو', 'type' => ModifierTypeEnum::Addon, 'price' => 10000, 'sort_order' => 4],
            ['name' => 'اندازه بزرگ', 'display_name' => 'بزرگ', 'type' => ModifierTypeEnum::Optional, 'price' => 8000, 'sort_order' => 5],
            ['name' => 'اندازه کوچک', 'display_name' => 'کوچک', 'type' => ModifierTypeEnum::Optional, 'price' => -5000, 'sort_order' => 6],
        ];

        foreach ($modifiers as $modifier) {
            Modifier::firstOrCreate(
                ['name' => $modifier['name']],
                array_merge($modifier, ['is_active' => true])
            );
        }

        echo "Modifiers: " . Modifier::count() . "\n";
    }
}
