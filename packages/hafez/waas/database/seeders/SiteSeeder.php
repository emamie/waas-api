<?php

namespace Hafez\Waas\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Waas\Models\Site;
use Hafez\Waas\Models\Customer;
use Hafez\Waas\Enums\SiteStatusEnum;

class SiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $count = Site::count();
        echo "Sites: {$count}\n";

        if ($count === 0) {
            $this->createSites();
            echo "Site seeder completed successfully.\n";
        } else {
            echo "Sites already exist. Skipping seeder.\n";
        }
    }

    /**
     * Create sample sites
     */
    private function createSites(): void
    {
        // Get some customers for sites
        $customers = Customer::limit(5)->get();
        
        if ($customers->isEmpty()) {
            echo "No customers found. Please run CustomerSeeder first.\n";
            return;
        }

        $sites = [
            [
                'title' => 'سایت اصلی',
                'description' => 'سایت اصلی مشتری',
                'site_title' => 'سایت من',
                'subdomain' => 'mysite',
                'domain' => 'example.com',
                'customer_id' => $customers->random()->id,
                'status' => SiteStatusEnum::Active,
            ],
            [
                'title' => 'سایت فروشگاهی',
                'description' => 'سایت فروشگاه آنلاین',
                'site_title' => 'فروشگاه من',
                'subdomain' => 'shop',
                'domain' => 'myshop.com',
                'customer_id' => $customers->random()->id,
                'status' => SiteStatusEnum::Active,
            ],
            [
                'title' => 'سایت شرکتی',
                'description' => 'سایت رسمی شرکت',
                'site_title' => 'شرکت ما',
                'subdomain' => 'company',
                'domain' => 'company.ir',
                'customer_id' => $customers->random()->id,
                'status' => SiteStatusEnum::UnderConstruction,
            ],
            [
                'title' => 'سایت خبری',
                'description' => 'پورتال خبری',
                'site_title' => 'خبرگزاری',
                'subdomain' => 'news',
                'domain' => 'news.ir',
                'customer_id' => $customers->random()->id,
                'status' => SiteStatusEnum::Active,
            ],
            [
                'title' => 'سایت آموزشی',
                'description' => 'پلتفرم آموزشی',
                'site_title' => 'آکادمی آنلاین',
                'subdomain' => 'academy',
                'domain' => 'academy.com',
                'customer_id' => $customers->random()->id,
                'status' => SiteStatusEnum::Suspended,
            ],
            [
                'title' => 'سایت شخصی',
                'description' => 'وبلاگ شخصی',
                'site_title' => 'وبلاگ من',
                'subdomain' => 'blog',
                'domain' => 'blog.example.com',
                'customer_id' => $customers->random()->id,
                'status' => SiteStatusEnum::Active,
            ],
            [
                'title' => 'سایت پورتفولیو',
                'description' => 'نمونه کارها',
                'site_title' => 'نمونه کارهای من',
                'subdomain' => 'portfolio',
                'domain' => 'portfolio.me',
                'customer_id' => $customers->random()->id,
                'status' => SiteStatusEnum::UnderConstruction,
            ],
            [
                'title' => 'سایت رستوران',
                'description' => 'سایت رستوران و منوی آنلاین',
                'site_title' => 'رستوران خوب',
                'subdomain' => 'restaurant',
                'domain' => 'restaurant.ir',
                'customer_id' => $customers->random()->id,
                'status' => SiteStatusEnum::Active,
            ],
        ];

        foreach ($sites as $siteData) {
            $site = Site::create($siteData);
            echo "Created site: {$site->site_title} ({$site->subdomain}.{$site->domain})\n";
        }
    }
}
