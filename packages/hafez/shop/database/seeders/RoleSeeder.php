<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Shop\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'manager',
                'display_name' => 'مدیر',
                'description' => 'مدیر فروشگاه با دسترسی کامل',
                'permissions' => ['orders.*', 'products.*', 'customers.*', 'staff.*', 'reports.*'],
                'is_system' => true,
            ],
            [
                'name' => 'cashier',
                'display_name' => 'صندوقدار',
                'description' => 'صندوقدار با دسترسی به سفارشات',
                'permissions' => ['orders.create', 'orders.read', 'products.read', 'customers.read'],
                'is_system' => true,
            ],
            [
                'name' => 'staff',
                'display_name' => 'کارمند',
                'description' => 'کارمند با دسترسی محدود',
                'permissions' => ['orders.create', 'products.read'],
                'is_system' => false,
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                array_merge($role, ['is_active' => true])
            );
        }

        echo "Roles: " . Role::count() . "\n";
    }
}
