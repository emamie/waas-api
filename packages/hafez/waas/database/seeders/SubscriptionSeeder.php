<?php

namespace Hafez\Waas\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Waas\Models\Subscription;
use Hafez\Waas\Models\Customer;
use Hafez\Waas\Models\Plan;
use Hafez\Waas\Models\Site;
use Hafez\Waas\Enums\SubscriptionDurationEnum;
use Hafez\Waas\Enums\PaymentStatusEnum;
use Carbon\Carbon;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $count = Subscription::count();
        echo "Subscriptions: {$count}\n";

        if ($count === 0) {
            $this->createSubscriptions();
            echo "Subscription seeder completed successfully.\n";
        } else {
            echo "Subscriptions already exist. Skipping seeder.\n";
        }
    }

    /**
     * Create sample subscriptions
     */
    private function createSubscriptions(): void
    {
        // Get some customers, plans, and sites
        $customers = Customer::limit(5)->get();
        $plans = Plan::limit(3)->get();
        $sites = Site::limit(5)->get();
        
        if ($customers->isEmpty()) {
            echo "No customers found. Please run CustomerSeeder first.\n";
            return;
        }

        if ($plans->isEmpty()) {
            echo "No plans found. Please run PlanSeeder first.\n";
            return;
        }

        if ($sites->isEmpty()) {
            echo "No sites found. Please run SiteSeeder first.\n";
            return;
        }

        $subscriptions = [
            [
                'title' => 'اشتراک ماهانه',
                'description' => 'اشتراک 30 روزه',
                'customer_id' => $customers->random()->id,
                'plan_id' => $plans->random()->id,
                'duration_days' => SubscriptionDurationEnum::Days30,
                'site_id' => $sites->random()->id,
                'start_date' => Carbon::now()->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
                'amount' => 100000.00,
                'payment_status' => PaymentStatusEnum::Paid,
                'is_active' => true,
            ],
            [
                'title' => 'اشتراک سه ماهه',
                'description' => 'اشتراک 90 روزه',
                'customer_id' => $customers->random()->id,
                'plan_id' => $plans->random()->id,
                'duration_days' => SubscriptionDurationEnum::Days90,
                'site_id' => $sites->random()->id,
                'start_date' => Carbon::now()->subDays(10)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(80)->format('Y-m-d'),
                'amount' => 270000.00,
                'payment_status' => PaymentStatusEnum::Paid,
                'is_active' => true,
            ],
            [
                'title' => 'اشتراک شش ماهه',
                'description' => 'اشتراک 180 روزه',
                'customer_id' => $customers->random()->id,
                'plan_id' => $plans->random()->id,
                'duration_days' => SubscriptionDurationEnum::Days180,
                'site_id' => $sites->random()->id,
                'start_date' => Carbon::now()->subDays(30)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(150)->format('Y-m-d'),
                'amount' => 500000.00,
                'payment_status' => PaymentStatusEnum::Paid,
                'is_active' => true,
            ],
            [
                'title' => 'اشتراک سالانه',
                'description' => 'اشتراک 365 روزه',
                'customer_id' => $customers->random()->id,
                'plan_id' => $plans->random()->id,
                'duration_days' => SubscriptionDurationEnum::Days365,
                'site_id' => $sites->random()->id,
                'start_date' => Carbon::now()->subDays(60)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(305)->format('Y-m-d'),
                'amount' => 900000.00,
                'payment_status' => PaymentStatusEnum::Paid,
                'is_active' => true,
            ],
            [
                'title' => 'اشتراک در انتظار پرداخت',
                'description' => 'اشتراک جدید که هنوز پرداخت نشده',
                'customer_id' => $customers->random()->id,
                'plan_id' => $plans->random()->id,
                'duration_days' => SubscriptionDurationEnum::Days30,
                'site_id' => $sites->random()->id,
                'start_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(35)->format('Y-m-d'),
                'amount' => 100000.00,
                'payment_status' => PaymentStatusEnum::Pending,
                'is_active' => false,
            ],
            [
                'title' => 'اشتراک منقضی شده',
                'description' => 'اشتراکی که به پایان رسیده',
                'customer_id' => $customers->random()->id,
                'plan_id' => $plans->random()->id,
                'duration_days' => SubscriptionDurationEnum::Days30,
                'site_id' => $sites->random()->id,
                'start_date' => Carbon::now()->subDays(60)->format('Y-m-d'),
                'end_date' => Carbon::now()->subDays(30)->format('Y-m-d'),
                'amount' => 100000.00,
                'payment_status' => PaymentStatusEnum::Paid,
                'is_active' => false,
            ],
            [
                'title' => 'اشتراک ناموفق',
                'description' => 'اشتراکی که پرداخت آن ناموفق بوده',
                'customer_id' => $customers->random()->id,
                'plan_id' => $plans->random()->id,
                'duration_days' => SubscriptionDurationEnum::Days90,
                'site_id' => $sites->random()->id,
                'start_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(100)->format('Y-m-d'),
                'amount' => 270000.00,
                'payment_status' => PaymentStatusEnum::Failed,
                'is_active' => false,
            ],
        ];

        foreach ($subscriptions as $subscriptionData) {
            $subscription = Subscription::create($subscriptionData);
            
            // Update site's subscription_id
            if ($subscription->site_id) {
                $site = Site::find($subscription->site_id);
                if ($site) {
                    $site->update(['subscription_id' => $subscription->id]);
                }
            }
            
            echo "Created subscription: {$subscription->title} (Duration: {$subscription->duration_days} days)\n";
        }
    }
}
