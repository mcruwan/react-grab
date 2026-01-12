<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration permanently deletes all inactive industries from the database.
     * Only the 27 active QS-aligned industries will remain.
     */
    public function up(): void
    {
        // Delete all inactive industries
        $deletedCount = DB::table('industries')
            ->where('is_active', false)
            ->delete();

        echo "Deleted {$deletedCount} inactive industries.\n";

        // Also clean up soft-deleted industries if any
        $softDeletedCount = DB::table('industries')
            ->whereNotNull('deleted_at')
            ->delete();

        if ($softDeletedCount > 0) {
            echo "Deleted {$softDeletedCount} soft-deleted industries.\n";
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Cannot restore deleted data
        echo "Warning: Cannot restore deleted industries. Manual intervention required.\n";
    }
};



















