<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add soft deletes to all option tables
        $tables = [
            'titles',
            'genders',
            'academic_ranks',
            'regions',
            'countries',
            'subject_categories',
            'subjects',
            'job_classifications',
            'social_engagement_options',
            'academic_statuses',
            'consent_statuses',
            'university_types',
            'university_statuses',
            'research_output_levels',
            'email_statuses',
            'languages',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove soft deletes from all option tables
        $tables = [
            'titles',
            'genders',
            'academic_ranks',
            'regions',
            'countries',
            'subject_categories',
            'subjects',
            'job_classifications',
            'social_engagement_options',
            'academic_statuses',
            'consent_statuses',
            'university_types',
            'university_statuses',
            'research_output_levels',
            'email_statuses',
            'languages',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
