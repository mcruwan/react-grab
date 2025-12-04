<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds new fields to academics table for QS Survey alignment:
     * - state_province: For USA/China academics (conditional in QS survey)
     * - subject_sub_specializations: JSON field for subject sub-specializations
     */
    public function up(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            // State/Province field for USA and China academics
            // Conditional field in QS survey based on country selection
            $table->string('state_province')->nullable()->after('expertise_region');
            
            // Subject sub-specializations stored as JSON
            // Format: {"computer_science": ["artificial_intelligence", "data_science"], "business_management": ["marketing"]}
            $table->json('subject_sub_specializations')->nullable()->after('specific_subject_2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            $table->dropColumn(['state_province', 'subject_sub_specializations']);
        });
    }
};

