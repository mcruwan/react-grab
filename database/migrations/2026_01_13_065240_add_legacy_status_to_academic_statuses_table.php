<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Insert Legacy status into academic_statuses table
        DB::table('academic_statuses')->insertOrIgnore([
            'slug' => 'legacy',
            'name' => 'Legacy',
            'sort_order' => 3, // After draft, active, inactive
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove Legacy status from academic_statuses table
        DB::table('academic_statuses')->where('slug', 'legacy')->delete();
    }
};
