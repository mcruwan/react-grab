<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds url_received_at field to track when the survey URL was received from the academic.
     */
    public function up(): void
    {
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            $table->date('url_received_at')->nullable()->after('unique_survey_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            $table->dropColumn('url_received_at');
        });
    }
};

