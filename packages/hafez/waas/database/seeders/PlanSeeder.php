<?php

namespace Hafez\Waas\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Waas\Models\Plan;
use Hafez\Waas\Enums\PlanStatusEnum;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $count = Plan::count();
        echo "Plans: {$count}\n";

        if ($count === 0) {
            $this->createPlans();
            echo "Plan seeder completed successfully.\n";
        } else {
            echo "Plans already exist. Skipping seeder.\n";
        }
    }

    /**
     * Create sample plans
     */
    private function createPlans(): void
    {
        $plans = [
            [
                'title' => 'پلن پایه',
                'description' => 'پلن پایه برای شروع کار با امکانات محدود',
                'plan_name' => 'basic-plan',
                'plan_logo' => '/uploads/plans/basic-logo.png',
                'price_30_days' => 100000,
                'price_90_days' => 270000,
                'price_180_days' => 500000,
                'price_365_days' => 900000,
                'status' => PlanStatusEnum::Active,
            ],
            [
                'title' => 'پلن استاندارد',
                'description' => 'پلن استاندارد با امکانات متوسط',
                'plan_name' => 'standard-plan',
                'plan_logo' => '/uploads/plans/standard-logo.png',
                'price_30_days' => 200000,
                'price_90_days' => 540000,
                'price_180_days' => 1000000,
                'price_365_days' => 1800000,
                'status' => PlanStatusEnum::Active,
            ],
            [
                'title' => 'پلن حرفه‌ای',
                'description' => 'پلن حرفه‌ای با تمام امکانات',
                'plan_name' => 'professional-plan',
                'plan_logo' => '/uploads/plans/professional-logo.png',
                'price_30_days' => 400000,
                'price_90_days' => 1080000,
                'price_180_days' => 2000000,
                'price_365_days' => 3600000,
                'status' => PlanStatusEnum::Active,
            ],
            [
                'title' => 'پلن سازمانی',
                'description' => 'پلن سازمانی با پشتیبانی اختصاصی',
                'plan_name' => 'enterprise-plan',
                'plan_logo' => '/uploads/plans/enterprise-logo.png',
                'price_30_days' => 800000,
                'price_90_days' => 2160000,
                'price_180_days' => 4000000,
                'price_365_days' => 7200000,
                'status' => PlanStatusEnum::Active,
            ],
            [
                'title' => 'پلن تست',
                'description' => 'پلن تستی برای آزمایش',
                'plan_name' => 'test-plan',
                'plan_logo' => '/uploads/plans/test-logo.png',
                'price_30_days' => 50000,
                'price_90_days' => 135000,
                'price_180_days' => 250000,
                'price_365_days' => 450000,
                'status' => PlanStatusEnum::InActive,
            ],
        ];

        foreach ($plans as $planData) {
            $plan = Plan::create($planData);
            echo "Created plan: {$plan->plan_name} ({$plan->title})\n";
        }
    }
}
