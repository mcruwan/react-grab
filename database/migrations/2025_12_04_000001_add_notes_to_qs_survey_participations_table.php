<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds notes field for storing any additional context about the participation.
     */
    public function up(): void
    {
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('unique_survey_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qs_survey_participations', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
    }
};

