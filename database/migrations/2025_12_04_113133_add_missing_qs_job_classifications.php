<?php

use App\Models\JobClassification;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds missing QS Survey job classifications to the database.
     */
    public function up(): void
    {
        $qsJobClassifications = [
            // These are the QS Survey primary options that are missing
            ['slug' => 'president_vice_chancellor', 'name' => 'President / Vice-Chancellor', 'sort_order' => 1],
            ['slug' => 'vice_president_deputy_vc', 'name' => 'Vice-President / Deputy Vice-Chancellor', 'sort_order' => 2],
            ['slug' => 'senior_administrator', 'name' => 'Senior Administrator', 'sort_order' => 3],
            ['slug' => 'head_of_department', 'name' => 'Head of Department', 'sort_order' => 4],
            ['slug' => 'professor_associate_professor', 'name' => 'Professor / Associate Professor', 'sort_order' => 5],
            ['slug' => 'research_specialist', 'name' => 'Research Specialist', 'sort_order' => 9],
            ['slug' => 'administrator_functional_manager', 'name' => 'Administrator / Functional Manager', 'sort_order' => 10],
            ['slug' => 'research_assistant', 'name' => 'Research Assistant', 'sort_order' => 11],
            ['slug' => 'admissions_officer', 'name' => 'Admissions Officer', 'sort_order' => 13],
            ['slug' => 'librarian_library_assistant', 'name' => 'Librarian / Library Assistant', 'sort_order' => 14],
        ];

        foreach ($qsJobClassifications as $job) {
            JobClassification::firstOrCreate(
                ['slug' => $job['slug']],
                [
                    'name' => $job['name'],
                    'sort_order' => $job['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        // Also update sort_order for existing classifications to fit QS order
        $existingUpdates = [
            'assistant_professor' => 6,
            'senior_lecturer' => 7,
            'lecturer' => 8,
            'teaching_assistant' => 12,
            // Keep internal options with higher sort orders
            'associate_professor' => 20,
            'professor' => 21,
            'full_professor' => 22,
            'research_fellow' => 23,
            'research_associate' => 24,
            'postdoctoral_researcher' => 25,
            'visiting_professor' => 26,
            'emeritus_professor' => 27,
            'adjunct_professor' => 28,
            'instructor' => 29,
            'other' => 100,
        ];

        foreach ($existingUpdates as $slug => $sortOrder) {
            JobClassification::where('slug', $slug)->update(['sort_order' => $sortOrder]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $qsSlugs = [
            'president_vice_chancellor',
            'vice_president_deputy_vc',
            'senior_administrator',
            'head_of_department',
            'professor_associate_professor',
            'research_specialist',
            'administrator_functional_manager',
            'research_assistant',
            'admissions_officer',
            'librarian_library_assistant',
        ];

        JobClassification::whereIn('slug', $qsSlugs)->delete();
    }
};
