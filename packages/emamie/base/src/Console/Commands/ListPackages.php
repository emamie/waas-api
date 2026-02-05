<?php

namespace Emamie\Base\Console\Commands;

use Illuminate\Console\Command;

class ListPackages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'package:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all configured packages and their domains';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $packageRoutingEnabled = config('packages.package_routing_enabled', true);
        $activePackage = config('packages.active_package');

        // Available packages
        $packages = [
            'trader' => 'emamie/trader',
            'waas' => 'hafez/waas',
            'shop' => 'hafez/shop',
        ];

        $this->info('Package Configuration');
        $this->line('');

        if ($packageRoutingEnabled) {
            $this->info('Package routing: ENABLED');
        } else {
            $this->warn('Package routing: DISABLED (all packages load)');
        }

        $this->line('');

        if ($activePackage) {
            $this->info("Active package: {$activePackage}");
        } else {
            $this->warn('Active package: NONE (all packages will load)');
        }

        $this->line('');
        $this->info('Available Packages:');
        $this->line('');

        $headers = ['Short Name', 'Package Name', 'Status', 'Serve Command'];
        $rows = [];

        foreach ($packages as $shortName => $fullPackageName) {
            $status = ($activePackage === $fullPackageName) ? '✓ Active' : '-';
            $serveCommand = "php artisan package:serve {$shortName}";

            $rows[] = [
                $shortName,
                $fullPackageName,
                $status,
                $serveCommand,
            ];
        }

        $this->table($headers, $rows);

        $this->line('');
        $this->info('To serve a package, run:');
        $this->line('  php artisan package:serve <package-short-name>');
        $this->line('');
        $this->info('To set active package, add to .env:');
        $this->line('  ACTIVE_PACKAGE=emamie/trader');
        $this->line('  ACTIVE_PACKAGE=hafez/waas');
        $this->line('  ACTIVE_PACKAGE=  (empty to load all packages)');
        $this->line('');
        $this->info('Note: Base package routes always load regardless of active package.');
        $this->line('');
        $this->info('Example:');
        $this->line('  php artisan package:serve trader');

        return Command::SUCCESS;
    }
}
