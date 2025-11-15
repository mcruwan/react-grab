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
        Schema::create('universities', function (Blueprint $table) {
            $table->id();
            
            // Core Required Fields
            $table->string('name')->index();
            $table->string('country')->index();
            $table->string('city')->index();
            $table->integer('established_year')->nullable();
            $table->string('website_url')->nullable();
            $table->enum('type', ['public', 'private', 'private_non_profit'])->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            
            // QS Ranking Data (all nullable)
            $table->integer('qs_world_ranking')->nullable()->index();
            $table->integer('qs_asia_ranking')->nullable()->index();
            $table->decimal('qs_overall_score', 5, 2)->nullable();
            $table->decimal('academic_reputation_score', 5, 2)->nullable();
            $table->decimal('employer_reputation_score', 5, 2)->nullable();
            $table->decimal('faculty_student_ratio_score', 5, 2)->nullable();
            $table->decimal('citations_per_faculty_score', 5, 2)->nullable();
            $table->decimal('international_faculty_ratio_score', 5, 2)->nullable();
            $table->decimal('international_student_ratio_score', 5, 2)->nullable();
            $table->decimal('international_research_network_score', 5, 2)->nullable();
            $table->decimal('employment_outcomes_score', 5, 2)->nullable();
            $table->decimal('sustainability_score', 5, 2)->nullable();
            
            // Statistical Data (all nullable)
            $table->integer('total_students')->nullable();
            $table->integer('total_faculty')->nullable();
            $table->integer('international_students_count')->nullable();
            $table->integer('international_faculty_count')->nullable();
            
            // Additional Information (all nullable)
            $table->enum('research_output', ['very_high', 'high', 'medium', 'low'])->nullable();
            $table->text('subject_strengths')->nullable();
            $table->text('affiliations')->nullable();
            $table->text('accreditations')->nullable();
            $table->string('logo_url')->nullable();
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            
            // Soft Deletes
            $table->softDeletes()->index();
            
            // Timestamps
            $table->timestamps();
            
            // Composite Indexes for performance
            $table->index(['country', 'status']);
            $table->index(['qs_world_ranking', 'status']);
        });
        
        // Add fulltext index for fast search (MySQL specific)
        DB::statement('ALTER TABLE universities ADD FULLTEXT fulltext_name (name)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('universities');
    }
};
