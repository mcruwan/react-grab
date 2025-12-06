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
        Schema::create('spotlight_universities', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->foreignId('qs_survey_id')
                ->constrained('qs_surveys')
                ->cascadeOnDelete();
            $table->foreignId('university_id')
                ->constrained('universities')
                ->cascadeOnDelete();
            
            // Exposure configuration
            $table->unsignedInteger('target_exposures')->default(100);
            $table->unsignedInteger('current_exposures')->default(0);
            
            // Participant type for future employer support
            $table->string('participant_type')->default('App\\Models\\Academic');
            
            // Status management
            $table->enum('status', ['active', 'paused', 'completed'])->default('active');
            
            // Optional admin notes
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Unique constraint: same university can't be spotlighted twice for same survey + participant type
            $table->unique(['qs_survey_id', 'university_id', 'participant_type'], 'spotlight_unique');
            
            // Performance index for querying active spotlights
            $table->index(['qs_survey_id', 'participant_type', 'status'], 'spotlight_query_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spotlight_universities');
    }
};


