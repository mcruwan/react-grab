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
        Schema::create('qs_plan_regions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qs_plan_id')->constrained('qs_plans')->cascadeOnDelete();
            $table->string('region_slug', 50); // e.g., 'asia_pacific', 'europe', 'americas'
            $table->unsignedInteger('target_quota')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes
            $table->unique(['qs_plan_id', 'region_slug']); // Each region can only appear once per plan
            $table->index('region_slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qs_plan_regions');
    }
};
