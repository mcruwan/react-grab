<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add all countries from config that are missing in the database.
     */
    public function up(): void
    {
        $allCountries = config('academic_options.countries');
        $existingCodes = DB::table('countries')->pluck('code')->toArray();
        
        // Get the max sort_order to continue from there
        $maxOrder = DB::table('countries')->max('sort_order') ?? 0;
        
        $added = 0;
        foreach ($allCountries as $code => $name) {
            if (!in_array($code, $existingCodes)) {
                $maxOrder++;
                DB::table('countries')->insert([
                    'code' => $code,
                    'name' => $name,
                    'sort_order' => $maxOrder,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $added++;
            }
        }
        
        // Log how many were added
        if ($added > 0) {
            echo "Added {$added} missing countries.\n";
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We don't remove countries on rollback to preserve data integrity
    }
};

