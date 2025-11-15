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
        Schema::create('academics', function (Blueprint $table) {
            $table->id();
            
            // Basic Info (NO email field - emails in separate table)
            $table->string('given_name')->index();
            $table->string('family_name')->index();
            $table->enum('title', ['mr', 'ms', 'mrs', 'dr', 'prof'])->nullable();
            $table->enum('gender', ['male', 'female', 'other', 'prefer_not_to_say'])->nullable();
            $table->string('country')->index();
            $table->string('phone_number')->nullable();
            $table->string('preferred_language')->nullable();
            $table->string('profile_photo')->nullable();
            
            // Professional Info
            $table->string('department')->nullable();
            $table->string('job_title')->nullable();
            $table->string('job_classification')->nullable();
            $table->enum('academic_rank', [
                'assistant_professor',
                'associate_professor',
                'full_professor',
                'lecturer',
                'senior_lecturer',
                'researcher',
                'postdoc',
                'other'
            ])->nullable();
            $table->string('location')->nullable();
            $table->foreignId('university_id')->nullable()->index()->constrained('universities')->onDelete('set null');
            $table->integer('years_in_academia')->nullable()->index();
            
            // Regional/Subject Info
            $table->enum('regional_knowledge', [
                'americas',
                'asia',
                'australia_new_zealand',
                'europe',
                'middle_east_africa',
                'all_regions'
            ])->nullable()->index();
            $table->enum('broad_subject_category', [
                'arts_humanities',
                'engineering_technology',
                'life_sciences_medicine',
                'natural_sciences',
                'social_sciences_management'
            ])->nullable()->index();
            $table->string('specific_subject_1')->nullable();
            $table->string('specific_subject_2')->nullable();
            
            // Specialization
            $table->text('specialized_in')->nullable();
            $table->boolean('research')->default(false)->index();
            $table->boolean('teaching')->default(false)->index();
            $table->boolean('administration')->default(false);
            $table->boolean('other')->default(false);
            
            // Academic Identity
            $table->string('orcid_id')->nullable()->unique();
            $table->string('website_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->integer('publications_count')->nullable();
            $table->integer('h_index')->nullable();
            
            // Survey Management
            $table->enum('status', ['active', 'inactive', 'do_not_contact'])->default('active')->index();
            $table->string('source_recruitment_method')->nullable();
            $table->enum('consent_status', ['consent_given', 'withdrawn', 'pending'])->default('pending')->index();
            $table->date('last_contacted_date')->nullable()->index();
            $table->integer('survey_participation_count')->default(0);
            
            // Additional
            $table->text('influenced_decision')->nullable();
            $table->enum('social_engagement', [
                'strongly_agree',
                'agree',
                'neutral',
                'disagree',
                'strongly_disagree'
            ])->nullable();
            $table->text('notes')->nullable();
            
            // Soft Deletes
            $table->softDeletes()->index();
            
            // Timestamps
            $table->timestamps();
            
            // Composite Indexes for performance
            $table->index(['given_name', 'family_name', 'university_id']);
            $table->index(['university_id', 'status']);
            $table->index(['country', 'status']);
            $table->index(['regional_knowledge', 'broad_subject_category']);
        });
        
        // Add fulltext indexes for fast search (MySQL specific)
        DB::statement('ALTER TABLE academics ADD FULLTEXT fulltext_names (given_name, family_name)');
        DB::statement('ALTER TABLE academics ADD FULLTEXT fulltext_specialized (specialized_in)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academics');
    }
};
