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
        Schema::create('qs_plan_universities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qs_plan_id')->constrained('qs_plans')->cascadeOnDelete();
            $table->foreignId('qs_plan_country_id')->constrained('qs_plan_countries')->cascadeOnDelete();
            $table->foreignId('university_id')->constrained('universities')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes
            $table->unique(['qs_plan_id', 'university_id']); // Each university can only appear once per plan
            $table->index('qs_plan_country_id');
            $table->index('university_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qs_plan_universities');
    }
};
