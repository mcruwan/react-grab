<?php

namespace App\Console\Commands;

use App\Models\JobClassification;
use Illuminate\Console\Command;

class ReseedJobClassifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'options:reseed-job-classifications {--force : Force the operation without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete all existing job classifications and reseed from config file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Count all records including soft-deleted ones
        $count = JobClassification::withTrashed()->count();
        $activeCount = JobClassification::count();
        $trashedCount = JobClassification::onlyTrashed()->count();
        
        if ($count === 0) {
            $this->info('No job classifications found. Nothing to delete.');
            return 0;
        }

        if (!$this->option('force')) {
            $message = "This will permanently delete {$count} job classifications";
            if ($trashedCount > 0) {
                $message .= " ({$activeCount} active, {$trashedCount} already soft-deleted)";
            }
            $message .= ". Are you sure?";
            
            if (!$this->confirm($message)) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        $this->info("Permanently deleting {$count} job classifications (including soft-deleted)...");
        
        try {
            // Force delete all records including soft-deleted ones
            JobClassification::withTrashed()->forceDelete();
            $this->info('✓ All job classifications permanently deleted.');
        } catch (\Exception $e) {
            $this->error('Error deleting job classifications: ' . $e->getMessage());
            return 1;
        }

        $this->info('Reseeding job classifications from config...');
        
        try {
            $jobs = config('academic_options.job_classifications', []);
            
            if (empty($jobs)) {
                $this->warn('No job classifications found in config file!');
                return 1;
            }
            
            $order = 0;
            $created = 0;
            
            foreach ($jobs as $slug => $name) {
                JobClassification::create([
                    'slug' => $slug,
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]);
                $created++;
            }
            
            $this->info("✓ Created {$created} job classifications from config.");
            
            $newCount = JobClassification::count();
            $this->info("Total job classifications now: {$newCount}");
        } catch (\Exception $e) {
            $this->error('Error seeding job classifications: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
