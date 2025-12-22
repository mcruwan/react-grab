<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            // Set default value for regional_knowledge_main to 'all_regions' (keep nullable for flexibility)
            $table->string('regional_knowledge_main')->nullable()->default('all_regions')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            // Remove default
            $table->string('regional_knowledge_main')->nullable()->default(null)->change();
        });
    }
};
