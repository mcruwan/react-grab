<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Fix country data that uses full names instead of ISO codes.
     * This fixes duplicate entries in country dropdowns.
     */
    public function up(): void
    {
        // Define mappings from full names to ISO codes
        $countryMappings = [
            'India' => 'IN',
            'Bulgaria' => 'BG',
        ];

        // Fix universities table
        foreach ($countryMappings as $fullName => $code) {
            DB::table('universities')
                ->where('country', $fullName)
                ->update(['country' => $code]);
        }

        // Fix academics table
        foreach ($countryMappings as $fullName => $code) {
            DB::table('academics')
                ->where('country', $fullName)
                ->update(['country' => $code]);
        }

        // Clear cache if possible
        try {
            \Illuminate\Support\Facades\Cache::forget('university_countries');
        } catch (\Exception $e) {
            // Cache clearing may fail in migration context, that's ok
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optionally revert back to full names (not recommended)
        // We'll leave this empty as we don't want to revert to incorrect data
    }
};
