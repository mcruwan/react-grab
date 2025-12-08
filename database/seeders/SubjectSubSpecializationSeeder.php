<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\SubjectSubSpecialization;
use Illuminate\Database\Seeder;

class SubjectSubSpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subSpecializations = config('academic_options.subject_sub_specializations', []);
        
        if (empty($subSpecializations)) {
            $this->command->error('No subject sub-specializations found in config file!');
            $this->command->warn('Check if config/academic_options.php exists and contains subject_sub_specializations array.');
            return;
        }
        
        $this->command->info('Starting to seed subject sub-specializations...');
        $totalSeeded = 0;
        $totalSkipped = 0;
        $subjectsNotFound = [];
        
        foreach ($subSpecializations as $subjectSlug => $specs) {
            // Find the subject by slug
            $subject = Subject::where('slug', $subjectSlug)->first();
            
            if (!$subject) {
                $subjectsNotFound[] = $subjectSlug;
                $this->command->warn("⚠ Subject not found: {$subjectSlug} - skipping sub-specializations");
                continue;
            }
            
            $order = 0;
            $seededCount = 0;
            foreach ($specs as $specSlug => $specName) {
                $created = SubjectSubSpecialization::firstOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'slug' => $specSlug,
                    ],
                    [
                        'name' => $specName,
                        'sort_order' => $order++,
                        'is_active' => true,
                    ]
                );
                
                if ($created->wasRecentlyCreated) {
                    $seededCount++;
                    $totalSeeded++;
                } else {
                    $totalSkipped++;
                }
            }
            
            $this->command->info("✓ Seeded {$seededCount} sub-specializations for: {$subject->name} ({$subjectSlug})");
        }
        
        if (!empty($subjectsNotFound)) {
            $this->command->warn("\n⚠ Warning: The following subjects were not found in database:");
            foreach ($subjectsNotFound as $slug) {
                $this->command->warn("  - {$slug}");
            }
            $this->command->warn("\nMake sure OptionsSeeder has been run first to seed subjects.");
        }
        
        $this->command->info("\n✓ Subject Sub-Specializations seeding completed!");
        $this->command->info("  - New records created: {$totalSeeded}");
        $this->command->info("  - Existing records skipped: {$totalSkipped}");
    }
}
