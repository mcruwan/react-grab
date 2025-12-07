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
        // Modify the status enum to include 'legacy'
        DB::statement("ALTER TABLE academics MODIFY COLUMN status ENUM('draft', 'active', 'inactive', 'do_not_contact', 'legacy') DEFAULT 'active'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // First update any 'legacy' records to 'inactive'
        DB::table('academics')->where('status', 'legacy')->update(['status' => 'inactive']);
        
        // Then revert the enum
        DB::statement("ALTER TABLE academics MODIFY COLUMN status ENUM('draft', 'active', 'inactive', 'do_not_contact') DEFAULT 'active'");
    }
};
