<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Normalize job_classification field from labels to slugs.
     * Legacy data stored human-readable labels like "Teaching Assistant"
     * but the system now uses slugs like "teaching_assistant".
     */
    public function up(): void
    {
        // Mapping from old label format to new slug format
        $labelToSlugMap = [
            // Standard QS format (with slashes)
            'President / Vice-Chancellor' => 'president_vice_chancellor',
            'Vice-President / Deputy Vice-Chancellor' => 'vice_president_deputy_vc',
            'Senior Administrator' => 'senior_administrator',
            'Head of Department' => 'head_of_department',
            'Professor / Associate Professor' => 'professor_associate_professor',
            'Assistant Professor' => 'assistant_professor',
            'Senior Lecturer' => 'senior_lecturer',
            'Lecturer' => 'lecturer',
            'Research Specialist' => 'research_specialist',
            'Administrator / Functional Manager' => 'administrator_functional_manager',
            'Research Assistant' => 'research_assistant',
            'Teaching Assistant' => 'teaching_assistant',
            'Admissions Officer' => 'admissions_officer',
            'Librarian / Library Assistant' => 'librarian_library_assistant',
            'Other' => 'other',
            // Legacy individual values (without slashes)
            'Professor' => 'professor_associate_professor',
            'Associate Professor' => 'professor_associate_professor',
        ];

        $totalUpdated = 0;
        foreach ($labelToSlugMap as $label => $slug) {
            $updated = DB::table('academics')
                ->where('job_classification', $label)
                ->update(['job_classification' => $slug]);
            $totalUpdated += $updated;
        }

        echo "Normalized {$totalUpdated} job_classification values from labels to slugs\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse mapping from slug to label
        $slugToLabelMap = [
            'president_vice_chancellor' => 'President / Vice-Chancellor',
            'vice_president_deputy_vc' => 'Vice-President / Deputy Vice-Chancellor',
            'senior_administrator' => 'Senior Administrator',
            'head_of_department' => 'Head of Department',
            'professor_associate_professor' => 'Professor / Associate Professor',
            'assistant_professor' => 'Assistant Professor',
            'senior_lecturer' => 'Senior Lecturer',
            'lecturer' => 'Lecturer',
            'research_specialist' => 'Research Specialist',
            'administrator_functional_manager' => 'Administrator / Functional Manager',
            'research_assistant' => 'Research Assistant',
            'teaching_assistant' => 'Teaching Assistant',
            'admissions_officer' => 'Admissions Officer',
            'librarian_library_assistant' => 'Librarian / Library Assistant',
            'other' => 'Other',
        ];

        foreach ($slugToLabelMap as $slug => $label) {
            DB::table('academics')
                ->where('job_classification', $slug)
                ->update(['job_classification' => $label]);
        }
    }
};
