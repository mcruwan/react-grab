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
        // Drop the existing table if it exists
        Schema::dropIfExists('university_rankings');
        
        // Recreate with proper structure
        Schema::create('university_rankings', function (Blueprint $table) {
            $table->id();
            
            // Foreign Keys
            $table->foreignId('university_id')->constrained('universities')->onDelete('cascade');
            $table->foreignId('ranking_provider_id')->constrained('ranking_providers')->onDelete('cascade');
            
            // Year of Ranking
            $table->year('year'); // e.g., 2024, 2023
            
            // Standard Ranking Fields
            $table->integer('world_ranking')->nullable()->index();
            $table->integer('regional_ranking')->nullable();
            $table->decimal('overall_score', 8, 2)->nullable(); // e.g., 95.50
            
            // Provider-Specific Metrics (JSON)
            // Stores the actual metric values based on provider's metrics_config
            // Example: {"academic_reputation": 98.5, "employer_reputation": 92.3, ...}
            $table->json('metrics_data')->nullable();
            
            // Additional Information
            $table->text('notes')->nullable();
            
            // Soft Deletes & Timestamps
            $table->softDeletes();
            $table->timestamps();
            
            // Indexes for performance
            $table->index('year');
            $table->index(['university_id', 'year']);
            $table->index(['ranking_provider_id', 'year']);
            $table->index(['world_ranking', 'year']);
            
            // Unique constraint: one ranking per university/provider/year combination
            $table->unique(['university_id', 'ranking_provider_id', 'year'], 'uni_provider_year_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('university_rankings');
    }
};

