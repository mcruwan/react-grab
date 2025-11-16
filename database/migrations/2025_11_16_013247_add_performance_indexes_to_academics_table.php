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
     * Adds performance indexes for common query patterns:
     * - Composite indexes for filter combinations
     * - Indexes for frequently filtered fields
     */
    public function up(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            // Composite indexes for common filter combinations
            $table->index(['country', 'status', 'regional_knowledge_main'], 'idx_country_status_region');
            $table->index(['university_id', 'status', 'country'], 'idx_university_status_country');
            $table->index(['status', 'consent_status'], 'idx_status_consent');
            $table->index(['regional_knowledge_main', 'regional_knowledge_sub'], 'idx_regional_hierarchy');
            $table->index(['country', 'expertise_region'], 'idx_country_expertise');
            
            // Index for years_in_academia range queries (if not already indexed)
            // Note: years_in_academia already has an index from original migration
        });

        // For MySQL 5.7+, we can add a generated column index for JSON field searching
        // This helps with JSON_CONTAINS queries on broad_subject_categories
        if (DB::getDriverName() === 'mysql') {
            $mysqlVersion = DB::select('SELECT VERSION() as version')[0]->version;
            $majorVersion = (int) explode('.', $mysqlVersion)[0];
            $minorVersion = (int) explode('.', $mysqlVersion)[1];
            
            // MySQL 5.7+ supports JSON functions and indexes
            if ($majorVersion > 5 || ($majorVersion === 5 && $minorVersion >= 7)) {
                // Add index for JSON array searches (using a virtual column approach)
                // This is a workaround since MySQL doesn't directly index JSON arrays
                // The composite indexes above should help with most queries
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            $table->dropIndex('idx_country_status_region');
            $table->dropIndex('idx_university_status_country');
            $table->dropIndex('idx_status_consent');
            $table->dropIndex('idx_regional_hierarchy');
            $table->dropIndex('idx_country_expertise');
        });
    }
};
