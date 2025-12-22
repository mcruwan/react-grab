<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrate industry data from employer_contacts to employers
        // For each employer, take the first industry from any of their contacts
        DB::table('employers')->get()->each(function ($employer) {
            $firstIndustry = DB::table('employer_contacts')
                ->where('employer_id', $employer->id)
                ->whereNotNull('industries')
                ->value('industries');
            
            if ($firstIndustry) {
                $industries = json_decode($firstIndustry, true);
                if (!empty($industries) && is_array($industries)) {
                    DB::table('employers')
                        ->where('id', $employer->id)
                        ->update(['main_industry' => $industries[0]]);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Migrate industry data back from employers to employer_contacts
        // For each employer with a main_industry, set it on all their contacts
        DB::table('employers')->whereNotNull('main_industry')->get()->each(function ($employer) {
            $industryArray = json_encode([$employer->main_industry]);
            
            DB::table('employer_contacts')
                ->where('employer_id', $employer->id)
                ->update(['industries' => $industryArray]);
        });
    }
};
