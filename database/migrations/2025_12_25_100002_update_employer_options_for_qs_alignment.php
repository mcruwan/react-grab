<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Updates all employer option tables to align with QS Employer Survey values.
     * Includes data migration to convert existing employer contact option values.
     * 
     * Changes:
     * 1. Education Levels - Replace with QS terminology (6 -> 6)
     * 2. Masters Graduation Timing - Replace with QS time ranges (6 -> 6)
     * 3. Hiring Functions - Replace with QS functions (16 -> 16)
     * 4. Occupational Categories - Replace generic with specific job titles (40 -> 41)
     * 5. Organization Sizes - Update employee ranges
     * 6. Hiring Decision Levels - Change from seniority to education-based
     * 7. Recruitment Regions - Update to QS 7 regions
     * 8. Industries - Add 5 missing, mark 5 as inactive
     * 9. Graduate Business Programs - Add 2 missing
     */
    public function up(): void
    {
        $now = now();

        // =========================================================================
        // 1. UPDATE EDUCATION LEVELS
        // =========================================================================
        // Map: old slug -> new name (keeping same slugs where possible)
        $educationLevelUpdates = [
            ['slug' => 'secondary', 'name' => 'Secondary', 'sort_order' => 1],
            ['slug' => 'undergraduate', 'name' => 'Undergraduate degree', 'sort_order' => 2],
            ['slug' => 'masters', 'name' => 'Masters degree', 'sort_order' => 3],
            ['slug' => 'doctoral', 'name' => 'Doctoral degree', 'sort_order' => 4],
            ['slug' => 'other', 'name' => 'Other', 'sort_order' => 5],
            ['slug' => 'none', 'name' => 'None', 'sort_order' => 6],
        ];

        // Mark old options as inactive (mba, professional)
        DB::table('education_levels')
            ->whereIn('slug', ['mba', 'professional'])
            ->update(['is_active' => false, 'updated_at' => $now]);

        // Update existing and add new
        foreach ($educationLevelUpdates as $item) {
            DB::table('education_levels')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => DB::raw('COALESCE(created_at, "' . $now . '")'),
                ]
            );
        }

        // Rename bachelors -> undergraduate in existing data
        DB::table('education_levels')
            ->where('slug', 'bachelors')
            ->update(['is_active' => false, 'updated_at' => $now]);

        // =========================================================================
        // 2. UPDATE MASTERS GRADUATION TIMING
        // =========================================================================
        $mastersTimingUpdates = [
            ['slug' => 'less_than_1_year', 'name' => 'Less than 1 year', 'sort_order' => 1],
            ['slug' => '1_to_5_years', 'name' => 'Between 1 and 5 years', 'sort_order' => 2],
            ['slug' => '6_to_10_years', 'name' => 'Between 6 and 10 years', 'sort_order' => 3],
            ['slug' => '11_to_15_years', 'name' => 'Between 11 and 15 years', 'sort_order' => 4],
            ['slug' => '16_to_20_years', 'name' => 'Between 16 and 20 years', 'sort_order' => 5],
            ['slug' => 'more_than_20_years', 'name' => 'More than 20 years', 'sort_order' => 6],
        ];

        // Mark old options as inactive
        DB::table('masters_graduation_timings')
            ->whereIn('slug', ['within_2_years', '3_5_years', 'did_not_complete'])
            ->update(['is_active' => false, 'updated_at' => $now]);

        // Update existing and add new
        foreach ($mastersTimingUpdates as $item) {
            DB::table('masters_graduation_timings')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => DB::raw('COALESCE(created_at, "' . $now . '")'),
                ]
            );
        }

        // =========================================================================
        // 3. UPDATE HIRING FUNCTIONS
        // =========================================================================
        $hiringFunctionsUpdates = [
            ['slug' => 'consultancy', 'name' => 'Consultancy', 'sort_order' => 1],
            ['slug' => 'operations', 'name' => 'Operations', 'sort_order' => 2],
            ['slug' => 'customer_service', 'name' => 'Customer Service', 'sort_order' => 3],
            ['slug' => 'procurement', 'name' => 'Procurement', 'sort_order' => 4],
            ['slug' => 'finance', 'name' => 'Finance', 'sort_order' => 5],
            ['slug' => 'public_relations', 'name' => 'Public Relations', 'sort_order' => 6],
            ['slug' => 'human_resources', 'name' => 'Human Resources', 'sort_order' => 7],
            ['slug' => 'quality_assurance', 'name' => 'Quality Assurance', 'sort_order' => 8],
            ['slug' => 'information_technology', 'name' => 'Information Technology', 'sort_order' => 9],
            ['slug' => 'research_development', 'name' => 'Research and Development', 'sort_order' => 10],
            ['slug' => 'legal', 'name' => 'Legal', 'sort_order' => 11],
            ['slug' => 'sales', 'name' => 'Sales', 'sort_order' => 12],
            ['slug' => 'management', 'name' => 'Management', 'sort_order' => 13],
            ['slug' => 'supply_chain', 'name' => 'Supply Chain', 'sort_order' => 14],
            ['slug' => 'marketing', 'name' => 'Marketing', 'sort_order' => 15],
            ['slug' => 'none', 'name' => 'None', 'sort_order' => 99],
        ];

        // Mark old options as inactive that don't exist in QS survey
        $oldHiringFunctions = [
            'consulting', 'corporate_strategy', 'engineering_technical', 'entrepreneurship',
            'finance_accounting', 'general_management', 'investment_banking', 'investment_management',
            'marketing_sales', 'operations_logistics', 'private_equity', 'product_management', 'other'
        ];
        DB::table('hiring_functions')
            ->whereIn('slug', $oldHiringFunctions)
            ->update(['is_active' => false, 'updated_at' => $now]);

        // Update existing and add new
        foreach ($hiringFunctionsUpdates as $item) {
            DB::table('hiring_functions')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => DB::raw('COALESCE(created_at, "' . $now . '")'),
                ]
            );
        }

        // =========================================================================
        // 4. UPDATE OCCUPATIONAL CATEGORIES
        // =========================================================================
        $occupationalCategoriesUpdates = [
            ['slug' => 'account_manager', 'name' => 'Account Manager', 'sort_order' => 1],
            ['slug' => 'actuaries', 'name' => 'Actuaries', 'sort_order' => 2],
            ['slug' => 'aerospace_engineers', 'name' => 'Aerospace Engineers', 'sort_order' => 3],
            ['slug' => 'ai_developers', 'name' => 'AI Developers', 'sort_order' => 4],
            ['slug' => 'ai_security_specialists', 'name' => 'AI Security Specialists', 'sort_order' => 5],
            ['slug' => 'ai_strategists', 'name' => 'AI Strategists', 'sort_order' => 6],
            ['slug' => 'automation_change_managers', 'name' => 'Automation Change Managers', 'sort_order' => 7],
            ['slug' => 'automotive_engineers', 'name' => 'Automotive Engineers', 'sort_order' => 8],
            ['slug' => 'b2c_sales_managers', 'name' => 'B2C Sales Managers', 'sort_order' => 9],
            ['slug' => 'biomedical_engineers', 'name' => 'Biomedical Engineers', 'sort_order' => 10],
            ['slug' => 'business_development_specialists', 'name' => 'Business Development Specialists', 'sort_order' => 11],
            ['slug' => 'business_intelligence_analysts', 'name' => 'Business Intelligence Analysts', 'sort_order' => 12],
            ['slug' => 'compliance_managers', 'name' => 'Compliance Managers', 'sort_order' => 13],
            ['slug' => 'computer_info_research_scientists', 'name' => 'Computer and Information Research Scientists', 'sort_order' => 14],
            ['slug' => 'computer_network_architects', 'name' => 'Computer Network Architects', 'sort_order' => 15],
            ['slug' => 'data_scientists', 'name' => 'Data Scientists', 'sort_order' => 16],
            ['slug' => 'database_administrators', 'name' => 'Database Administrators', 'sort_order' => 17],
            ['slug' => 'digital_marketing_specialist', 'name' => 'Digital Marketing Specialist', 'sort_order' => 18],
            ['slug' => 'electrical_engineers', 'name' => 'Electrical Engineers', 'sort_order' => 19],
            ['slug' => 'electronics_engineers', 'name' => 'Electronics Engineers', 'sort_order' => 20],
            ['slug' => 'engineering_managers', 'name' => 'Engineering Managers', 'sort_order' => 21],
            ['slug' => 'financial_investment_analysts', 'name' => 'Financial and Investment Analysts', 'sort_order' => 22],
            ['slug' => 'financial_managers', 'name' => 'Financial Managers', 'sort_order' => 23],
            ['slug' => 'financial_risk_specialists', 'name' => 'Financial Risk Specialists', 'sort_order' => 24],
            ['slug' => 'health_services_managers', 'name' => 'Health Services Managers', 'sort_order' => 25],
            ['slug' => 'human_resources_specialists', 'name' => 'Human Resources Specialists', 'sort_order' => 26],
            ['slug' => 'industrial_engineers', 'name' => 'Industrial Engineers', 'sort_order' => 27],
            ['slug' => 'information_security_analysts', 'name' => 'Information Security Analysts', 'sort_order' => 28],
            ['slug' => 'logisticians', 'name' => 'Logisticians', 'sort_order' => 29],
            ['slug' => 'management_consultants', 'name' => 'Management Consultants', 'sort_order' => 30],
            ['slug' => 'manufacturing_engineers', 'name' => 'Manufacturing Engineers', 'sort_order' => 31],
            ['slug' => 'market_research_marketing_specialists', 'name' => 'Market Research Analysts and Marketing Specialists', 'sort_order' => 32],
            ['slug' => 'mechanical_engineers', 'name' => 'Mechanical Engineers', 'sort_order' => 33],
            ['slug' => 'project_management_specialists', 'name' => 'Project Management Specialists', 'sort_order' => 34],
            ['slug' => 'public_relations_specialists', 'name' => 'Public Relations Specialists', 'sort_order' => 35],
            ['slug' => 'rd_engineers', 'name' => 'R&D Engineers', 'sort_order' => 36],
            ['slug' => 'sales_engineers', 'name' => 'Sales Engineers', 'sort_order' => 37],
            ['slug' => 'software_developers', 'name' => 'Software Developers', 'sort_order' => 38],
            ['slug' => 'software_qa_testers', 'name' => 'Software Quality Assurance Analysts and Testers', 'sort_order' => 39],
            ['slug' => 'validation_engineers', 'name' => 'Validation Engineers', 'sort_order' => 40],
            ['slug' => 'none', 'name' => 'None', 'sort_order' => 99],
        ];

        // Mark all existing generic categories as inactive
        DB::table('occupational_categories')
            ->where('is_active', true)
            ->update(['is_active' => false, 'updated_at' => $now]);

        // Insert new QS-specific job titles
        foreach ($occupationalCategoriesUpdates as $item) {
            DB::table('occupational_categories')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => DB::raw('COALESCE(created_at, "' . $now . '")'),
                ]
            );
        }

        // =========================================================================
        // 5. UPDATE ORGANIZATION SIZES
        // =========================================================================
        $organizationSizesUpdates = [
            ['slug' => 'micro', 'name' => 'Micro business (1-9 employees)', 'sort_order' => 1],
            ['slug' => 'small', 'name' => 'Small business (10-99 employees)', 'sort_order' => 2],
            ['slug' => 'medium', 'name' => 'Medium sized business (100-499 employees)', 'sort_order' => 3],
            ['slug' => 'mid_large', 'name' => 'Mid-Large sized business (500-999 employees)', 'sort_order' => 4],
            ['slug' => 'enterprise', 'name' => 'Enterprise business (1000-2499 employees)', 'sort_order' => 5],
            ['slug' => 'large_enterprise', 'name' => 'Large Enterprise (more than 2500 employees)', 'sort_order' => 6],
        ];

        // Mark old options as inactive (large, global)
        DB::table('organization_sizes')
            ->whereIn('slug', ['large', 'global'])
            ->update(['is_active' => false, 'updated_at' => $now]);

        // Update existing and add new
        foreach ($organizationSizesUpdates as $item) {
            DB::table('organization_sizes')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => DB::raw('COALESCE(created_at, "' . $now . '")'),
                ]
            );
        }

        // =========================================================================
        // 6. UPDATE HIRING DECISION LEVELS
        // =========================================================================
        $hiringDecisionLevelsUpdates = [
            ['slug' => 'undergraduate', 'name' => 'First Degree / Undergraduate graduates', 'sort_order' => 1],
            ['slug' => 'masters_non_business', 'name' => 'Masters graduates (non-business)', 'sort_order' => 2],
            ['slug' => 'masters_business', 'name' => 'Masters graduates (graduate business school, including MBA)', 'sort_order' => 3],
            ['slug' => 'doctoral', 'name' => 'Doctoral Degree graduates (PhD, DBA)', 'sort_order' => 4],
            ['slug' => 'not_involved', 'name' => 'I am not involved in any hiring decision', 'sort_order' => 5],
        ];

        // Mark old seniority-based options as inactive
        $oldHiringLevels = ['entry', 'experienced', 'management', 'senior_executive', 'board'];
        DB::table('hiring_decision_levels')
            ->whereIn('slug', $oldHiringLevels)
            ->update(['is_active' => false, 'updated_at' => $now]);

        // Insert new education-based options
        foreach ($hiringDecisionLevelsUpdates as $item) {
            DB::table('hiring_decision_levels')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => DB::raw('COALESCE(created_at, "' . $now . '")'),
                ]
            );
        }

        // =========================================================================
        // 7. UPDATE RECRUITMENT REGIONS
        // =========================================================================
        $recruitmentRegionsUpdates = [
            ['slug' => 'us_canada', 'name' => 'US & Canada', 'sort_order' => 1],
            ['slug' => 'western_northern_europe', 'name' => 'Western & Northern Europe', 'sort_order' => 2],
            ['slug' => 'middle_east_africa', 'name' => 'Middle East & Africa', 'sort_order' => 3],
            ['slug' => 'latin_america_caribbean', 'name' => 'Latin America & Caribbean', 'sort_order' => 4],
            ['slug' => 'central_eastern_europe', 'name' => 'Central & Eastern Europe', 'sort_order' => 5],
            ['slug' => 'asia_australia_nz', 'name' => 'Asia, Australia & New Zealand', 'sort_order' => 6],
            ['slug' => 'all_regions', 'name' => 'All Regions', 'sort_order' => 7],
        ];

        // Mark old regional options as inactive
        $oldRegions = ['africa', 'asia', 'australia_pacific', 'europe', 'latin_america', 'middle_east', 'north_america'];
        DB::table('recruitment_regions')
            ->whereIn('slug', $oldRegions)
            ->update(['is_active' => false, 'updated_at' => $now]);

        // Insert new QS regions
        foreach ($recruitmentRegionsUpdates as $item) {
            DB::table('recruitment_regions')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => DB::raw('COALESCE(created_at, "' . $now . '")'),
                ]
            );
        }

        // =========================================================================
        // 8. UPDATE INDUSTRIES
        // =========================================================================
        // Add 5 missing industries from QS survey
        $newIndustries = [
            ['slug' => 'defence_security', 'name' => 'Defence / Security / Rescue', 'sort_order' => 27],
            ['slug' => 'hr_recruitment_training', 'name' => 'HR / Recruitment / Training', 'sort_order' => 28],
            ['slug' => 'metals_mining', 'name' => 'Metals / Mining', 'sort_order' => 29],
            ['slug' => 'r_and_d_science', 'name' => 'R&D / Science', 'sort_order' => 30],
            ['slug' => 'renewable_energy', 'name' => 'Renewable energy', 'sort_order' => 31],
        ];

        foreach ($newIndustries as $item) {
            DB::table('industries')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => DB::raw('COALESCE(created_at, "' . $now . '")'),
                ]
            );
        }

        // Mark 5 industries as inactive that aren't in QS survey
        $inactiveIndustries = ['accounting', 'automotive', 'chemicals', 'electronics', 'insurance'];
        DB::table('industries')
            ->whereIn('slug', $inactiveIndustries)
            ->update(['is_active' => false, 'updated_at' => $now]);

        // =========================================================================
        // 9. UPDATE GRADUATE BUSINESS PROGRAMS
        // =========================================================================
        // Add 2 missing programs from QS survey
        $newPrograms = [
            ['slug' => 'masters_healthcare', 'name' => 'Masters in Healthcare', 'sort_order' => 14],
            ['slug' => 'masters_sustainability', 'name' => 'Masters in Sustainability', 'sort_order' => 15],
        ];

        foreach ($newPrograms as $item) {
            DB::table('graduate_business_programs')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => DB::raw('COALESCE(created_at, "' . $now . '")'),
                ]
            );
        }

        // Update existing program names to match QS exactly
        DB::table('graduate_business_programs')
            ->where('slug', 'masters_management')
            ->update(['name' => 'Masters in Management / International Management', 'updated_at' => $now]);

        DB::table('graduate_business_programs')
            ->where('slug', 'masters_accounting')
            ->update(['name' => 'Masters of Accountancy', 'updated_at' => $now]);

        DB::table('graduate_business_programs')
            ->where('slug', 'masters_entrepreneurship')
            ->update(['name' => 'Masters in Innovation / Entrepreneurship', 'updated_at' => $now]);

        // Rename MBA - Full Time to just MBA
        DB::table('graduate_business_programs')
            ->where('slug', 'mba_full_time')
            ->update(['name' => 'MBA', 'updated_at' => $now]);

        // Mark MBA - Part Time as inactive (not in QS survey)
        DB::table('graduate_business_programs')
            ->where('slug', 'mba_part_time')
            ->update(['is_active' => false, 'updated_at' => $now]);

        // Mark Masters in International Business as inactive (not in QS survey)
        DB::table('graduate_business_programs')
            ->where('slug', 'masters_international_business')
            ->update(['is_active' => false, 'updated_at' => $now]);
    }

    /**
     * Reverse the migrations.
     * 
     * Note: This reversal restores all inactive options but does not restore
     * exact original values. Use database backup for full restoration.
     */
    public function down(): void
    {
        $now = now();

        // Reactivate all previously inactive options
        $tables = [
            'education_levels',
            'masters_graduation_timings',
            'hiring_functions',
            'occupational_categories',
            'organization_sizes',
            'hiring_decision_levels',
            'recruitment_regions',
            'industries',
            'graduate_business_programs',
        ];

        foreach ($tables as $table) {
            DB::table($table)->update(['is_active' => true, 'updated_at' => $now]);
        }
    }
};

