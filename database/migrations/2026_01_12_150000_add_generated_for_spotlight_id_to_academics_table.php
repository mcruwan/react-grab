<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds fields for tracking AI-generated voter academics:
     * - generated_for_spotlight_id: Links to spotlight context used during generation
     * - Unique constraint on name+university to prevent duplicates
     */
    public function up(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            // Track which spotlight context was used during generation
            // Nullable because existing academics weren't generated for spotlights
            // nullOnDelete so if spotlight is removed, academics remain with null reference
            $table->foreignId('generated_for_spotlight_id')
                  ->nullable()
                  ->after('university_id')
                  ->constrained('spotlight_universities')
                  ->nullOnDelete();
            
            // Index for efficient queries on generated academics
            $table->index('generated_for_spotlight_id', 'academics_generated_spotlight_idx');
        });

        // Handle duplicates before adding unique constraint
        // Keep the first occurrence, delete subsequent duplicates
        // Only process non-soft-deleted records to avoid data loss
        DB::statement("
            DELETE a1 FROM academics a1
            INNER JOIN academics a2 
            WHERE 
                a1.id > a2.id 
                AND a1.given_name = a2.given_name 
                AND a1.family_name = a2.family_name 
                AND a1.university_id = a2.university_id
                AND a1.deleted_at IS NULL
                AND a2.deleted_at IS NULL
        ");

        // Add unique constraint separately to handle existing duplicates gracefully
        // This prevents race conditions where two users generate same name at same university
        Schema::table('academics', function (Blueprint $table) {
            $table->unique(
                ['given_name', 'family_name', 'university_id'],
                'academics_name_university_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            // Drop unique constraint first
            $table->dropUnique('academics_name_university_unique');
        });

        Schema::table('academics', function (Blueprint $table) {
            // Drop foreign key and column
            $table->dropForeign(['generated_for_spotlight_id']);
            $table->dropIndex('academics_generated_spotlight_idx');
            $table->dropColumn('generated_for_spotlight_id');
        });
    }
};
