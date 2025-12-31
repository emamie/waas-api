<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AdminRefreshTokenService;

class CleanupExpiredRefreshTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:cleanup-refresh-tokens';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired refresh tokens from Redis';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cleanup of expired refresh tokens...');
        
        $refreshTokenService = new AdminRefreshTokenService();
        $cleanedCount = $refreshTokenService->cleanupExpiredTokens();
        
        $this->info("Cleaned up {$cleanedCount} expired refresh tokens.");
        
        return Command::SUCCESS;
    }
}
