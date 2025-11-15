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
        Schema::table('academics', function (Blueprint $table) {
            // 1. Update regional_knowledge to regional_knowledge_main
            $table->dropColumn('regional_knowledge');
        });

        Schema::table('academics', function (Blueprint $table) {
            // Add hierarchical regional knowledge fields
            $table->enum('regional_knowledge_main', [
                'americas',
                'europe_middle_east_africa',
                'asia_australia_new_zealand',
                'all_regions'
            ])->nullable()->index()->after('years_in_academia');
            
            $table->string('regional_knowledge_sub')->nullable()->index()->after('regional_knowledge_main');
            
            // 2. Change broad_subject_category to JSON for multiple selections
            $table->dropColumn('broad_subject_category');
        });

        Schema::table('academics', function (Blueprint $table) {
            $table->json('broad_subject_categories')->nullable()->after('regional_knowledge_sub');
            
            // 3. Add expertise_region field (separate from country)
            $table->string('expertise_region')->nullable()->index()->after('country');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            // Reverse the changes
            $table->dropColumn(['regional_knowledge_main', 'regional_knowledge_sub', 'broad_subject_categories', 'expertise_region']);
        });

        Schema::table('academics', function (Blueprint $table) {
            // Restore original fields
            $table->enum('regional_knowledge', [
                'americas',
                'asia',
                'australia_new_zealand',
                'europe',
                'middle_east_africa',
                'all_regions'
            ])->nullable()->index();
            
            $table->enum('broad_subject_category', [
                'arts_humanities',
                'engineering_technology',
                'life_sciences_medicine',
                'natural_sciences',
                'social_sciences_management'
            ])->nullable()->index();
        });
    }
};
