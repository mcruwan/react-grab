<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Remove state_province field from employers table.
     * This field is redundant with the country field and not actively used in business logic.
     */
    public function up(): void
    {
        Schema::table('employers', function (Blueprint $table) {
            $table->dropColumn('state_province');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employers', function (Blueprint $table) {
            $table->string('state_province')->nullable()->after('country');
        });
    }
};
