<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds survey-level system audit fields to track:
     * - Who conducted/initiated the survey
     * - Device and browser information
     * - Session tracking
     * - Overall survey duration
     */
    public function up(): void
    {
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            // System user who conducted/assisted with the survey
            $table->foreignId('conducted_by_user_id')
                ->nullable()
                ->after('academic_email_id')
                ->constrained('users')
                ->onDelete('set null')
                ->name('fk_participation_conducted_by');
            
            // User Agent (browser, OS, device info)
            $table->string('user_agent', 500)->nullable()->after('ip_address');
            
            // Device type
            $table->enum('device_type', ['desktop', 'mobile', 'tablet', 'unknown'])
                ->default('unknown')
                ->after('user_agent');
            
            // Laravel session identifier
            $table->string('session_id', 100)->nullable()->after('device_type');
            
            // Browser language
            $table->string('browser_language', 10)->nullable()->after('session_id');
            
            // Timezone
            $table->string('timezone', 50)->nullable()->after('browser_language');
            
            // Total duration in seconds (calculated on completion)
            $table->unsignedInteger('total_duration_seconds')->nullable()->after('completed_at');
            
            // Index for queries
            $table->index('conducted_by_user_id', 'idx_participation_conducted_by');
            $table->index('device_type', 'idx_participation_device');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            $table->dropForeign('fk_participation_conducted_by');
            $table->dropIndex('idx_participation_conducted_by');
            $table->dropIndex('idx_participation_device');
            $table->dropColumn([
                'conducted_by_user_id',
                'user_agent',
                'device_type',
                'session_id',
                'browser_language',
                'timezone',
                'total_duration_seconds',
            ]);
        });
    }
};
