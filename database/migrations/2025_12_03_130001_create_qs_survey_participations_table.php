<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the qs_survey_participations table for tracking survey participation.
     * Uses polymorphic relationship to support both Academics and Employers (future).
     */
    public function up(): void
    {
        Schema::create('qs_survey_participations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qs_survey_id')->constrained('qs_surveys')->onDelete('cascade');
            
            // Polymorphic relationship to participant (Academic or Employer)
            $table->string('participant_type'); // 'App\Models\Academic' or 'App\Models\Employer'
            $table->unsignedBigInteger('participant_id');
            
            // Survey tracking
            $table->string('unique_survey_url')->nullable(); // The unique QS survey URL for this participant
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->unsignedTinyInteger('current_page')->default(1); // Track wizard progress (1-10)
            
            // Timestamps for tracking
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            // Indexes for efficient queries
            $table->index(['participant_type', 'participant_id']);
            $table->index(['qs_survey_id', 'status']);
            $table->unique(['qs_survey_id', 'participant_type', 'participant_id'], 'unique_survey_participant');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qs_survey_participations');
    }
};

