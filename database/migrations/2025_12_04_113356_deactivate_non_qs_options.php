<?php

use App\Models\JobClassification;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Deactivate all options that are NOT in the QS Survey.
     * Only QS-matching values should be active to prevent survey submission issues.
     */
    public function up(): void
    {
        // QS Survey Job Classifications (15 options) - these are the ONLY valid ones
        $qsJobClassifications = [
            'president_vice_chancellor',
            'vice_president_deputy_vc',
            'senior_administrator',
            'head_of_department',
            'professor_associate_professor',
            'assistant_professor',
            'senior_lecturer',
            'lecturer',
            'research_specialist',
            'administrator_functional_manager',
            'research_assistant',
            'teaching_assistant',
            'admissions_officer',
            'librarian_library_assistant',
            'other',
        ];

        // Deactivate all job classifications that are NOT in QS survey
        JobClassification::whereNotIn('slug', $qsJobClassifications)
            ->update(['is_active' => false]);
        
        // Ensure all QS job classifications are active
        JobClassification::whereIn('slug', $qsJobClassifications)
            ->update(['is_active' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reactivate all job classifications
        JobClassification::query()->update(['is_active' => true]);
    }
};
