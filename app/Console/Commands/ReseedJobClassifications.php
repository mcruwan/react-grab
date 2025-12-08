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
        $count = JobClassification::count();
        
        if ($count === 0) {
            $this->info('No job classifications found. Nothing to delete.');
            return 0;
        }

        if (!$this->option('force')) {
            if (!$this->confirm("This will delete {$count} existing job classifications. Are you sure?")) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        $this->info("Deleting {$count} job classifications...");
        
        try {
            JobClassification::query()->delete();
            $this->info('✓ All job classifications deleted.');
        } catch (\Exception $e) {
            $this->error('Error deleting job classifications: ' . $e->getMessage());
            return 1;
        }

        $this->info('Reseeding job classifications from config...');
        
        try {
            $jobs = config('academic_options.job_classifications', []);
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
