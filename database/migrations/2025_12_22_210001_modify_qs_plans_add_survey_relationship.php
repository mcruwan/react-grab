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
     * This migration modifies qs_plans to link directly to a QS Survey
     * instead of having separate year and type fields.
     */
    public function up(): void
    {
        Schema::table('qs_plans', function (Blueprint $table) {
            // Add the survey foreign key
            $table->foreignId('qs_survey_id')
                ->nullable() // Temporarily nullable for migration
                ->after('id')
                ->constrained('qs_surveys')
                ->cascadeOnDelete();
        });

        // Migrate existing plans to link to surveys (if any exist)
        // Match by year and type
        DB::statement("
            UPDATE qs_plans p
            SET qs_survey_id = (
                SELECT s.id FROM qs_surveys s 
                WHERE s.year = p.year AND s.type = p.type 
                LIMIT 1
            )
            WHERE EXISTS (
                SELECT 1 FROM qs_surveys s 
                WHERE s.year = p.year AND s.type = p.type
            )
        ");

        // Delete any plans that couldn't be linked to a survey
        DB::table('qs_plans')->whereNull('qs_survey_id')->delete();

        Schema::table('qs_plans', function (Blueprint $table) {
            // Now make the foreign key required and unique (one plan per survey)
            $table->unique('qs_survey_id');
            
            // Drop the old year and type columns
            $table->dropIndex(['year', 'type']);
            $table->dropUnique(['year', 'type', 'name']);
            $table->dropColumn(['year', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qs_plans', function (Blueprint $table) {
            // Re-add year and type columns
            $table->integer('year')->after('id');
            $table->enum('type', ['academic', 'employer'])->after('year');
        });

        // Populate year and type from linked surveys
        DB::statement("
            UPDATE qs_plans p
            SET year = (SELECT s.year FROM qs_surveys s WHERE s.id = p.qs_survey_id),
                type = (SELECT s.type FROM qs_surveys s WHERE s.id = p.qs_survey_id)
        ");

        Schema::table('qs_plans', function (Blueprint $table) {
            // Drop survey relationship
            $table->dropForeign(['qs_survey_id']);
            $table->dropUnique(['qs_survey_id']);
            $table->dropColumn('qs_survey_id');
            
            // Re-add indexes
            $table->index(['year', 'type']);
            $table->unique(['year', 'type', 'name']);
        });
    }
};
