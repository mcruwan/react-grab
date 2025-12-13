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
        Schema::create('ranking_methodologies', function (Blueprint $table) {
            $table->id();
            $table->string('provider_code', 50)->index(); // 'qs', 'the', 'arwu', etc.
            $table->string('provider_name'); // 'QS World University Rankings'
            $table->string('version')->nullable(); // '2025', '2024-2025', etc.
            $table->json('methodology_data'); // Structured JSON containing all methodology details
            $table->json('meta')->nullable(); // Additional metadata (sources, last verified, notes)
            $table->boolean('is_active')->default(true);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            
            $table->unique(['provider_code', 'version']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ranking_methodologies');
    }
};

