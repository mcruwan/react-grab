<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Removes 16 extra fields from the academics table that are not used
     * by the QS Academic Survey. These fields were identified as redundant
     * or unnecessary in the QS Academic Profile Analysis.
     * 
     * Fields removed:
     * - title (not in survey)
     * - expertise_region (redundant with regional_knowledge_main)
     * - phone_number (not in survey)
     * - preferred_language (not in survey)
     * - profile_photo (not in survey)
     * - academic_rank (redundant with job_classification)
     * - location (redundant with country + state_province)
     * - specialized_in (redundant with subject_sub_specializations)
     * - administration (not in survey)
     * - other (not in survey)
     * - website_url (not in survey)
     * - linkedin_url (not in survey)
     * - publications_count (not in survey)
     * - h_index (not in survey)
     * - influenced_decision (not in survey)
     * - social_engagement (legacy field replaced by 6 individual fields)
     */
    public function up(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'expertise_region',
                'phone_number',
                'preferred_language',
                'profile_photo',
                'academic_rank',
                'location',
                'specialized_in',
                'administration',
                'other',
                'website_url',
                'linkedin_url',
                'publications_count',
                'h_index',
                'influenced_decision',
                'social_engagement',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     * Recreates the dropped columns. Note: Data cannot be recovered.
     */
    public function down(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            $table->string('title')->nullable()->after('family_name');
            $table->string('expertise_region')->nullable()->after('country');
            $table->string('phone_number')->nullable()->after('state_province');
            $table->string('preferred_language')->nullable()->after('phone_number');
            $table->string('profile_photo')->nullable()->after('preferred_language');
            $table->string('academic_rank')->nullable()->after('job_classification');
            $table->string('location')->nullable()->after('university_id');
            $table->text('specialized_in')->nullable()->after('subject_sub_specializations');
            $table->boolean('administration')->default(false)->after('teaching');
            $table->boolean('other')->default(false)->after('administration');
            $table->string('website_url')->nullable()->after('orcid_id');
            $table->string('linkedin_url')->nullable()->after('website_url');
            $table->integer('publications_count')->nullable()->after('linkedin_url');
            $table->integer('h_index')->nullable()->after('publications_count');
            $table->text('influenced_decision')->nullable()->after('survey_participation_count');
            $table->string('social_engagement')->nullable()->after('influenced_decision');
        });
    }
};
