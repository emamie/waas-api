<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Shop\Models\Unit;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['name' => 'عدد', 'symbol' => 'عدد', 'precision' => 0],
            ['name' => 'کیلوگرم', 'symbol' => 'kg', 'precision' => 2],
            ['name' => 'گرم', 'symbol' => 'g', 'precision' => 0],
            ['name' => 'لیتر', 'symbol' => 'L', 'precision' => 2],
            ['name' => 'متر', 'symbol' => 'm', 'precision' => 2],
            ['name' => 'بسته', 'symbol' => 'بسته', 'precision' => 0],
            ['name' => 'جعبه', 'symbol' => 'جعبه', 'precision' => 0],
            ['name' => 'کارتن', 'symbol' => 'کارتن', 'precision' => 0],
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(
                ['name' => $unit['name']],
                $unit
            );
        }

        echo "Units: " . Unit::count() . "\n";
    }
}
