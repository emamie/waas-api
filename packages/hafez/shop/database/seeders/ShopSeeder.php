<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    /**
     * Run the shop package seeders in correct order.
     */
    public function run(): void
    {
        $this->call([
            UnitSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            ProductTagSeeder::class,
            CustomerTagSeeder::class,
            CustomerSeeder::class,
            ProductSeeder::class,
            ModifierSeeder::class,
            DiscountSeeder::class,
            RoleSeeder::class,
            StaffSeeder::class,
        ]);

        echo "\nShop seeding completed successfully.\n";
    }
}
