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
        // Insert Draft status into academic_statuses table
        DB::table('academic_statuses')->insertOrIgnore([
            'slug' => 'draft',
            'name' => 'Draft (AI Generated)',
            'sort_order' => 0, // First in the list
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Update sort_order for other statuses to maintain proper order
        DB::table('academic_statuses')->where('slug', 'active')->update(['sort_order' => 1]);
        DB::table('academic_statuses')->where('slug', 'inactive')->update(['sort_order' => 2]);
        DB::table('academic_statuses')->where('slug', 'legacy')->update(['sort_order' => 3]);
        DB::table('academic_statuses')->where('slug', 'do_not_contact')->update(['sort_order' => 4]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove Draft status from academic_statuses table
        DB::table('academic_statuses')->where('slug', 'draft')->delete();
    }
};
