<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the university_subjects pivot table to link universities
     * with subjects they are known for. This enables subject-aware
     * university suggestions in QS Survey voting pages.
     */
    public function up(): void
    {
        Schema::create('university_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('university_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->enum('strength', ['strong', 'moderate', 'weak'])->default('strong');
            $table->enum('source', ['ai_suggested', 'manual', 'parsed', 'qs_import'])->default('manual');
            $table->decimal('confidence', 3, 2)->nullable()->comment('AI confidence score 0.00 to 1.00');
            $table->timestamps();
            
            // Ensure each university-subject combination is unique
            $table->unique(['university_id', 'subject_id']);
            
            // Index for efficient querying by subject with strength
            $table->index(['subject_id', 'strength']);
            
            // Index for filtering by source
            $table->index('source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('university_subjects');
    }
};
