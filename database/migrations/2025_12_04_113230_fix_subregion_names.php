<?php

use App\Models\Region;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fix sub-region names that have "> " prefix.
     */
    public function up(): void
    {
        // Get all regions with "> " prefix and fix them
        $regionsToFix = Region::where('name', 'LIKE', '> %')->get();
        
        foreach ($regionsToFix as $region) {
            $region->name = trim(str_replace('>', '', $region->name));
            $region->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Not reversible - names should not have "> " prefix
    }
};
