<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Add 6 new fields to employer_contacts table for QS Employer Survey alignment:
     * - engineering_specializations: Sub-specializations when Engineering discipline selected (Page 11)
     * - performing_arts_fields: Sub-fields when Performing Arts discipline selected (Page 11)
     * - art_design_fields: Sub-fields when Art & Design discipline selected (Page 11)
     * - computer_science_specializations: Sub-fields when Computer Science discipline selected (Page 11)
     * - business_admin_fields: Sub-fields when Business & Management discipline selected (Page 11)
     * - values_international_experience: Whether contact values international study experience (Page 19)
     */
    public function up(): void
    {
        Schema::table('employer_contacts', function (Blueprint $table) {
            // Sub-specialization fields (JSON arrays) - conditional based on preferred_disciplines
            $table->json('engineering_specializations')->nullable()->after('preferred_disciplines');
            $table->json('performing_arts_fields')->nullable()->after('engineering_specializations');
            $table->json('art_design_fields')->nullable()->after('performing_arts_fields');
            $table->json('computer_science_specializations')->nullable()->after('art_design_fields');
            $table->json('business_admin_fields')->nullable()->after('computer_science_specializations');
            
            // International experience value (Page 19)
            $table->boolean('values_international_experience')->nullable()->after('occupational_categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employer_contacts', function (Blueprint $table) {
            $table->dropColumn([
                'engineering_specializations',
                'performing_arts_fields',
                'art_design_fields',
                'computer_science_specializations',
                'business_admin_fields',
                'values_international_experience',
            ]);
        });
    }
};
