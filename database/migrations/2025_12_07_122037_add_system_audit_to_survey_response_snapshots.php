<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds snapshot-level system audit fields to track:
     * - Who submitted each specific page
     * - How they submitted it (self vs admin-assisted)
     * - Page-specific timing and session data
     */
    public function up(): void
    {
        Schema::table('survey_response_snapshots', function (Blueprint $table) {
            // System user who submitted this snapshot/page
            $table->foreignId('submitted_by_user_id')
                ->nullable()
                ->after('academic_id')
                ->constrained('users')
                ->onDelete('set null')
                ->name('fk_snapshot_submitted_by');
            
            // Submission type (self vs admin-assisted)
            $table->enum('submitted_by_type', ['academic_self', 'admin_assisted', 'system'])
                ->default('academic_self')
                ->after('submitted_by_user_id');
            
            // Snapshot-specific IP (may differ per page if location changes)
            $table->string('ip_address', 45)->nullable()->after('submitted_by_type');
            
            // Snapshot-specific user agent (may differ if device changes)
            $table->string('user_agent', 500)->nullable()->after('ip_address');
            
            // Device type for this snapshot
            $table->enum('device_type', ['desktop', 'mobile', 'tablet', 'unknown'])
                ->default('unknown')
                ->after('user_agent');
            
            // Session ID for this snapshot
            $table->string('session_id', 100)->nullable()->after('device_type');
            
            // Referrer URL (where they came from to this page)
            $table->string('referrer_url', 500)->nullable()->after('session_id');
            
            // Browser language
            $table->string('browser_language', 10)->nullable()->after('referrer_url');
            
            // Timezone
            $table->string('timezone', 50)->nullable()->after('browser_language');
            
            // Page timing (when they started viewing this page)
            $table->timestamp('page_started_at')->nullable()->after('page_number');
            
            // Page timing (when they submitted this page)
            $table->timestamp('page_submitted_at')->nullable()->after('page_started_at');
            
            // Duration in seconds on this page
            $table->unsignedInteger('page_duration_seconds')->nullable()->after('page_submitted_at');
            
            // Indexes for queries
            $table->index('submitted_by_user_id', 'idx_snapshot_submitted_by');
            $table->index('submitted_by_type', 'idx_snapshot_submission_type');
            $table->index('device_type', 'idx_snapshot_device');
            $table->index('ip_address', 'idx_snapshot_ip');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_response_snapshots', function (Blueprint $table) {
            $table->dropForeign('fk_snapshot_submitted_by');
            $table->dropIndex('idx_snapshot_submitted_by');
            $table->dropIndex('idx_snapshot_submission_type');
            $table->dropIndex('idx_snapshot_device');
            $table->dropIndex('idx_snapshot_ip');
            $table->dropColumn([
                'submitted_by_user_id',
                'submitted_by_type',
                'ip_address',
                'user_agent',
                'device_type',
                'session_id',
                'referrer_url',
                'browser_language',
                'timezone',
                'page_started_at',
                'page_submitted_at',
                'page_duration_seconds',
            ]);
        });
    }
};
