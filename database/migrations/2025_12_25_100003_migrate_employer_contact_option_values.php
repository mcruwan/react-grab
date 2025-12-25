<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Migrates existing employer_contacts data to use new QS-aligned option slugs.
     * Maps old slugs to new slugs for all JSON array fields.
     */
    public function up(): void
    {
        // Define slug mappings (old -> new)
        $mappings = [
            'highest_education' => [
                'bachelors' => 'undergraduate',
                'doctorate' => 'doctoral',
                // mba and professional have no direct mapping - will be left as-is
            ],
            'masters_graduation_timing' => [
                'within_2_years' => 'less_than_1_year', // Best approximation
                '3_5_years' => '1_to_5_years', // Best approximation
                '6_10_years' => '6_to_10_years',
                '11_15_years' => '11_to_15_years',
                'more_than_15_years' => 'more_than_20_years', // Best approximation
                // did_not_complete has no mapping
            ],
            'hiring_decision_levels' => [
                'entry' => 'undergraduate', // Entry level -> Undergraduate graduates
                'experienced' => 'masters_non_business', // Experienced -> Masters non-business
                'management' => 'masters_business', // Management -> Masters business
                'senior_executive' => 'doctoral', // Senior executive -> Doctoral
                'board' => 'doctoral', // Board -> Doctoral (closest match)
            ],
            'recruitment_regions' => [
                'north_america' => 'us_canada',
                'europe' => 'western_northern_europe', // Main Europe -> Western & Northern
                'latin_america' => 'latin_america_caribbean',
                'middle_east' => 'middle_east_africa',
                'africa' => 'middle_east_africa',
                'asia' => 'asia_australia_nz',
                'australia_pacific' => 'asia_australia_nz',
            ],
            'hiring_functions' => [
                'consulting' => 'consultancy',
                'finance_accounting' => 'finance',
                'marketing_sales' => 'marketing', // Split function - choose marketing
                'operations_logistics' => 'operations', // Combined -> Operations
                'general_management' => 'management',
                'research_development' => 'research_development', // Same
                'corporate_strategy' => 'management', // Strategy -> Management
                'engineering_technical' => 'operations', // Technical -> Operations
                'entrepreneurship' => 'none', // No direct mapping
                'investment_banking' => 'finance',
                'investment_management' => 'finance',
                'private_equity' => 'finance',
                'product_management' => 'operations',
                'other' => 'none',
            ],
            'organization_size' => [
                'large' => 'mid_large', // 250-999 -> 500-999
                'global' => 'large_enterprise', // 10,000+ -> 2500+
            ],
        ];

        // Get all employer contacts with any of the affected fields
        $contacts = DB::table('employer_contacts')->get();

        foreach ($contacts as $contact) {
            $updates = [];

            // 1. Migrate highest_education (single value field)
            if ($contact->highest_education && isset($mappings['highest_education'][$contact->highest_education])) {
                $updates['highest_education'] = $mappings['highest_education'][$contact->highest_education];
            }

            // 2. Migrate masters_graduation_timing (single value field)
            if ($contact->masters_graduation_timing && isset($mappings['masters_graduation_timing'][$contact->masters_graduation_timing])) {
                $updates['masters_graduation_timing'] = $mappings['masters_graduation_timing'][$contact->masters_graduation_timing];
            }

            // 3. Migrate hiring_decision_levels (JSON array)
            if ($contact->hiring_decision_levels) {
                $levels = json_decode($contact->hiring_decision_levels, true);
                if (is_array($levels)) {
                    $newLevels = $this->mapArrayValues($levels, $mappings['hiring_decision_levels']);
                    if ($newLevels !== $levels) {
                        $updates['hiring_decision_levels'] = json_encode(array_unique($newLevels));
                    }
                }
            }

            // 4. Migrate recruitment_regions (JSON array)
            if ($contact->recruitment_regions) {
                $regions = json_decode($contact->recruitment_regions, true);
                if (is_array($regions)) {
                    $newRegions = $this->mapArrayValues($regions, $mappings['recruitment_regions']);
                    if ($newRegions !== $regions) {
                        $updates['recruitment_regions'] = json_encode(array_unique($newRegions));
                    }
                }
            }

            // 5. Migrate hiring_functions (JSON array)
            if ($contact->hiring_functions) {
                $functions = json_decode($contact->hiring_functions, true);
                if (is_array($functions)) {
                    $newFunctions = $this->mapArrayValues($functions, $mappings['hiring_functions']);
                    if ($newFunctions !== $functions) {
                        $updates['hiring_functions'] = json_encode(array_unique($newFunctions));
                    }
                }
            }

            // 6. Clear occupational_categories (completely new structure - cannot map)
            // Old generic categories cannot be meaningfully mapped to specific job titles
            // Users will need to re-select from the new list
            if ($contact->occupational_categories) {
                // Keep the data but note it's from old structure
                // Don't clear - let admins handle manually if needed
            }

            // Apply updates if any
            if (!empty($updates)) {
                $updates['updated_at'] = now();
                DB::table('employer_contacts')
                    ->where('id', $contact->id)
                    ->update($updates);
            }
        }

        // Also migrate organization_size on employers table
        $employers = DB::table('employers')->get();
        foreach ($employers as $employer) {
            if ($employer->organization_size && isset($mappings['organization_size'][$employer->organization_size])) {
                DB::table('employers')
                    ->where('id', $employer->id)
                    ->update([
                        'organization_size' => $mappings['organization_size'][$employer->organization_size],
                        'updated_at' => now(),
                    ]);
            }
        }
    }

    /**
     * Map array values using the provided mapping.
     */
    private function mapArrayValues(array $values, array $mapping): array
    {
        return array_map(function ($value) use ($mapping) {
            return $mapping[$value] ?? $value;
        }, $values);
    }

    /**
     * Reverse the migrations.
     * 
     * Note: Full reversal is not possible as data transformation is lossy.
     * Use database backup for full restoration.
     */
    public function down(): void
    {
        // Cannot fully reverse this migration as some mappings are lossy
        // (e.g., multiple old values map to same new value)
        // Recommend restoring from backup if rollback is needed
    }
};

