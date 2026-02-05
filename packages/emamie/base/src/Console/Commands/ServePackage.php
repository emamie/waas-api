<?php

namespace Emamie\Base\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class ServePackage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'package:serve 
                            {package : The package name (e.g., trader)}
                            {--port=8000 : The port to serve the application on}
                            {--host=127.0.0.1 : The host to serve the application on}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Serve a specific package on its configured domain';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $packageName = $this->argument('package');
        $port = $this->option('port');
        $host = $this->option('host');

        // Map short names to full package names
        $packageMap = [
            'trader' => 'emamie/trader',
            'waas' => 'hafez/waas',
            'shop' => 'hafez/shop',
        ];

        // Determine full package name
        $fullPackageName = $packageMap[$packageName] ?? $packageName;

        // Validate package name
        if (!in_array($fullPackageName, $packageMap)) {
            $this->error("Package '{$packageName}' not found.");
            $this->info('Available packages:');
            foreach ($packageMap as $shortName => $fullName) {
                $this->line("  - {$shortName} ({$fullName})");
            }
            return Command::FAILURE;
        }

        // Set the active package in environment
        $this->info("Setting active package to: {$fullPackageName}");
        $this->info("Starting server for package '{$packageName}'");

        // Build the artisan serve command
        $command = [
            PHP_BINARY,
            base_path('artisan'),
            'serve',
            '--host=' . $host,
            '--port=' . $port,
        ];

        // Set environment variable for active package
        putenv("ACTIVE_PACKAGE={$fullPackageName}");
        $_ENV['ACTIVE_PACKAGE'] = $fullPackageName;
        config(['packages.active_package' => $fullPackageName]);

        $process = new Process($command, base_path(), [
            'ACTIVE_PACKAGE' => $fullPackageName,
        ]);
        $process->setTimeout(null);
        $process->setTty(true);

        $this->info("Server will be available at: http://{$host}:{$port}");
        $this->info("Active package: {$fullPackageName}");
        $this->warn('Note: Set ACTIVE_PACKAGE in your .env file for persistence');

        try {
            $process->run(function ($type, $buffer) {
                $this->output->write($buffer);
            });
        } catch (\Exception $e) {
            $this->error('Failed to start server: ' . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
