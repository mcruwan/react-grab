<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates comprehensive survey response logging tables for capturing
     * complete snapshots of survey data at submission time for future reporting.
     */
    public function up(): void
    {
        // Table 1: Master snapshot record
        Schema::create('survey_response_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qs_survey_participation_id')
                ->constrained('qs_survey_participations')
                ->onDelete('cascade')
                ->name('fk_snapshots_participation');
            $table->foreignId('academic_id')
                ->constrained('academics')
                ->onDelete('cascade')
                ->name('fk_snapshots_academic');
            
            // Complete academic profile at survey time
            $table->json('academic_snapshot');
            
            // Academic's affiliated university details
            $table->json('university_snapshot')->nullable();
            
            // Survey context (country, regions, subjects selected)
            $table->json('survey_context');
            
            // Type of snapshot
            $table->enum('snapshot_type', [
                'voting_page',
                'social_engagement',
                'completion'
            ]);
            
            $table->unsignedTinyInteger('page_number');
            $table->timestamp('created_at');
            
            // Indexes for efficient queries (with custom short names)
            $table->index(['qs_survey_participation_id', 'snapshot_type'], 'idx_snapshots_participation_type');
            $table->index(['academic_id', 'created_at'], 'idx_snapshots_academic_created');
        });

        // Table 2: Individual university vote records
        Schema::create('survey_university_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_response_snapshot_id')
                ->constrained('survey_response_snapshots')
                ->onDelete('cascade')
                ->name('fk_votes_snapshot');
            
            // University reference (nullable if manually entered)
            $table->foreignId('university_id')
                ->nullable()
                ->constrained('universities')
                ->onDelete('set null')
                ->name('fk_votes_university');
            
            // Preserved data even if university changes
            $table->string('university_name');
            $table->string('university_country')->nullable();
            $table->string('university_city')->nullable();
            
            // Vote classification
            $table->enum('vote_category', [
                'broad_subject',
                'specific_subject_1',
                'specific_subject_2',
                'business_school'
            ]);
            
            $table->enum('vote_type', [
                'domestic',
                'international',
                'other_commended'
            ]);
            
            // Metadata
            $table->boolean('is_spotlight')->default(false);
            $table->unsignedSmallInteger('display_position')->nullable();
            $table->timestamp('created_at');
            
            // Indexes for reporting queries (with custom short names)
            $table->index(['university_id', 'vote_type'], 'idx_votes_university_type');
            $table->index(['vote_category', 'vote_type'], 'idx_votes_category_type');
            $table->index(['university_name', 'vote_type'], 'idx_votes_name_type');
        });

        // Table 3: Universities that were displayed (for audit)
        Schema::create('survey_displayed_universities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_response_snapshot_id')
                ->constrained('survey_response_snapshots')
                ->onDelete('cascade')
                ->name('fk_displayed_snapshot');
            
            $table->foreignId('university_id')
                ->constrained('universities')
                ->onDelete('cascade')
                ->name('fk_displayed_university');
            
            // Preserved data
            $table->string('university_name');
            $table->string('university_country')->nullable();
            
            // Display context
            $table->enum('display_type', ['domestic', 'international']);
            $table->unsignedSmallInteger('display_position');
            $table->boolean('is_spotlight')->default(false);
            $table->boolean('was_voted')->default(false);
            $table->timestamp('created_at');
            
            // Indexes (with custom short names)
            $table->index(['survey_response_snapshot_id', 'display_type'], 'idx_displayed_snapshot_type');
            $table->index(['university_id', 'was_voted'], 'idx_displayed_university_voted');
        });

        // Table 4: Social engagement responses (Page 9 and future sections)
        Schema::create('survey_social_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_response_snapshot_id')
                ->constrained('survey_response_snapshots')
                ->onDelete('cascade')
                ->name('fk_social_snapshot');
            
            // Question identifier
            $table->string('question_key', 50);
            
            // Response value (1-5 scale for agree/disagree)
            $table->unsignedTinyInteger('response_value');
            $table->timestamp('created_at');
            
            // Indexes (with custom short names)
            $table->index(['survey_response_snapshot_id', 'question_key'], 'idx_social_snapshot_question');
            $table->index(['question_key', 'response_value'], 'idx_social_question_value');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_social_responses');
        Schema::dropIfExists('survey_displayed_universities');
        Schema::dropIfExists('survey_university_votes');
        Schema::dropIfExists('survey_response_snapshots');
    }
};
