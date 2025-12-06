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
        Schema::create('spotlight_exposure_logs', function (Blueprint $table) {
            $table->id();
            
            // Link to spotlight configuration
            $table->foreignId('spotlight_university_id')
                ->constrained('spotlight_universities')
                ->cascadeOnDelete();
            
            // Polymorphic participant (Academic or future Employer)
            $table->string('participant_type');
            $table->unsignedBigInteger('participant_id');
            
            // How the university was shown to this participant
            $table->enum('shown_as', ['domestic', 'international']);
            
            // Only created_at needed (no updates)
            $table->timestamp('created_at')->useCurrent();
            
            // Prevent duplicate exposures for same participant
            $table->unique(
                ['spotlight_university_id', 'participant_type', 'participant_id'],
                'spotlight_exposure_unique'
            );
            
            // Index for querying by participant
            $table->index(['participant_type', 'participant_id'], 'exposure_participant_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spotlight_exposure_logs');
    }
};


