<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Add 12 new fields to employer_contacts table for complete QS Employer Survey alignment:
     * 
     * Survey Response Fields:
     * - primary_recruitment_university_id: University most actively recruited from (Page 17)
     * - skills_importance_ratings: 19 skills rated on 3-point scale (Page 15)
     * - domestic_university_votes: Up to 10 domestic university IDs (Page 7)
     * - international_university_votes: Up to 30 international university IDs (Page 7)
     * - business_school_votes: Up to 10 global business school names (Page 13)
     * - regional_business_school_votes: Business schools organized by 13 regions (Page 14)
     * - skills_satisfaction_domestic: 3 skills satisfaction ratings for domestic universities (Page 16)
     * - skills_satisfaction_primary: 3 skills satisfaction ratings for primary university (Page 18)
     * - online_mba_programs_text: Free text for Online MBA programs (Page 13)
     * - executive_mba_programs_text: Free text for Executive MBA programs (Page 13)
     * - occupation_skills_selected: Dynamic skills for selected occupational categories (Page 21)
     * - occupation_skills_satisfaction: Satisfaction ratings for occupation-specific skills (Pages 22-24)
     */
    public function up(): void
    {
        Schema::table('employer_contacts', function (Blueprint $table) {
            // Primary recruitment university (FK to universities table)
            $table->foreignId('primary_recruitment_university_id')
                ->nullable()
                ->after('values_international_experience')
                ->constrained('universities')
                ->nullOnDelete();

            // Skills importance ratings (19 skills, 3-point scale: not_important, important, very_important)
            // Structure: {"skill_slug": "rating_value", ...}
            $table->json('skills_importance_ratings')
                ->nullable()
                ->after('primary_recruitment_university_id');

            // Domestic university votes (up to 10 university IDs from contact's country)
            // Structure: [university_id, university_id, ...]
            $table->json('domestic_university_votes')
                ->nullable()
                ->after('skills_importance_ratings');

            // International university votes (up to 30 university IDs from other countries)
            // Structure: [university_id, university_id, ...]
            $table->json('international_university_votes')
                ->nullable()
                ->after('domestic_university_votes');

            // Business school votes (up to 10 global business school names)
            // Structure: ["School Name 1", "School Name 2", ...]
            $table->json('business_school_votes')
                ->nullable()
                ->after('international_university_votes');

            // Regional business school votes (up to 3 schools per region, 13 regions)
            // Structure: {"region_slug": ["School 1", "School 2", "School 3"], ...}
            $table->json('regional_business_school_votes')
                ->nullable()
                ->after('business_school_votes');

            // Skills satisfaction for domestic universities (3 skills)
            // Structure: {"skill_slug": "satisfaction_rating", ...}
            $table->json('skills_satisfaction_domestic')
                ->nullable()
                ->after('regional_business_school_votes');

            // Skills satisfaction for primary recruitment university (3 skills)
            // Structure: {"skill_slug": "satisfaction_rating", ...}
            $table->json('skills_satisfaction_primary')
                ->nullable()
                ->after('skills_satisfaction_domestic');

            // Free text: Online MBA programs to recruit from
            $table->text('online_mba_programs_text')
                ->nullable()
                ->after('skills_satisfaction_primary');

            // Free text: Executive MBA programs to recruit from or sponsor
            $table->text('executive_mba_programs_text')
                ->nullable()
                ->after('online_mba_programs_text');

            // Occupation-specific skills selected (dynamic based on occupational categories)
            // Structure: ["skill_name", "skill_name", ...]
            $table->json('occupation_skills_selected')
                ->nullable()
                ->after('executive_mba_programs_text');

            // Satisfaction ratings for occupation-specific skills
            // Structure: {"skill_name": "satisfaction_rating", ...}
            $table->json('occupation_skills_satisfaction')
                ->nullable()
                ->after('occupation_skills_selected');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employer_contacts', function (Blueprint $table) {
            // Drop foreign key first
            $table->dropForeign(['primary_recruitment_university_id']);
            
            // Drop all added columns
            $table->dropColumn([
                'primary_recruitment_university_id',
                'skills_importance_ratings',
                'domestic_university_votes',
                'international_university_votes',
                'business_school_votes',
                'regional_business_school_votes',
                'skills_satisfaction_domestic',
                'skills_satisfaction_primary',
                'online_mba_programs_text',
                'executive_mba_programs_text',
                'occupation_skills_selected',
                'occupation_skills_satisfaction',
            ]);
        });
    }
};

