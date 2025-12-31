<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UpdateUserFirstProjectFromOtps extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:update-first-project-from-otps {--dry-run : Show what would be updated without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update users first_project field from otps table based on mobile number';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        
        if ($isDryRun) {
            $this->info('🔍 DRY RUN MODE - No changes will be made');
        }

        $this->info('📊 Starting to process OTPs table...');

        // Get all OTPs with project field
        $otps = Otp::whereNotNull('project')
            ->whereNotNull('mobile')
            ->get();

        $this->info("Found {$otps->count()} OTPs with project field");

        $updatedCount = 0;
        $skippedCount = 0;
        $notFoundCount = 0;

        $progressBar = $this->output->createProgressBar($otps->count());
        $progressBar->start();

        foreach ($otps as $otp) {
            // Find user by mobile number
            $user = User::where('mobile', $otp->mobile)->first();

            if (!$user) {
                $notFoundCount++;
                $progressBar->advance();
                continue;
            }

            // Check if user's first_project is null
            if (is_null($user->first_project)) {
                if (!$isDryRun) {
                    $user->update(['first_project' => $otp->project]);
                }
                $updatedCount++;
                
                if ($isDryRun) {
                    $this->line("\n📝 Would update user {$user->id} ({$user->mobile}) first_project to '{$otp->project}'");
                }
            } else {
                $skippedCount++;
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Display summary
        $this->info('📈 Summary:');
        $this->table(
            ['Status', 'Count'],
            [
                ['Updated', $updatedCount],
                ['Skipped (already has first_project)', $skippedCount],
                ['User not found', $notFoundCount],
                ['Total processed', $otps->count()]
            ]
        );

        if ($isDryRun) {
            $this->warn('This was a dry run. Use without --dry-run to make actual changes.');
        } else {
            $this->info('✅ Update completed successfully!');
        }

        return Command::SUCCESS;
    }
}
