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
        Schema::create('qs_plan_countries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qs_plan_id')->constrained('qs_plans')->cascadeOnDelete();
            $table->foreignId('qs_plan_region_id')->constrained('qs_plan_regions')->cascadeOnDelete();
            $table->string('country_code', 10); // ISO country code (e.g., 'MY', 'SG', 'JP')
            $table->unsignedInteger('target_quota')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes
            $table->unique(['qs_plan_id', 'country_code']); // Each country can only appear once per plan
            $table->index('country_code');
            $table->index('qs_plan_region_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qs_plan_countries');
    }
};
