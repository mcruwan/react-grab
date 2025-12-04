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
        Schema::create('person_names', function (Blueprint $table) {
            $table->id();
            $table->string('given_name', 100);
            $table->string('family_name', 100);
            $table->string('country_code', 2)->index(); // ISO 3166-1 alpha-2 code
            $table->enum('gender', ['male', 'female', 'unisex'])->index();
            $table->enum('source', ['manual', 'ai_generated', 'csv_import'])->default('manual');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            // Composite index for efficient lookups
            $table->index(['country_code', 'gender', 'is_active']);
            
            // Prevent exact duplicates
            $table->unique(['given_name', 'family_name', 'country_code', 'gender'], 'person_names_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('person_names');
    }
};

