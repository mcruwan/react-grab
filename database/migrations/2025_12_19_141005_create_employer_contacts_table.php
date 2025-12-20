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
        Schema::create('employer_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->constrained()->onDelete('cascade');

            // Personal Info
            $table->string('given_name');
            $table->string('family_name');
            $table->string('email')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('country')->nullable();
            $table->string('state_province')->nullable();
            $table->string('gender')->nullable();

            // Education
            $table->string('highest_education')->nullable();
            $table->foreignId('graduated_from_university_id')->nullable()->constrained('universities');
            $table->string('masters_graduation_timing')->nullable();

            // Role Info
            $table->boolean('manages_staff')->nullable();

            // Multi-select fields (JSON)
            $table->json('industries')->nullable();
            $table->json('hiring_decision_levels')->nullable();
            $table->json('recruitment_regions')->nullable();
            $table->json('graduate_business_programs')->nullable();
            $table->json('preferred_disciplines')->nullable();
            $table->json('hiring_functions')->nullable();
            $table->json('occupational_categories')->nullable();
            $table->json('contact_preferences')->nullable();

            // Status
            $table->string('status')->default('active');
            $table->string('consent_status')->default('pending');
            $table->text('notes')->nullable();
            $table->string('source_recruitment_method')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('employer_id');
            $table->index('email');
            $table->index('country');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employer_contacts');
    }
};
