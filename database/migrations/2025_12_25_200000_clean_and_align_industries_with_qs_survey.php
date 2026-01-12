<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration cleans up and aligns industries with the exact QS Employer Survey (Page 5).
     * 
     * QS Survey has 27 industries with specific naming that must match exactly.
     * This migration deactivates all existing industries and creates/updates the correct 27.
     */
    public function up(): void
    {
        $now = now();

        // =========================================================================
        // STEP 1: Deactivate ALL existing industries
        // =========================================================================
        DB::table('industries')->update([
            'is_active' => false,
            'updated_at' => $now,
        ]);

        // =========================================================================
        // STEP 2: Create/Update the 27 QS Employer Survey Industries (Page 5)
        // =========================================================================
        // These names match EXACTLY as they appear in the QS Employer Survey
        $qsIndustries = [
            ['slug' => 'agriculture_fishing_forestry', 'name' => 'Agriculture / Fishing / Forestry', 'sort_order' => 1],
            ['slug' => 'construction_real_estate', 'name' => 'Construction / Real Estate', 'sort_order' => 2],
            ['slug' => 'consulting_professional_services', 'name' => 'Consulting / Professional Services', 'sort_order' => 3],
            ['slug' => 'consumer_goods', 'name' => 'Consumer Goods', 'sort_order' => 4],
            ['slug' => 'defence_security_rescue', 'name' => 'Defence / Security / Rescue', 'sort_order' => 5],
            ['slug' => 'education', 'name' => 'Education', 'sort_order' => 6],
            ['slug' => 'engineering', 'name' => 'Engineering', 'sort_order' => 7],
            ['slug' => 'entertainment_leisure', 'name' => 'Entertainment / Leisure', 'sort_order' => 8],
            ['slug' => 'finance_banking', 'name' => 'Finance / Banking', 'sort_order' => 9],
            ['slug' => 'government_public_sector', 'name' => 'Government / Public sector', 'sort_order' => 10],
            ['slug' => 'health_medical', 'name' => 'Health / Medical', 'sort_order' => 11],
            ['slug' => 'hospitality_travel_tourism', 'name' => 'Hospitality / Travel / Tourism', 'sort_order' => 12],
            ['slug' => 'hr_recruitment_training', 'name' => 'HR / Recruitment / Training', 'sort_order' => 13],
            ['slug' => 'law', 'name' => 'Law', 'sort_order' => 14],
            ['slug' => 'logistics_transportation', 'name' => 'Logistics / Transportation', 'sort_order' => 15],
            ['slug' => 'manufacturing', 'name' => 'Manufacturing', 'sort_order' => 16],
            ['slug' => 'media_advertising', 'name' => 'Media / Advertising', 'sort_order' => 17],
            ['slug' => 'metals_mining', 'name' => 'Metals / Mining', 'sort_order' => 18],
            ['slug' => 'non_profit_charity', 'name' => 'Non-profit / Charity', 'sort_order' => 19],
            ['slug' => 'oil_gas', 'name' => 'Oil & Gas', 'sort_order' => 20],
            ['slug' => 'pharma_biotech', 'name' => 'Pharma / Biotech', 'sort_order' => 21],
            ['slug' => 'r_and_d_science', 'name' => 'R&D / Science', 'sort_order' => 22],
            ['slug' => 'renewable_energy', 'name' => 'Renewable energy', 'sort_order' => 23],
            ['slug' => 'retail_wholesale', 'name' => 'Retail / Wholesale', 'sort_order' => 24],
            ['slug' => 'technology', 'name' => 'Technology', 'sort_order' => 25],
            ['slug' => 'telecoms', 'name' => 'Telecoms', 'sort_order' => 26],
            ['slug' => 'utilities', 'name' => 'Utilities', 'sort_order' => 27],
        ];

        foreach ($qsIndustries as $industry) {
            DB::table('industries')->updateOrInsert(
                ['slug' => $industry['slug']],
                [
                    'name' => $industry['name'],
                    'sort_order' => $industry['sort_order'],
                    'is_active' => true,
                    'description' => null,
                    'updated_at' => $now,
                    'created_at' => DB::raw('COALESCE(created_at, "' . $now . '")'),
                ]
            );
        }

        // =========================================================================
        // STEP 3: Update any existing employer records with old slugs to new slugs
        // =========================================================================
        $slugMappings = [
            // Old slug => New slug
            'agriculture' => 'agriculture_fishing_forestry',
            'construction_property' => 'construction_real_estate',
            'management_consulting' => 'consulting_professional_services',
            'defence_security' => 'defence_security_rescue',
            'engineering_industrial' => 'engineering',
            'media_entertainment' => 'entertainment_leisure', // Note: This is ambiguous - could also be media_advertising
            'banking_financial' => 'finance_banking',
            'government_public' => 'government_public_sector',
            'healthcare' => 'health_medical',
            'hospitality_leisure' => 'hospitality_travel_tourism',
            'legal' => 'law',
            'logistics_transport' => 'logistics_transportation',
            'ngo_nonprofit' => 'non_profit_charity',
            'oil_gas' => 'oil_gas', // Same slug, but keeping for completeness
            'pharmaceuticals' => 'pharma_biotech',
            'r_and_d_science' => 'r_and_d_science', // Same slug
            'renewable_energy' => 'renewable_energy', // Same slug
            'retail' => 'retail_wholesale',
            'it_technology' => 'technology',
            'telecommunications' => 'telecoms',
            'energy_utilities' => 'utilities',
        ];

        foreach ($slugMappings as $oldSlug => $newSlug) {
            DB::table('employers')
                ->where('main_industry', $oldSlug)
                ->update([
                    'main_industry' => $newSlug,
                    'updated_at' => $now,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is a cleanup operation.
        // Rolling back would restore previous state which was incorrect.
        // Manual intervention would be required to restore previous data.
        
        // Mark all QS-aligned industries as inactive
        $qsSlugs = [
            'agriculture_fishing_forestry',
            'construction_real_estate',
            'consulting_professional_services',
            'consumer_goods',
            'defence_security_rescue',
            'education',
            'engineering',
            'entertainment_leisure',
            'finance_banking',
            'government_public_sector',
            'health_medical',
            'hospitality_travel_tourism',
            'hr_recruitment_training',
            'law',
            'logistics_transportation',
            'manufacturing',
            'media_advertising',
            'metals_mining',
            'non_profit_charity',
            'oil_gas',
            'pharma_biotech',
            'r_and_d_science',
            'renewable_energy',
            'retail_wholesale',
            'technology',
            'telecoms',
            'utilities',
        ];

        DB::table('industries')
            ->whereIn('slug', $qsSlugs)
            ->update(['is_active' => false]);
    }
};



















