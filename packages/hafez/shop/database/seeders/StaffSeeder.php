<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Shop\Models\Staff;
use Hafez\Shop\Models\Role;
use Hafez\Shop\Enums\StaffStatusEnum;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::all();
        if ($roles->isEmpty()) {
            echo "Please run RoleSeeder first.\n";
            return;
        }

        $managerRole = $roles->firstWhere('name', 'manager') ?? $roles->first();
        $cashierRole = $roles->firstWhere('name', 'cashier') ?? $roles->first();
        $staffRole = $roles->firstWhere('name', 'staff') ?? $roles->first();

        $staffMembers = [
            [
                'first_name' => 'علی',
                'last_name' => 'محمدی',
                'email' => 'ali.mohammadi@shop.local',
                'phone' => '09121234567',
                'role_id' => $managerRole->id,
                'hourly_rate' => 150000,
                'status' => StaffStatusEnum::Active,
                'hire_date' => now()->subYears(2),
                'employee_id' => 'EMP001',
            ],
            [
                'first_name' => 'مریم',
                'last_name' => 'احمدی',
                'email' => 'maryam.ahmadi@shop.local',
                'phone' => '09129876543',
                'role_id' => $cashierRole->id,
                'hourly_rate' => 120000,
                'status' => StaffStatusEnum::Active,
                'hire_date' => now()->subYear(),
                'employee_id' => 'EMP002',
            ],
            [
                'first_name' => 'رضا',
                'last_name' => 'کریمی',
                'email' => 'reza.karimi@shop.local',
                'phone' => '09131112222',
                'role_id' => $staffRole->id,
                'hourly_rate' => 100000,
                'status' => StaffStatusEnum::Active,
                'hire_date' => now()->subMonths(6),
                'employee_id' => 'EMP003',
            ],
        ];

        foreach ($staffMembers as $staffData) {
            Staff::firstOrCreate(
                ['email' => $staffData['email']],
                $staffData
            );
        }

        echo "Staff: " . Staff::count() . "\n";
    }
}
