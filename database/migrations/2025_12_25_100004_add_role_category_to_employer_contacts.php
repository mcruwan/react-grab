<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds role_category field discovered from visual inspection of actual QS survey.
     * This field was missing from the original documentation but is present on Page 2.
     * 
     * Options:
     * - C-level (eg. CEO, CFO, CTO, COO, etc)
     * - Director
     * - Human Resources / Recruitment
     * - Manager
     * - Consultant / Advisor
     * - Analyst / Specialist
     * - Administrator / Coordinator
     */
    public function up(): void
    {
        Schema::table('employer_contacts', function (Blueprint $table) {
            // Role category - describes the respondent's role in the organization
            // Added after 'email' to group with other personal information fields
            $table->string('role_category')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employer_contacts', function (Blueprint $table) {
            $table->dropColumn('role_category');
        });
    }
};

