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
            // Store voting data as JSON
            // Structure:
            // {
            //   "broad_subject_voting": {
            //     "domestic": ["University 1", "University 2", ...],
            //     "international": ["University 1", "University 2", ...],
            //     "other_commended": "Free text"
            //   },
            //   "specific_subject_voting": {
            //     "subject_key": {
            //       "institutions": ["University 1", "University 2", ...],
            //       "other_commended": "Free text"
            //     }
            //   },
            //   "business_school_voting": ["School 1", "School 2", ...],
            //   "displayed_universities": {
            //     "domestic": ["University 1", "University 2", ...],
            //     "international": ["University 1", "University 2", ...]
            //   }
            // }
            $table->json('voting_data')->nullable()->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            $table->dropColumn('voting_data');
        });
    }
};
