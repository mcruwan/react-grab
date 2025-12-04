<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Add ip_address column to track which IP address was used to take the survey.
     * This helps ensure each candidate uses a unique IP per survey.
     */
    public function up(): void
    {
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->after('current_page');
            
            // Index for checking IP usage within a survey
            $table->index(['qs_survey_id', 'ip_address']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            $table->dropIndex(['qs_survey_id', 'ip_address']);
            $table->dropColumn('ip_address');
        });
    }
};
