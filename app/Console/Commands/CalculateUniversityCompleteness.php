<?php

namespace App\Console\Commands;

use App\Models\University;
use Illuminate\Console\Command;

class CalculateUniversityCompleteness extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'universities:calculate-completeness
                            {--force : Force recalculation even if completeness is already set}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate and update data completeness for all universities';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Calculating data completeness for universities...');
        $this->newLine();

        // Get universities (optionally filter by those without completeness set)
        $query = University::query();
        
        if (!$this->option('force')) {
            $query->whereNull('data_completeness');
        }

        $universities = $query->get();
        $total = $universities->count();

        if ($total === 0) {
            $this->info('No universities to process.');
            if (!$this->option('force')) {
                $this->info('Use --force option to recalculate all universities.');
            }
            return Command::SUCCESS;
        }

        $this->info("Processing {$total} universities...");
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        // Track statistics
        $stats = [
            'minimal' => 0,
            'basic' => 0,
            'partial' => 0,
            'complete' => 0,
        ];

        // Process each university
        foreach ($universities as $university) {
            // Calculate completeness (will be saved via model observer)
            $completeness = $university->calculateDataCompleteness();
            $university->data_completeness = $completeness;
            $university->saveQuietly(); // Use saveQuietly to avoid triggering events in a loop
            
            $stats[$completeness]++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Display summary
        $this->info('Completeness calculation completed!');
        $this->newLine();
        
        $this->table(
            ['Level', 'Count', 'Percentage'],
            [
                ['Minimal', $stats['minimal'], round(($stats['minimal'] / $total) * 100, 1) . '%'],
                ['Basic', $stats['basic'], round(($stats['basic'] / $total) * 100, 1) . '%'],
                ['Partial', $stats['partial'], round(($stats['partial'] / $total) * 100, 1) . '%'],
                ['Complete', $stats['complete'], round(($stats['complete'] / $total) * 100, 1) . '%'],
                ['Total', $total, '100%'],
            ]
        );

        return Command::SUCCESS;
    }
}
