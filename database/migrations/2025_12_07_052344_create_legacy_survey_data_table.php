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
        Schema::create('legacy_survey_data', function (Blueprint $table) {
            $table->id();
            
            // Original 24 legacy fields
            $table->string('email')->nullable();
            $table->string('given_name')->nullable();
            $table->string('family_name')->nullable();
            $table->string('gender')->nullable();
            $table->string('title')->nullable();
            $table->string('job_title')->nullable();
            $table->string('job_classification')->nullable();
            $table->string('department')->nullable();
            $table->string('university_name')->nullable();
            $table->string('country')->nullable();
            $table->integer('years_in_academia')->nullable();
            $table->text('broad_subject_categories')->nullable(); // Can be multiple, comma-separated
            $table->string('specific_subject_1')->nullable();
            $table->string('specific_subject_2')->nullable();
            $table->text('specialized_in')->nullable();
            $table->string('regional_knowledge')->nullable();
            $table->boolean('research')->nullable();
            $table->boolean('teaching')->nullable();
            $table->boolean('administration')->nullable();
            $table->boolean('other')->nullable();
            $table->text('social_engagement')->nullable();
            $table->text('influenced_decision')->nullable();
            $table->text('signup_facility_other')->nullable();
            $table->string('url')->nullable();
            
            // Import tracking fields
            $table->enum('import_status', ['pending', 'imported', 'skipped', 'error'])->default('pending');
            $table->foreignId('imported_to_academic_id')->nullable()->constrained('academics')->onDelete('set null');
            $table->timestamp('imported_at')->nullable();
            $table->text('import_notes')->nullable();
            
            $table->timestamps();
            
            // Indexes for better performance
            $table->index('email');
            $table->index('university_name');
            $table->index('import_status');
            $table->index('imported_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legacy_survey_data');
    }
};
