<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\University;
use App\Models\RankingProvider;
use App\Models\UniversityRanking;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, ensure ranking providers exist
        $this->seedRankingProviders();
        
        // Get the QS provider
        $qsProvider = RankingProvider::where('code', 'qs')->first();
        
        if (!$qsProvider) {
            // QS provider not found. Skipping data migration.
            return;
        }
        
        // Get all universities with QS ranking data
        $universities = University::whereNotNull('qs_world_ranking')
            ->orWhereNotNull('qs_asia_ranking')
            ->orWhereNotNull('qs_overall_score')
            ->get();
        
        $currentYear = date('Y');
        $migratedCount = 0;
        
        foreach ($universities as $university) {
            // Check if we have any ranking data to migrate
            $hasData = $university->qs_world_ranking 
                || $university->qs_asia_ranking 
                || $university->qs_overall_score
                || $university->academic_reputation_score
                || $university->employer_reputation_score
                || $university->faculty_student_ratio_score
                || $university->citations_per_faculty_score
                || $university->international_faculty_ratio_score
                || $university->international_student_ratio_score
                || $university->international_research_network_score
                || $university->employment_outcomes_score
                || $university->sustainability_score;
            
            if (!$hasData) {
                continue;
            }
            
            // Prepare metrics data
            $metricsData = [];
            
            if ($university->academic_reputation_score) {
                $metricsData['academic_reputation'] = (float) $university->academic_reputation_score;
            }
            if ($university->employer_reputation_score) {
                $metricsData['employer_reputation'] = (float) $university->employer_reputation_score;
            }
            if ($university->faculty_student_ratio_score) {
                $metricsData['faculty_student_ratio'] = (float) $university->faculty_student_ratio_score;
            }
            if ($university->citations_per_faculty_score) {
                $metricsData['citations_per_faculty'] = (float) $university->citations_per_faculty_score;
            }
            if ($university->international_faculty_ratio_score) {
                $metricsData['international_faculty_ratio'] = (float) $university->international_faculty_ratio_score;
            }
            if ($university->international_student_ratio_score) {
                $metricsData['international_student_ratio'] = (float) $university->international_student_ratio_score;
            }
            if ($university->international_research_network_score) {
                $metricsData['international_research_network'] = (float) $university->international_research_network_score;
            }
            if ($university->employment_outcomes_score) {
                $metricsData['employment_outcomes'] = (float) $university->employment_outcomes_score;
            }
            if ($university->sustainability_score) {
                $metricsData['sustainability'] = (float) $university->sustainability_score;
            }
            
            // Create the ranking record
            try {
                UniversityRanking::create([
                    'university_id' => $university->id,
                    'ranking_provider_id' => $qsProvider->id,
                    'year' => $currentYear,
                    'world_ranking' => $university->qs_world_ranking,
                    'regional_ranking' => $university->qs_asia_ranking,
                    'overall_score' => $university->qs_overall_score,
                    'metrics_data' => !empty($metricsData) ? $metricsData : null,
                    'notes' => 'Migrated from legacy universities table fields',
                ]);
                
                $migratedCount++;
            } catch (\Exception $e) {
                // Failed to migrate data for this university
                \Log::warning("Failed to migrate ranking data for university {$university->name}: {$e->getMessage()}");
            }
        }
        
        // Successfully migrated rankings
        \Log::info("Successfully migrated {$migratedCount} university rankings to the new structure.");
    }

    /**
     * Seed ranking providers if they don't exist.
     */
    private function seedRankingProviders(): void
    {
        // Run the seeder
        $seeder = new \Database\Seeders\RankingProviderSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Delete all rankings created by this migration
        UniversityRanking::where('notes', 'Migrated from legacy universities table fields')->delete();
        
        // Rolled back migrated ranking data
        \Log::info('Rolled back migrated ranking data.');
    }
};

