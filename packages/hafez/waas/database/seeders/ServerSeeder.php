<?php

namespace Hafez\Waas\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Waas\Models\Server;
use Hafez\Waas\Enums\ServerStatusEnum;
use Hafez\Waas\Enums\DatacenterEnum;

class ServerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $count = Server::count();
        echo "Servers: {$count}\n";

        if ($count === 0) {
            $this->createServers();
            echo "Server seeder completed successfully.\n";
        } else {
            echo "Servers already exist. Skipping seeder.\n";
        }
    }

    /**
     * Create sample servers
     */
    private function createServers(): void
    {
        $servers = [
            [
                'title' => 'سرور اصلی تهران',
                'description' => 'سرور اصلی دیتاسنتر تهران 1',
                'server_name' => 'server-tehran-01',
                'ip_address' => '192.168.1.100',
                'datacenter' => DatacenterEnum::Tehran1,
                'connection_key' => null,
                'upload_file' => null,
                'status' => ServerStatusEnum::Active,
            ],
            [
                'title' => 'سرور پشتیبان تهران',
                'description' => 'سرور پشتیبان دیتاسنتر تهران 1',
                'server_name' => 'server-tehran-02',
                'ip_address' => '192.168.1.101',
                'datacenter' => DatacenterEnum::Tehran1,
                'connection_key' => null,
                'upload_file' => null,
                'status' => ServerStatusEnum::Active,
            ],
            [
                'title' => 'سرور اصلی اصفهان',
                'description' => 'سرور اصلی دیتاسنتر اصفهان',
                'server_name' => 'server-isfahan-01',
                'ip_address' => '192.168.2.100',
                'datacenter' => DatacenterEnum::Isfahan,
                'connection_key' => null,
                'upload_file' => null,
                'status' => ServerStatusEnum::Active,
            ],
            [
                'title' => 'سرور اصلی مشهد',
                'description' => 'سرور اصلی دیتاسنتر مشهد',
                'server_name' => 'server-mashhad-01',
                'ip_address' => '192.168.3.100',
                'datacenter' => DatacenterEnum::Mashhad,
                'connection_key' => null,
                'upload_file' => null,
                'status' => ServerStatusEnum::Active,
            ],
            [
                'title' => 'سرور اصلی شیراز',
                'description' => 'سرور اصلی دیتاسنتر شیراز',
                'server_name' => 'server-shiraz-01',
                'ip_address' => '192.168.4.100',
                'datacenter' => DatacenterEnum::Shiraz,
                'connection_key' => null,
                'upload_file' => null,
                'status' => ServerStatusEnum::Active,
            ],
            [
                'title' => 'سرور تست تهران 2',
                'description' => 'سرور تستی دیتاسنتر تهران 2',
                'server_name' => 'server-tehran2-test',
                'ip_address' => '192.168.5.100',
                'datacenter' => DatacenterEnum::Tehran2,
                'connection_key' => null,
                'upload_file' => null,
                'status' => ServerStatusEnum::InActive,
            ],
            [
                'title' => 'سرور توسعه',
                'description' => 'سرور محیط توسعه',
                'server_name' => 'server-dev-01',
                'ip_address' => '192.168.10.100',
                'datacenter' => DatacenterEnum::Other,
                'connection_key' => null,
                'upload_file' => null,
                'status' => ServerStatusEnum::Active,
            ],
            [
                'title' => 'سرور استیجینگ',
                'description' => 'سرور محیط استیجینگ',
                'server_name' => 'server-staging-01',
                'ip_address' => '192.168.10.101',
                'datacenter' => DatacenterEnum::Other,
                'connection_key' => null,
                'upload_file' => null,
                'status' => ServerStatusEnum::Active,
            ],
        ];

        foreach ($servers as $serverData) {
            $server = Server::create($serverData);
            echo "Created server: {$server->server_name} ({$server->title})\n";
        }
    }
}
