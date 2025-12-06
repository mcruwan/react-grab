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
        Schema::table('universities', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex(['qs_world_ranking']);
            $table->dropIndex(['qs_asia_ranking']);
            $table->dropIndex(['qs_world_ranking', 'status']);
            
            // Drop QS ranking columns
            $table->dropColumn([
                'qs_world_ranking',
                'qs_asia_ranking',
                'qs_overall_score',
                'academic_reputation_score',
                'employer_reputation_score',
                'faculty_student_ratio_score',
                'citations_per_faculty_score',
                'international_faculty_ratio_score',
                'international_student_ratio_score',
                'international_research_network_score',
                'employment_outcomes_score',
                'sustainability_score',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            // Re-add QS Ranking Data
            $table->integer('qs_world_ranking')->nullable()->index();
            $table->integer('qs_asia_ranking')->nullable()->index();
            $table->decimal('qs_overall_score', 5, 2)->nullable();
            $table->decimal('academic_reputation_score', 5, 2)->nullable();
            $table->decimal('employer_reputation_score', 5, 2)->nullable();
            $table->decimal('faculty_student_ratio_score', 5, 2)->nullable();
            $table->decimal('citations_per_faculty_score', 5, 2)->nullable();
            $table->decimal('international_faculty_ratio_score', 5, 2)->nullable();
            $table->decimal('international_student_ratio_score', 5, 2)->nullable();
            $table->decimal('international_research_network_score', 5, 2)->nullable();
            $table->decimal('employment_outcomes_score', 5, 2)->nullable();
            $table->decimal('sustainability_score', 5, 2)->nullable();
            
            // Re-add composite index
            $table->index(['qs_world_ranking', 'status']);
        });
    }
};

