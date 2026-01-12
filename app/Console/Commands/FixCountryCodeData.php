<?php

namespace App\Console\Commands;

use App\Models\University;
use App\Models\Academic;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixCountryCodeData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:country-codes {--dry-run : Show what would be changed without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix country data that uses full names instead of ISO codes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->info('Running in DRY RUN mode - no changes will be made');
        }

        // Define mappings from full names to ISO codes
        $countryMappings = [
            'India' => 'IN',
            'Bulgaria' => 'BG',
        ];

        $this->info('Checking for country data issues...');
        $this->newLine();

        // Fix Universities table
        $this->info('Checking universities table...');
        foreach ($countryMappings as $fullName => $code) {
            $count = University::where('country', $fullName)->count();
            if ($count > 0) {
                $this->warn("Found {$count} universities with country = '{$fullName}'");
                if (!$dryRun) {
                    University::where('country', $fullName)->update(['country' => $code]);
                    $this->info("✓ Updated to '{$code}'");
                } else {
                    $this->comment("  Would update to '{$code}'");
                }
            }
        }

        // Fix Academics table
        $this->info('Checking academics table...');
        foreach ($countryMappings as $fullName => $code) {
            $count = Academic::where('country', $fullName)->count();
            if ($count > 0) {
                $this->warn("Found {$count} academics with country = '{$fullName}'");
                if (!$dryRun) {
                    Academic::where('country', $fullName)->update(['country' => $code]);
                    $this->info("✓ Updated to '{$code}'");
                } else {
                    $this->comment("  Would update to '{$code}'");
                }
            }
        }

        $this->newLine();
        if ($dryRun) {
            $this->info('Dry run complete. Run without --dry-run to apply changes.');
        } else {
            $this->info('Country code fixes applied successfully!');
        }

        // Clear cache
        if (!$dryRun) {
            $this->info('Clearing cache...');
            \Illuminate\Support\Facades\Cache::forget('university_countries');
            $this->info('✓ Cache cleared');
        }

        return 0;
    }
}
