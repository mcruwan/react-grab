<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds 13 new fields to the academics table for QS Academic Survey coverage:
     * - 1 education level focus field (Page 9)
     * - 6 social engagement Likert scale fields (Page 10A)
     * - 3 contact preference boolean fields (Pages 11-13)
     * - 3 optional section preference boolean fields (Page 11)
     */
    public function up(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            // Education Level Focus (Survey Page 9)
            // Determines if Business Schools page (10B) appears
            $table->enum('education_level_focus', [
                'undergraduate',
                'masters',
                'doctoral',
                'executive',
                'all',
                'other'
            ])->nullable()->after('years_in_academia');

            // Social Engagement Statements (Survey Page 10A)
            // 6 individual Likert scale responses for QS Sustainability Rankings (5% weight)
            $table->enum('social_climate_impact', [
                'strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'
            ])->nullable()->after('social_engagement');

            $table->enum('social_disability_support', [
                'strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'
            ])->nullable()->after('social_climate_impact');

            $table->enum('social_lgbt_equality', [
                'strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'
            ])->nullable()->after('social_disability_support');

            $table->enum('social_gender_equality', [
                'strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'
            ])->nullable()->after('social_lgbt_equality');

            $table->enum('social_ethical_conduct', [
                'strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'
            ])->nullable()->after('social_gender_equality');

            $table->enum('social_positive_impact', [
                'strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'
            ])->nullable()->after('social_ethical_conduct');

            // Contact Preferences (Survey Pages 11-13)
            $table->boolean('contact_pref_insights')->default(false)->after('consent_status');
            $table->boolean('contact_pref_research')->default(false)->after('contact_pref_insights');
            $table->boolean('contact_pref_future_surveys')->default(false)->after('contact_pref_research');

            // Optional Section Preferences (Survey Page 11)
            $table->boolean('optional_section_online_learning')->default(false)->after('contact_pref_future_surveys');
            $table->boolean('optional_section_student_flow')->default(false)->after('optional_section_online_learning');
            $table->boolean('optional_section_student_experience')->default(false)->after('optional_section_student_flow');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            $table->dropColumn([
                'education_level_focus',
                'social_climate_impact',
                'social_disability_support',
                'social_lgbt_equality',
                'social_gender_equality',
                'social_ethical_conduct',
                'social_positive_impact',
                'contact_pref_insights',
                'contact_pref_research',
                'contact_pref_future_surveys',
                'optional_section_online_learning',
                'optional_section_student_flow',
                'optional_section_student_experience',
            ]);
        });
    }
};
