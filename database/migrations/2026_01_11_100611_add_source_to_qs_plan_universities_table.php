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
        Schema::table('qs_plan_universities', function (Blueprint $table) {
            $table->string('source', 20)->default('search_added')->after('is_preselected');
        });

        // Migrate existing data: set source based on is_preselected value
        DB::table('qs_plan_universities')
            ->where('is_preselected', true)
            ->update(['source' => 'preselected']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qs_plan_universities', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};
