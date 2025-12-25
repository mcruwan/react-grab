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
     * Creates the role_categories table for the dropdown management system.
     * This field was discovered on QS Survey Page 2 - respondent's role category.
     */
    public function up(): void
    {
        Schema::create('role_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'sort_order']);
        });

        // Seed initial data
        $now = now();
        $categories = [
            ['slug' => 'c_level', 'name' => 'C-level (eg. CEO, CFO, CTO, COO, etc)', 'sort_order' => 1],
            ['slug' => 'director', 'name' => 'Director', 'sort_order' => 2],
            ['slug' => 'hr_recruitment', 'name' => 'Human Resources / Recruitment', 'sort_order' => 3],
            ['slug' => 'manager', 'name' => 'Manager', 'sort_order' => 4],
            ['slug' => 'consultant_advisor', 'name' => 'Consultant / Advisor', 'sort_order' => 5],
            ['slug' => 'analyst_specialist', 'name' => 'Analyst / Specialist', 'sort_order' => 6],
            ['slug' => 'administrator_coordinator', 'name' => 'Administrator / Coordinator', 'sort_order' => 7],
        ];

        foreach ($categories as $category) {
            DB::table('role_categories')->insert([
                'slug' => $category['slug'],
                'name' => $category['name'],
                'sort_order' => $category['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_categories');
    }
};

