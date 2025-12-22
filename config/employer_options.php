<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Organization Sizes
    |--------------------------------------------------------------------------
    */
    'sizes' => [
        'micro' => 'Fewer than 10 employees',
        'small' => '10-49 employees',
        'medium' => '50-249 employees',
        'large' => '250-999 employees',
        'enterprise' => '1,000-9,999 employees',
        'global' => '10,000+ employees',
    ],

    /*
    |--------------------------------------------------------------------------
    | Industries (27 options from QS survey)
    |--------------------------------------------------------------------------
    */
    'industries' => [
        'accounting' => 'Accounting',
        'aerospace_defense' => 'Aerospace and Defense',
        'agriculture' => 'Agriculture',
        'automotive' => 'Automotive',
        'banking_financial' => 'Banking and Financial Services',
        'chemicals' => 'Chemicals',
        'construction_property' => 'Construction and Property',
        'consumer_goods' => 'Consumer Goods / FMCG',
        'education' => 'Education',
        'electronics' => 'Electronics / Electrical Equipment',
        'energy_utilities' => 'Energy and Utilities',
        'engineering_industrial' => 'Engineering and Industrial',
        'government_public' => 'Government / Public Sector',
        'healthcare' => 'Healthcare',
        'hospitality_leisure' => 'Hospitality and Leisure',
        'insurance' => 'Insurance',
        'it_technology' => 'IT and Technology',
        'legal' => 'Legal',
        'logistics_transport' => 'Logistics and Transport',
        'management_consulting' => 'Management Consulting',
        'media_entertainment' => 'Media and Entertainment',
        'ngo_nonprofit' => 'NGO/Non-profit',
        'oil_gas' => 'Oil and Gas',
        'pharmaceuticals' => 'Pharmaceuticals / Life Sciences',
        'retail' => 'Retail',
        'telecommunications' => 'Telecommunications',
        'other' => 'Other',
    ],

    /*
    |--------------------------------------------------------------------------
    | Hiring Decision Levels
    |--------------------------------------------------------------------------
    */
    'hiring_decision_levels' => [
        'entry' => 'Entry level / Graduate level',
        'experienced' => 'Experienced non-management hire',
        'management' => 'Management level',
        'senior_executive' => 'Senior Executive level',
        'board' => 'Board level',
    ],

    /*
    |--------------------------------------------------------------------------
    | Recruitment Regions
    |--------------------------------------------------------------------------
    */
    'recruitment_regions' => [
        'africa' => 'Africa',
        'asia' => 'Asia',
        'australia_pacific' => 'Australia and the Pacific',
        'europe' => 'Europe',
        'latin_america' => 'Latin America',
        'middle_east' => 'Middle East',
        'north_america' => 'North America',
    ],

    /*
    |--------------------------------------------------------------------------
    | Graduate Business Programs
    |--------------------------------------------------------------------------
    */
    'graduate_business_programs' => [
        'mba_full_time' => 'MBA - Full Time',
        'mba_part_time' => 'MBA - Part Time',
        'executive_mba' => 'Executive MBA',
        'online_mba' => 'Online MBA',
        'masters_management' => 'Masters in Management',
        'masters_finance' => 'Masters in Finance',
        'masters_marketing' => 'Masters in Marketing',
        'masters_accounting' => 'Masters in Accounting',
        'masters_business_analytics' => 'Masters in Business Analytics',
        'masters_supply_chain' => 'Masters in Supply Chain Management',
        'masters_international_business' => 'Masters in International Business',
        'masters_hr' => 'Masters in Human Resource Management',
        'masters_entrepreneurship' => 'Masters in Entrepreneurship',
        'other_business_masters' => 'Other Business Masters',
    ],

    /*
    |--------------------------------------------------------------------------
    | Hiring Functions
    |--------------------------------------------------------------------------
    */
    'hiring_functions' => [
        'consulting' => 'Consulting',
        'corporate_strategy' => 'Corporate Strategy',
        'engineering_technical' => 'Engineering and Technical',
        'entrepreneurship' => 'Entrepreneurship',
        'finance_accounting' => 'Finance / Accounting',
        'general_management' => 'General Management',
        'human_resources' => 'Human Resources',
        'information_technology' => 'Information Technology',
        'investment_banking' => 'Investment Banking',
        'investment_management' => 'Investment Management',
        'marketing_sales' => 'Marketing / Sales',
        'operations_logistics' => 'Operations / Logistics / Supply Chain',
        'private_equity' => 'Private Equity / Venture Capital',
        'product_management' => 'Product Management',
        'research_development' => 'Research and Development',
        'other' => 'Other',
    ],

    /*
    |--------------------------------------------------------------------------
    | Education Levels
    |--------------------------------------------------------------------------
    */
    'education_levels' => [
        'secondary' => 'Secondary education',
        'bachelors' => "Bachelor's degree",
        'masters' => "Master's degree",
        'mba' => 'MBA',
        'doctorate' => 'Doctorate',
        'professional' => 'Professional qualification',
    ],

    /*
    |--------------------------------------------------------------------------
    | Masters Graduation Timing
    |--------------------------------------------------------------------------
    */
    'masters_graduation_timing' => [
        'within_2_years' => 'Within the last 2 years',
        '3_5_years' => '3-5 years ago',
        '6_10_years' => '6-10 years ago',
        '11_15_years' => '11-15 years ago',
        'more_than_15_years' => 'More than 15 years ago',
        'did_not_complete' => 'Did not complete a Masters',
    ],

    /*
    |--------------------------------------------------------------------------
    | Occupational Categories (40 options)
    |--------------------------------------------------------------------------
    */
    'occupational_categories' => [
        'accounting_finance' => 'Accounting, banking and finance',
        'administrative' => 'Administrative',
        'agriculture_forestry' => 'Agriculture, horticulture and forestry',
        'architecture_planning' => 'Architecture and town planning',
        'armed_forces' => 'Armed forces and security',
        'arts_crafts' => 'Arts, crafts and design',
        'biosciences' => 'Biology, chemistry and biosciences',
        'computing' => 'Computing, IT and games',
        'construction' => 'Construction and building',
        'creative_media' => 'Creative arts, media and publishing',
        'education_teaching' => 'Education, teaching and academia',
        'electronics_electrical' => 'Electronics and electrical engineering',
        'energy_utilities' => 'Energy and utilities',
        'engineering_manufacturing' => 'Engineering and manufacturing',
        'environment_conservation' => 'Environment, conservation and sustainability',
        'fashion_textiles' => 'Fashion, textiles and clothing',
        'food_drink' => 'Food, drink and tobacco',
        'health_nursing' => 'Health, nursing and medical',
        'hospitality_events' => 'Hospitality, events and tourism',
        'hr_recruitment' => 'Human resources and recruitment',
        'insurance_pensions' => 'Insurance and pensions',
        'languages_linguistics' => 'Languages, translation and linguistics',
        'law_legal' => 'Law and legal services',
        'library_information' => 'Library and information services',
        'logistics_distribution' => 'Logistics, distribution and supply chain',
        'management_business' => 'Management and business',
        'marketing_advertising' => 'Marketing, advertising and PR',
        'materials_mining' => 'Materials, mining and metals',
        'pharmacy_pharmaceuticals' => 'Pharmacy and pharmaceuticals',
        'physical_sciences' => 'Physical and earth sciences',
        'politics_government' => 'Politics, government and public services',
        'property_real_estate' => 'Property and real estate',
        'psychology_social_care' => 'Psychology, social care and wellbeing',
        'retail_wholesale' => 'Retail and wholesale',
        'sales_customer_service' => 'Sales, customer service and buying',
        'sport_fitness' => 'Sport, fitness and leisure',
        'telecommunications' => 'Telecommunications',
        'transport_automotive' => 'Transport, automotive and aerospace',
        'veterinary_animal' => 'Veterinary and animal care',
        'other' => 'Other',
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact Status Options
    |--------------------------------------------------------------------------
    */
    'statuses' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'do_not_contact' => 'Do Not Contact',
    ],

    /*
    |--------------------------------------------------------------------------
    | Consent Status Options
    |--------------------------------------------------------------------------
    */
    'consent_statuses' => [
        'pending' => 'Pending',
        'granted' => 'Granted',
        'denied' => 'Denied',
        'withdrawn' => 'Withdrawn',
    ],

    /*
    |--------------------------------------------------------------------------
    | Gender Options
    |--------------------------------------------------------------------------
    */
    'genders' => [
        'male' => 'Male',
        'female' => 'Female',
        'non_binary' => 'Non-binary',
        'prefer_not_to_say' => 'Prefer not to say',
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact Preferences (QS Survey Page 25)
    |--------------------------------------------------------------------------
    */
    'contact_preferences' => [
        'receive_insights' => 'Receive further insights from QS',
        'further_research' => 'Be contacted for further research',
        'future_surveys' => 'Participate in future editions of this survey',
    ],

    /*
    |--------------------------------------------------------------------------
    | Engineering Specializations (QS Survey Page 11 - Conditional)
    |--------------------------------------------------------------------------
    */
    'engineering_specializations' => [
        'aeronautical_aerospace' => 'Aeronautical & Aerospace',
        'chemical' => 'Chemical',
        'civil_structural' => 'Civil & Structural',
        'electrical_electronic' => 'Electrical & Electronic',
        'manufacturing' => 'Manufacturing',
        'mechanical' => 'Mechanical',
        'mineral_mining' => 'Mineral & Mining',
        'any' => 'Any',
    ],

    /*
    |--------------------------------------------------------------------------
    | Performing Arts Fields (QS Survey Page 11 - Conditional)
    |--------------------------------------------------------------------------
    */
    'performing_arts_fields' => [
        'dance' => 'Dance',
        'drama' => 'Drama',
        'film' => 'Film',
        'music' => 'Music',
        'other' => 'Other',
        'none' => 'None',
    ],

    /*
    |--------------------------------------------------------------------------
    | Art & Design Fields (QS Survey Page 11 - Conditional)
    |--------------------------------------------------------------------------
    */
    'art_design_fields' => [
        'fashion_design' => 'Fashion design',
        'graphic_design' => 'Graphic design',
        'painting' => 'Painting',
        'photography' => 'Photography',
        'printmaking' => 'Printmaking',
        'sculpture' => 'Sculpture',
        'ux_design' => 'User Experience Design',
        'other' => 'Other',
        'none' => 'None',
    ],

    /*
    |--------------------------------------------------------------------------
    | Computer Science Specializations (QS Survey Page 11 - Conditional)
    |--------------------------------------------------------------------------
    */
    'computer_science_specializations' => [
        'ai' => 'Artificial Intelligence',
        'data_analytics' => 'Data Analytics',
        'data_science' => 'Data Science',
        'hardware_architecture' => 'Hardware and Architecture',
        'information_systems' => 'Information Systems',
        'machine_learning' => 'Machine Learning',
        'software_engineering' => 'Software Engineering',
        'ux_design' => 'User Experience Design',
        'visual_computing_robotics' => 'Visual Computing & Robotics',
        'other' => 'Other',
        'any' => 'Any',
    ],

    /*
    |--------------------------------------------------------------------------
    | Business & Administration Fields (QS Survey Page 11 - Conditional)
    |--------------------------------------------------------------------------
    */
    'business_admin_fields' => [
        'accounting' => 'Accounting',
        'business_analytics' => 'Business Analytics',
        'entrepreneurship' => 'Entrepreneurship / Innovation',
        'finance_economics' => 'Finance / Economics',
        'healthcare' => 'Healthcare',
        'human_resources' => 'Human Resources',
        'international_trade' => 'International Trade',
        'leadership' => 'Leadership',
        'law' => 'Law',
        'management' => 'Management',
        'marketing' => 'Marketing',
        'operations' => 'Operations Management',
        'real_estate' => 'Real Estate',
        'strategy' => 'Strategy',
        'supply_chain' => 'Supply Chain',
        'sustainability' => 'Sustainability Management (CSR)',
        'technology' => 'Technology',
        'none' => 'None',
    ],
];
