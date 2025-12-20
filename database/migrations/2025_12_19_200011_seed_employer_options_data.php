<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // Organization Sizes
        $organizationSizes = [
            ['slug' => 'micro', 'name' => 'Fewer than 10 employees', 'sort_order' => 1],
            ['slug' => 'small', 'name' => '10-49 employees', 'sort_order' => 2],
            ['slug' => 'medium', 'name' => '50-249 employees', 'sort_order' => 3],
            ['slug' => 'large', 'name' => '250-999 employees', 'sort_order' => 4],
            ['slug' => 'enterprise', 'name' => '1,000-9,999 employees', 'sort_order' => 5],
            ['slug' => 'global', 'name' => '10,000+ employees', 'sort_order' => 6],
        ];

        foreach ($organizationSizes as $item) {
            DB::table('organization_sizes')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Industries (27 options from QS survey)
        $industries = [
            ['slug' => 'accounting', 'name' => 'Accounting', 'sort_order' => 1],
            ['slug' => 'aerospace_defense', 'name' => 'Aerospace and Defense', 'sort_order' => 2],
            ['slug' => 'agriculture', 'name' => 'Agriculture', 'sort_order' => 3],
            ['slug' => 'automotive', 'name' => 'Automotive', 'sort_order' => 4],
            ['slug' => 'banking_financial', 'name' => 'Banking and Financial Services', 'sort_order' => 5],
            ['slug' => 'chemicals', 'name' => 'Chemicals', 'sort_order' => 6],
            ['slug' => 'construction_property', 'name' => 'Construction and Property', 'sort_order' => 7],
            ['slug' => 'consumer_goods', 'name' => 'Consumer Goods / FMCG', 'sort_order' => 8],
            ['slug' => 'education', 'name' => 'Education', 'sort_order' => 9],
            ['slug' => 'electronics', 'name' => 'Electronics / Electrical Equipment', 'sort_order' => 10],
            ['slug' => 'energy_utilities', 'name' => 'Energy and Utilities', 'sort_order' => 11],
            ['slug' => 'engineering_industrial', 'name' => 'Engineering and Industrial', 'sort_order' => 12],
            ['slug' => 'government_public', 'name' => 'Government / Public Sector', 'sort_order' => 13],
            ['slug' => 'healthcare', 'name' => 'Healthcare', 'sort_order' => 14],
            ['slug' => 'hospitality_leisure', 'name' => 'Hospitality and Leisure', 'sort_order' => 15],
            ['slug' => 'insurance', 'name' => 'Insurance', 'sort_order' => 16],
            ['slug' => 'it_technology', 'name' => 'IT and Technology', 'sort_order' => 17],
            ['slug' => 'legal', 'name' => 'Legal', 'sort_order' => 18],
            ['slug' => 'logistics_transport', 'name' => 'Logistics and Transport', 'sort_order' => 19],
            ['slug' => 'management_consulting', 'name' => 'Management Consulting', 'sort_order' => 20],
            ['slug' => 'media_entertainment', 'name' => 'Media and Entertainment', 'sort_order' => 21],
            ['slug' => 'ngo_nonprofit', 'name' => 'NGO/Non-profit', 'sort_order' => 22],
            ['slug' => 'oil_gas', 'name' => 'Oil and Gas', 'sort_order' => 23],
            ['slug' => 'pharmaceuticals', 'name' => 'Pharmaceuticals / Life Sciences', 'sort_order' => 24],
            ['slug' => 'retail', 'name' => 'Retail', 'sort_order' => 25],
            ['slug' => 'telecommunications', 'name' => 'Telecommunications', 'sort_order' => 26],
            ['slug' => 'other', 'name' => 'Other', 'sort_order' => 99],
        ];

        foreach ($industries as $item) {
            DB::table('industries')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Hiring Decision Levels
        $hiringDecisionLevels = [
            ['slug' => 'entry', 'name' => 'Entry level / Graduate level', 'sort_order' => 1],
            ['slug' => 'experienced', 'name' => 'Experienced non-management hire', 'sort_order' => 2],
            ['slug' => 'management', 'name' => 'Management level', 'sort_order' => 3],
            ['slug' => 'senior_executive', 'name' => 'Senior Executive level', 'sort_order' => 4],
            ['slug' => 'board', 'name' => 'Board level', 'sort_order' => 5],
        ];

        foreach ($hiringDecisionLevels as $item) {
            DB::table('hiring_decision_levels')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Recruitment Regions
        $recruitmentRegions = [
            ['slug' => 'africa', 'name' => 'Africa', 'sort_order' => 1],
            ['slug' => 'asia', 'name' => 'Asia', 'sort_order' => 2],
            ['slug' => 'australia_pacific', 'name' => 'Australia and the Pacific', 'sort_order' => 3],
            ['slug' => 'europe', 'name' => 'Europe', 'sort_order' => 4],
            ['slug' => 'latin_america', 'name' => 'Latin America', 'sort_order' => 5],
            ['slug' => 'middle_east', 'name' => 'Middle East', 'sort_order' => 6],
            ['slug' => 'north_america', 'name' => 'North America', 'sort_order' => 7],
        ];

        foreach ($recruitmentRegions as $item) {
            DB::table('recruitment_regions')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Graduate Business Programs
        $graduateBusinessPrograms = [
            ['slug' => 'mba_full_time', 'name' => 'MBA - Full Time', 'sort_order' => 1],
            ['slug' => 'mba_part_time', 'name' => 'MBA - Part Time', 'sort_order' => 2],
            ['slug' => 'executive_mba', 'name' => 'Executive MBA', 'sort_order' => 3],
            ['slug' => 'online_mba', 'name' => 'Online MBA', 'sort_order' => 4],
            ['slug' => 'masters_management', 'name' => 'Masters in Management', 'sort_order' => 5],
            ['slug' => 'masters_finance', 'name' => 'Masters in Finance', 'sort_order' => 6],
            ['slug' => 'masters_marketing', 'name' => 'Masters in Marketing', 'sort_order' => 7],
            ['slug' => 'masters_accounting', 'name' => 'Masters in Accounting', 'sort_order' => 8],
            ['slug' => 'masters_business_analytics', 'name' => 'Masters in Business Analytics', 'sort_order' => 9],
            ['slug' => 'masters_supply_chain', 'name' => 'Masters in Supply Chain Management', 'sort_order' => 10],
            ['slug' => 'masters_international_business', 'name' => 'Masters in International Business', 'sort_order' => 11],
            ['slug' => 'masters_hr', 'name' => 'Masters in Human Resource Management', 'sort_order' => 12],
            ['slug' => 'masters_entrepreneurship', 'name' => 'Masters in Entrepreneurship', 'sort_order' => 13],
            ['slug' => 'other_business_masters', 'name' => 'Other Business Masters', 'sort_order' => 99],
        ];

        foreach ($graduateBusinessPrograms as $item) {
            DB::table('graduate_business_programs')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Hiring Functions
        $hiringFunctions = [
            ['slug' => 'consulting', 'name' => 'Consulting', 'sort_order' => 1],
            ['slug' => 'corporate_strategy', 'name' => 'Corporate Strategy', 'sort_order' => 2],
            ['slug' => 'engineering_technical', 'name' => 'Engineering and Technical', 'sort_order' => 3],
            ['slug' => 'entrepreneurship', 'name' => 'Entrepreneurship', 'sort_order' => 4],
            ['slug' => 'finance_accounting', 'name' => 'Finance / Accounting', 'sort_order' => 5],
            ['slug' => 'general_management', 'name' => 'General Management', 'sort_order' => 6],
            ['slug' => 'human_resources', 'name' => 'Human Resources', 'sort_order' => 7],
            ['slug' => 'information_technology', 'name' => 'Information Technology', 'sort_order' => 8],
            ['slug' => 'investment_banking', 'name' => 'Investment Banking', 'sort_order' => 9],
            ['slug' => 'investment_management', 'name' => 'Investment Management', 'sort_order' => 10],
            ['slug' => 'marketing_sales', 'name' => 'Marketing / Sales', 'sort_order' => 11],
            ['slug' => 'operations_logistics', 'name' => 'Operations / Logistics / Supply Chain', 'sort_order' => 12],
            ['slug' => 'private_equity', 'name' => 'Private Equity / Venture Capital', 'sort_order' => 13],
            ['slug' => 'product_management', 'name' => 'Product Management', 'sort_order' => 14],
            ['slug' => 'research_development', 'name' => 'Research and Development', 'sort_order' => 15],
            ['slug' => 'other', 'name' => 'Other', 'sort_order' => 99],
        ];

        foreach ($hiringFunctions as $item) {
            DB::table('hiring_functions')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Education Levels
        $educationLevels = [
            ['slug' => 'secondary', 'name' => 'Secondary education', 'sort_order' => 1],
            ['slug' => 'bachelors', 'name' => "Bachelor's degree", 'sort_order' => 2],
            ['slug' => 'masters', 'name' => "Master's degree", 'sort_order' => 3],
            ['slug' => 'mba', 'name' => 'MBA', 'sort_order' => 4],
            ['slug' => 'doctorate', 'name' => 'Doctorate', 'sort_order' => 5],
            ['slug' => 'professional', 'name' => 'Professional qualification', 'sort_order' => 6],
        ];

        foreach ($educationLevels as $item) {
            DB::table('education_levels')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Masters Graduation Timing
        $mastersGraduationTimings = [
            ['slug' => 'within_2_years', 'name' => 'Within the last 2 years', 'sort_order' => 1],
            ['slug' => '3_5_years', 'name' => '3-5 years ago', 'sort_order' => 2],
            ['slug' => '6_10_years', 'name' => '6-10 years ago', 'sort_order' => 3],
            ['slug' => '11_15_years', 'name' => '11-15 years ago', 'sort_order' => 4],
            ['slug' => 'more_than_15_years', 'name' => 'More than 15 years ago', 'sort_order' => 5],
            ['slug' => 'did_not_complete', 'name' => 'Did not complete a Masters', 'sort_order' => 6],
        ];

        foreach ($mastersGraduationTimings as $item) {
            DB::table('masters_graduation_timings')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Occupational Categories (40 options)
        $occupationalCategories = [
            ['slug' => 'accounting_finance', 'name' => 'Accounting, banking and finance', 'sort_order' => 1],
            ['slug' => 'administrative', 'name' => 'Administrative', 'sort_order' => 2],
            ['slug' => 'agriculture_forestry', 'name' => 'Agriculture, horticulture and forestry', 'sort_order' => 3],
            ['slug' => 'architecture_planning', 'name' => 'Architecture and town planning', 'sort_order' => 4],
            ['slug' => 'armed_forces', 'name' => 'Armed forces and security', 'sort_order' => 5],
            ['slug' => 'arts_crafts', 'name' => 'Arts, crafts and design', 'sort_order' => 6],
            ['slug' => 'biosciences', 'name' => 'Biology, chemistry and biosciences', 'sort_order' => 7],
            ['slug' => 'computing', 'name' => 'Computing, IT and games', 'sort_order' => 8],
            ['slug' => 'construction', 'name' => 'Construction and building', 'sort_order' => 9],
            ['slug' => 'creative_media', 'name' => 'Creative arts, media and publishing', 'sort_order' => 10],
            ['slug' => 'education_teaching', 'name' => 'Education, teaching and academia', 'sort_order' => 11],
            ['slug' => 'electronics_electrical', 'name' => 'Electronics and electrical engineering', 'sort_order' => 12],
            ['slug' => 'energy_utilities', 'name' => 'Energy and utilities', 'sort_order' => 13],
            ['slug' => 'engineering_manufacturing', 'name' => 'Engineering and manufacturing', 'sort_order' => 14],
            ['slug' => 'environment_conservation', 'name' => 'Environment, conservation and sustainability', 'sort_order' => 15],
            ['slug' => 'fashion_textiles', 'name' => 'Fashion, textiles and clothing', 'sort_order' => 16],
            ['slug' => 'food_drink', 'name' => 'Food, drink and tobacco', 'sort_order' => 17],
            ['slug' => 'health_nursing', 'name' => 'Health, nursing and medical', 'sort_order' => 18],
            ['slug' => 'hospitality_events', 'name' => 'Hospitality, events and tourism', 'sort_order' => 19],
            ['slug' => 'hr_recruitment', 'name' => 'Human resources and recruitment', 'sort_order' => 20],
            ['slug' => 'insurance_pensions', 'name' => 'Insurance and pensions', 'sort_order' => 21],
            ['slug' => 'languages_linguistics', 'name' => 'Languages, translation and linguistics', 'sort_order' => 22],
            ['slug' => 'law_legal', 'name' => 'Law and legal services', 'sort_order' => 23],
            ['slug' => 'library_information', 'name' => 'Library and information services', 'sort_order' => 24],
            ['slug' => 'logistics_distribution', 'name' => 'Logistics, distribution and supply chain', 'sort_order' => 25],
            ['slug' => 'management_business', 'name' => 'Management and business', 'sort_order' => 26],
            ['slug' => 'marketing_advertising', 'name' => 'Marketing, advertising and PR', 'sort_order' => 27],
            ['slug' => 'materials_mining', 'name' => 'Materials, mining and metals', 'sort_order' => 28],
            ['slug' => 'pharmacy_pharmaceuticals', 'name' => 'Pharmacy and pharmaceuticals', 'sort_order' => 29],
            ['slug' => 'physical_sciences', 'name' => 'Physical and earth sciences', 'sort_order' => 30],
            ['slug' => 'politics_government', 'name' => 'Politics, government and public services', 'sort_order' => 31],
            ['slug' => 'property_real_estate', 'name' => 'Property and real estate', 'sort_order' => 32],
            ['slug' => 'psychology_social_care', 'name' => 'Psychology, social care and wellbeing', 'sort_order' => 33],
            ['slug' => 'retail_wholesale', 'name' => 'Retail and wholesale', 'sort_order' => 34],
            ['slug' => 'sales_customer_service', 'name' => 'Sales, customer service and buying', 'sort_order' => 35],
            ['slug' => 'sport_fitness', 'name' => 'Sport, fitness and leisure', 'sort_order' => 36],
            ['slug' => 'telecommunications', 'name' => 'Telecommunications', 'sort_order' => 37],
            ['slug' => 'transport_automotive', 'name' => 'Transport, automotive and aerospace', 'sort_order' => 38],
            ['slug' => 'veterinary_animal', 'name' => 'Veterinary and animal care', 'sort_order' => 39],
            ['slug' => 'other', 'name' => 'Other', 'sort_order' => 99],
        ];

        foreach ($occupationalCategories as $item) {
            DB::table('occupational_categories')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Employer Contact Statuses
        $employerContactStatuses = [
            ['slug' => 'active', 'name' => 'Active', 'sort_order' => 1],
            ['slug' => 'inactive', 'name' => 'Inactive', 'sort_order' => 2],
            ['slug' => 'do_not_contact', 'name' => 'Do Not Contact', 'sort_order' => 3],
        ];

        foreach ($employerContactStatuses as $item) {
            DB::table('employer_contact_statuses')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Employer Consent Statuses
        $employerConsentStatuses = [
            ['slug' => 'pending', 'name' => 'Pending', 'sort_order' => 1],
            ['slug' => 'granted', 'name' => 'Granted', 'sort_order' => 2],
            ['slug' => 'denied', 'name' => 'Denied', 'sort_order' => 3],
            ['slug' => 'withdrawn', 'name' => 'Withdrawn', 'sort_order' => 4],
        ];

        foreach ($employerConsentStatuses as $item) {
            DB::table('employer_consent_statuses')->insert([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // Truncate all seeded tables
        DB::table('employer_consent_statuses')->truncate();
        DB::table('employer_contact_statuses')->truncate();
        DB::table('occupational_categories')->truncate();
        DB::table('masters_graduation_timings')->truncate();
        DB::table('education_levels')->truncate();
        DB::table('hiring_functions')->truncate();
        DB::table('graduate_business_programs')->truncate();
        DB::table('recruitment_regions')->truncate();
        DB::table('hiring_decision_levels')->truncate();
        DB::table('industries')->truncate();
        DB::table('organization_sizes')->truncate();
    }
};
