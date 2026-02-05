<?php

namespace Emamie\Base\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class PublishPackage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'package:publish 
                            {package : The package name (e.g., trader, waas, or full name like emamie/trader)}
                            {--config : Publish configuration files only}
                            {--migrations : Publish migrations only}
                            {--seed : Run seeders only}
                            {--migrate : Run migrations only}
                            {--force : Overwrite existing files}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Publish package assets (config, migrations) and run migrations and seeders';

    /**
     * Package mapping from short names to full names
     *
     * @var array
     */
    protected $packageMap = [
        'trader' => 'emamie/trader',
        'waas' => 'hafez/waas',
        'shop' => 'hafez/shop',
        'base' => 'emamie/base',
        'storage' => 'emamie/storage',
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $packageName = $this->argument('package');
        $fullPackageName = $this->resolvePackageName($packageName);

        if (!$fullPackageName) {
            $this->error("Package '{$packageName}' not found.");
            $this->displayAvailablePackages();
            return Command::FAILURE;
        }

        $this->info("Publishing package: {$fullPackageName}");
        $this->line('');

        $packageShortName = $this->getShortName($fullPackageName);
        $force = $this->option('force');

        // Determine what to do based on options
        $publishConfig = $this->option('config') || (!$this->option('migrations') && !$this->option('seed') && !$this->option('migrate'));
        $publishMigrations = $this->option('migrations') || (!$this->option('config') && !$this->option('seed') && !$this->option('migrate'));
        $runMigrations = $this->option('migrate') || (!$this->option('config') && !$this->option('migrations') && !$this->option('seed'));
        $runSeeders = $this->option('seed') || (!$this->option('config') && !$this->option('migrations') && !$this->option('migrate'));

        $success = true;

        // Publish configuration
        if ($publishConfig) {
            $this->info('📄 Publishing configuration files...');
            if ($this->publishConfig($packageShortName, $force)) {
                $this->info('✓ Configuration files published successfully.');
            } else {
                $this->warn('⚠ Configuration files may not exist or already published.');
                $success = false;
            }
            $this->line('');
        }

        // Publish migrations
        if ($publishMigrations) {
            $this->info('📦 Publishing migrations...');
            if ($this->publishMigrations($packageShortName, $force)) {
                $this->info('✓ Migrations published successfully.');
            } else {
                $this->warn('⚠ Migrations may not exist or already published.');
                $success = false;
            }
            $this->line('');
        }

        // Run migrations
        if ($runMigrations) {
            $this->info('🔄 Running migrations...');
            if ($this->runMigrations($fullPackageName)) {
                $this->info('✓ Migrations ran successfully.');
            } else {
                $this->error('✗ Failed to run migrations.');
                $success = false;
            }
            $this->line('');
        }

        // Run seeders
        if ($runSeeders) {
            $this->info('🌱 Running seeders...');
            if ($this->runSeeders($fullPackageName)) {
                $this->info('✓ Seeders ran successfully.');
            } else {
                $this->warn('⚠ No seeders found or failed to run seeders.');
            }
            $this->line('');
        }

        if ($success) {
            $this->info("✓ Package '{$fullPackageName}' published successfully!");
            return Command::SUCCESS;
        }

        return Command::FAILURE;
    }

    /**
     * Resolve package name from short name or full name
     *
     * @param string $packageName
     * @return string|null
     */
    protected function resolvePackageName(string $packageName): ?string
    {
        // Check if it's already a full name
        if (in_array($packageName, $this->packageMap)) {
            return $packageName;
        }

        // Check if it's a short name
        if (isset($this->packageMap[$packageName])) {
            return $this->packageMap[$packageName];
        }

        return null;
    }

    /**
     * Get short name from full package name
     *
     * @param string $fullPackageName
     * @return string
     */
    protected function getShortName(string $fullPackageName): string
    {
        $flipped = array_flip($this->packageMap);
        return $flipped[$fullPackageName] ?? explode('/', $fullPackageName)[1] ?? $fullPackageName;
    }

    /**
     * Display available packages
     */
    protected function displayAvailablePackages(): void
    {
        $this->info('Available packages:');
        foreach ($this->packageMap as $shortName => $fullName) {
            $this->line("  - {$shortName} ({$fullName})");
        }
    }

    /**
     * Publish configuration files
     *
     * @param string $packageShortName
     * @param bool $force
     * @return bool
     */
    protected function publishConfig(string $packageShortName, bool $force): bool
    {
        $tag = "{$packageShortName}-config";
        
        try {
            $exitCode = Artisan::call('vendor:publish', [
                '--tag' => $tag,
                '--force' => $force,
            ]);

            if ($exitCode === 0) {
                $output = Artisan::output();
                if (!empty(trim($output))) {
                    $this->line($output);
                }
                return true;
            }

            return false;
        } catch (\Exception $e) {
            $this->error("Error publishing config: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Publish migrations
     *
     * @param string $packageShortName
     * @param bool $force
     * @return bool
     */
    protected function publishMigrations(string $packageShortName, bool $force): bool
    {
        $tag = "{$packageShortName}-migrations";
        
        try {
            $exitCode = Artisan::call('vendor:publish', [
                '--tag' => $tag,
                '--force' => $force,
            ]);

            if ($exitCode === 0) {
                $output = Artisan::output();
                if (!empty(trim($output))) {
                    $this->line($output);
                }
                return true;
            }

            return false;
        } catch (\Exception $e) {
            $this->error("Error publishing migrations: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Run migrations for the package
     *
     * @param string $fullPackageName
     * @return bool
     */
    protected function runMigrations(string $fullPackageName): bool
    {
        try {
            // Check if migrations were published to vendor directory
            $publishedPath = $this->getPublishedMigrationsPath($fullPackageName);
            
            // Use published migrations path if they exist, otherwise migrations are loaded via loadMigrationsFrom
            if (File::exists($publishedPath) && count(File::files($publishedPath)) > 0) {
                $exitCode = Artisan::call('migrate', [
                    '--path' => 'database/migrations/vendor/' . $this->getShortName($fullPackageName),
                ]);
            } else {
                // Migrations are loaded via loadMigrationsFrom, just run migrate
                // Laravel will automatically run all loaded migrations
                $exitCode = Artisan::call('migrate');
            }

            if ($exitCode === 0) {
                $output = Artisan::output();
                if (!empty(trim($output))) {
                    $this->line($output);
                }

                // Delete published migrations after successful execution
                if (File::exists($publishedPath)) {
                    $this->info("Cleaning up published migrations...");
                    File::deleteDirectory($publishedPath);
                }

                return true;
            }

            return false;
        } catch (\Exception $e) {
            $this->error("Error running migrations: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Run seeders for the package
     *
     * @param string $fullPackageName
     * @return bool
     */
    protected function runSeeders(string $fullPackageName): bool
    {
        $seederPath = $this->getSeedersPath($fullPackageName);
        
        if (!File::exists($seederPath)) {
            $this->warn("No seeders directory found for package: {$fullPackageName}");
            return false;
        }

        $seeders = File::files($seederPath);
        
        if (empty($seeders)) {
            $this->warn("No seeders found in package: {$fullPackageName}");
            return false;
        }

        $success = true;
        foreach ($seeders as $seederFile) {
            $seederClass = $this->getSeederClassName($fullPackageName, $seederFile->getFilename());
            
            if ($seederClass) {
                $this->line("Running seeder: {$seederClass}");
                try {
                    $exitCode = Artisan::call('db:seed', [
                        '--class' => $seederClass,
                    ]);

                    if ($exitCode === 0) {
                        $output = Artisan::output();
                        if (!empty(trim($output))) {
                            $this->line($output);
                        }
                    } else {
                        $success = false;
                    }
                } catch (\Exception $e) {
                    $this->error("Error running seeder {$seederClass}: {$e->getMessage()}");
                    $success = false;
                }
            }
        }

        return $success;
    }

    /**
     * Get migrations path for the package (source)
     *
     * @param string $fullPackageName
     * @return string
     */
    protected function getMigrationsPath(string $fullPackageName): string
    {
        [$vendor, $package] = explode('/', $fullPackageName);
        return "packages/{$vendor}/{$package}/database/migrations";
    }

    /**
     * Get published migrations path for the package
     *
     * @param string $fullPackageName
     * @return string
     */
    protected function getPublishedMigrationsPath(string $fullPackageName): string
    {
        $shortName = $this->getShortName($fullPackageName);
        return database_path("migrations/vendor/{$shortName}");
    }

    /**
     * Get seeders path for the package
     *
     * @param string $fullPackageName
     * @return string
     */
    protected function getSeedersPath(string $fullPackageName): string
    {
        [$vendor, $package] = explode('/', $fullPackageName);
        return base_path("packages/{$vendor}/{$package}/database/seeders");
    }

    /**
     * Get seeder class name from file
     *
     * @param string $fullPackageName
     * @param string $filename
     * @return string|null
     */
    protected function getSeederClassName(string $fullPackageName, string $filename): ?string
    {
        // Remove .php extension
        $className = str_replace('.php', '', $filename);
        
        // Convert to namespace
        [$vendor, $package] = explode('/', $fullPackageName);
        $vendor = ucfirst($vendor);
        $package = ucfirst($package);
        
        $seederClass = "{$vendor}\\{$package}\\Database\\Seeders\\{$className}";
        
        // Check if class exists
        if (!class_exists($seederClass)) {
            $this->warn("Seeder class '{$seederClass}' not found. Skipping.");
            return null;
        }
        
        return $seederClass;
    }
}
