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
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            // Add academic_email_id column to track which email was used for each participation
            $table->foreignId('academic_email_id')->nullable()->after('participant_id')->constrained('academic_emails')->onDelete('set null');
            
            // Add index for performance
            $table->index('academic_email_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            // Drop foreign key and column
            $table->dropForeign(['academic_email_id']);
            $table->dropIndex(['academic_email_id']);
            $table->dropColumn('academic_email_id');
        });
    }
};
