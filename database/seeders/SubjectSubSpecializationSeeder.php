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
        
        foreach ($subSpecializations as $subjectSlug => $specs) {
            // Find the subject by slug
            $subject = Subject::where('slug', $subjectSlug)->first();
            
            if (!$subject) {
                $this->command->warn("Subject not found: {$subjectSlug}");
                continue;
            }
            
            $order = 0;
            foreach ($specs as $specSlug => $specName) {
                SubjectSubSpecialization::firstOrCreate(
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
            }
            
            $this->command->info("✓ Seeded sub-specializations for: {$subject->name}");
        }
        
        $this->command->info('Subject Sub-Specializations seeded successfully!');
    }
}
