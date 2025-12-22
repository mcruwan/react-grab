<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Changes the default value of contact_pref_future_surveys from false to true.
     * This makes "Yes, I would like to participate in future editions of the academic survey"
     * the default option for new academic records.
     * 
     * Also updates existing NULL records to true for consistency.
     */
    public function up(): void
    {
        // First, update any existing NULL values to true
        DB::table('academics')
            ->whereNull('contact_pref_future_surveys')
            ->update(['contact_pref_future_surveys' => true]);

        // Then, change the column default to true
        Schema::table('academics', function (Blueprint $table) {
            $table->boolean('contact_pref_future_surveys')
                ->default(true)
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Reverts the default value back to false.
     */
    public function down(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            $table->boolean('contact_pref_future_surveys')
                ->default(false)
                ->change();
        });
    }
};
