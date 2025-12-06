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
        Schema::table('university_rankings', function (Blueprint $table) {
            // Drop the existing unique constraint
            $table->dropUnique('uni_provider_year_unique');
            
            // Make year nullable
            $table->year('year')->nullable()->change();
            
            // Note: We don't re-add the unique constraint because null years 
            // should be allowed (multiple placeholder rankings per provider)
            // The validation will handle uniqueness for non-null years
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('university_rankings', function (Blueprint $table) {
            // Make year required again
            $table->year('year')->nullable(false)->change();
            
            // Re-add the unique constraint
            $table->unique(['university_id', 'ranking_provider_id', 'year'], 'uni_provider_year_unique');
        });
    }
};
