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
        Schema::create('ranking_providers', function (Blueprint $table) {
            $table->id();
            
            // Core Fields
            $table->string('name')->unique(); // e.g., "QS World University Rankings"
            $table->string('code', 50)->unique()->index(); // e.g., "qs", "the", "arwu"
            $table->text('description')->nullable();
            $table->string('logo_url')->nullable();
            $table->string('website_url')->nullable();
            
            // Metrics Configuration (JSON)
            // Stores provider-specific metric definitions
            // Example: [{"field_name": "academic_reputation", "label": "Academic Reputation", "type": "number", "min": 0, "max": 100}]
            $table->json('metrics_config')->nullable();
            
            // Status & Ordering
            $table->boolean('is_active')->default(true)->index();
            $table->integer('display_order')->default(0)->index();
            
            // Soft Deletes & Timestamps
            $table->softDeletes();
            $table->timestamps();
            
            // Indexes
            $table->index(['is_active', 'display_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ranking_providers');
    }
};

