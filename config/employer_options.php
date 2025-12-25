<?php

/**
 * Employer Survey Options Configuration
 * 
 * This file contains all option values used in the QS Employer Survey wizard.
 * Options are stored in both config and database tables for flexibility.
 * 
 * QS ALIGNMENT STATUS:
 * - Options marked with "(QS)" are aligned with the official QS Employer Survey
 * - Options marked with "(Legacy)" are kept for backwards compatibility
 * - The database stores authoritative values; this config is for reference
 * 
 * MIGRATION NOTE:
 * Run migrations to update database option tables to QS-aligned values.
 * See: database/migrations/2025_12_25_100002_update_employer_options_for_qs_alignment.php
 * 
 * @see docs/02_Domains/Surveys/Reference/EMPLOYER_SURVEY_GAP_ANALYSIS.md
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Organization Sizes (QS)
    |--------------------------------------------------------------------------
    | Updated to match QS Employer Survey employee ranges.
    | Database table: organization_sizes
    */
    'sizes' => [
        'micro' => 'Micro business (1-9 employees)',
        'small' => 'Small business (10-99 employees)',
        'medium' => 'Medium sized business (100-499 employees)',
        'mid_large' => 'Mid-Large sized business (500-999 employees)',
        'enterprise' => 'Enterprise business (1000-2499 employees)',
        'large_enterprise' => 'Large Enterprise (more than 2500 employees)',
    ],

    /*
    |--------------------------------------------------------------------------
    | Role Categories (QS - Page 2)
    |--------------------------------------------------------------------------
    | Respondent's role category in the organization.
    | This field was discovered during visual inspection of the actual QS survey.
    */
    'role_categories' => [
        'c_level' => 'C-level (eg. CEO, CFO, CTO, COO, etc)',
        'director' => 'Director',
        'hr_recruitment' => 'Human Resources / Recruitment',
        'manager' => 'Manager',
        'consultant_advisor' => 'Consultant / Advisor',
        'analyst_specialist' => 'Analyst / Specialist',
        'administrator_coordinator' => 'Administrator / Coordinator',
    ],

    /*
    |--------------------------------------------------------------------------
    | Industries (QS - 27 options)
    |--------------------------------------------------------------------------
    | Updated to match QS Employer Survey Page 5 exactly.
    | Database table: industries
    | These names match the exact wording from the QS Employer Survey.
    */
    'industries' => [
        'agriculture_fishing_forestry' => 'Agriculture / Fishing / Forestry',
        'construction_real_estate' => 'Construction / Real Estate',
        'consulting_professional_services' => 'Consulting / Professional Services',
        'consumer_goods' => 'Consumer Goods',
        'defence_security_rescue' => 'Defence / Security / Rescue',
        'education' => 'Education',
        'engineering' => 'Engineering',
        'entertainment_leisure' => 'Entertainment / Leisure',
        'finance_banking' => 'Finance / Banking',
        'government_public_sector' => 'Government / Public sector',
        'health_medical' => 'Health / Medical',
        'hospitality_travel_tourism' => 'Hospitality / Travel / Tourism',
        'hr_recruitment_training' => 'HR / Recruitment / Training',
        'law' => 'Law',
        'logistics_transportation' => 'Logistics / Transportation',
        'manufacturing' => 'Manufacturing',
        'media_advertising' => 'Media / Advertising',
        'metals_mining' => 'Metals / Mining',
        'non_profit_charity' => 'Non-profit / Charity',
        'oil_gas' => 'Oil & Gas',
        'pharma_biotech' => 'Pharma / Biotech',
        'r_and_d_science' => 'R&D / Science',
        'renewable_energy' => 'Renewable energy',
        'retail_wholesale' => 'Retail / Wholesale',
        'technology' => 'Technology',
        'telecoms' => 'Telecoms',
        'utilities' => 'Utilities',
    ],

    /*
    |--------------------------------------------------------------------------
    | Hiring Decision Levels (QS - Education-based)
    |--------------------------------------------------------------------------
    | Updated from seniority-based to education-based levels per QS survey.
    | Database table: hiring_decision_levels
    */
    'hiring_decision_levels' => [
        'undergraduate' => 'First Degree / Undergraduate graduates',
        'masters_non_business' => 'Masters graduates (non-business)',
        'masters_business' => 'Masters graduates (graduate business school, including MBA)',
        'doctoral' => 'Doctoral Degree graduates (PhD, DBA)',
        'not_involved' => 'I am not involved in any hiring decision',
    ],

    /*
    |--------------------------------------------------------------------------
    | Recruitment Regions (QS - 7 regions)
    |--------------------------------------------------------------------------
    | Updated to match QS Employer Survey region structure.
    | Database table: recruitment_regions
    */
    'recruitment_regions' => [
        'us_canada' => 'US & Canada',
        'western_northern_europe' => 'Western & Northern Europe',
        'middle_east_africa' => 'Middle East & Africa',
        'latin_america_caribbean' => 'Latin America & Caribbean',
        'central_eastern_europe' => 'Central & Eastern Europe',
        'asia_australia_nz' => 'Asia, Australia & New Zealand',
        'all_regions' => 'All Regions',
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
    | Education Levels (QS - 6 options)
    |--------------------------------------------------------------------------
    | Updated to match QS Employer Survey terminology.
    | Database table: education_levels
    */
    'education_levels' => [
        'secondary' => 'Secondary',
        'undergraduate' => 'Undergraduate degree',
        'masters' => 'Masters degree',
        'doctoral' => 'Doctoral degree',
        'other' => 'Other',
        'none' => 'None',
    ],

    /*
    |--------------------------------------------------------------------------
    | Masters Graduation Timing (QS - 6 options)
    |--------------------------------------------------------------------------
    | Updated to match QS Employer Survey time ranges.
    | Database table: masters_graduation_timings
    */
    'masters_graduation_timing' => [
        'less_than_1_year' => 'Less than 1 year',
        '1_to_5_years' => 'Between 1 and 5 years',
        '6_to_10_years' => 'Between 6 and 10 years',
        '11_to_15_years' => 'Between 11 and 15 years',
        '16_to_20_years' => 'Between 16 and 20 years',
        'more_than_20_years' => 'More than 20 years',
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
    | Preferred Disciplines (QS Survey Page 11)
    |--------------------------------------------------------------------------
    | 56 disciplines employers can select for recruitment preferences.
    | Selecting specific disciplines triggers conditional specialization questions.
    */
    'preferred_disciplines' => [
        'accounting_finance' => 'Accounting & Finance',
        'agriculture_forestry' => 'Agriculture & Forestry',
        'anatomy_physiology' => 'Anatomy & Physiology',
        'anthropology' => 'Anthropology',
        'archaeology' => 'Archaeology',
        'architecture_built_environment' => 'Architecture & Built Environment',
        'art_design' => 'Art & Design',
        'astronomy' => 'Astronomy',
        'biological_sciences' => 'Biological Sciences',
        'business_management' => 'Business & Management Studies',
        'chemistry' => 'Chemistry',
        'classics_ancient_history' => 'Classics & Ancient History',
        'communication_media' => 'Communication & Media Studies',
        'computer_science' => 'Computer Science & Info Systems',
        'dentistry' => 'Dentistry',
        'development_studies' => 'Development Studies',
        'earth_sciences' => 'Earth Sciences',
        'economics_econometrics' => 'Economics & Econometrics',
        'education' => 'Education',
        'engineering' => 'Engineering',
        'english_language_literature' => 'English Language & Literature',
        'environmental_sciences' => 'Environmental Sciences',
        'european_studies' => 'European studies',
        'fashion' => 'Fashion',
        'geography' => 'Geography',
        'history' => 'History',
        'history_art_architecture_design' => 'History of: Art; Architecture; Design',
        'hospitality_leisure' => 'Hospitality & Leisure Management',
        'law' => 'Law',
        'library_information' => 'Library & Information Management',
        'linguistics' => 'Linguistics',
        'marine_sciences' => 'Marine Sciences',
        'marketing' => 'Marketing',
        'materials_science' => 'Materials Science',
        'mathematics' => 'Mathematics',
        'medicine' => 'Medicine',
        'modern_languages' => 'Modern Languages',
        'music' => 'Music',
        'nursing' => 'Nursing',
        'performing_arts' => 'Performing Arts',
        'pharmacology' => 'Pharmacology',
        'pharmacy' => 'Pharmacy',
        'philosophy' => 'Philosophy',
        'physics' => 'Physics',
        'politics_international_studies' => 'Politics & International Studies',
        'psychology' => 'Psychology',
        'social_policy_administration' => 'Social Policy & Administration',
        'social_work' => 'Social Work',
        'sociology' => 'Sociology',
        'sports_related' => 'Sports-related Subjects',
        'statistics_operational_research' => 'Statistics & Operational Research',
        'theology' => 'Theology',
        'tourism' => 'Tourism',
        'veterinary_science' => 'Veterinary Science',
        'any_discipline' => 'Any Discipline',
        'other' => 'Other',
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

    /*
    |--------------------------------------------------------------------------
    | Skills Importance Ratings (QS Survey Page 15)
    |--------------------------------------------------------------------------
    | 19 skills that employers rate on a 3-point importance scale
    */
    'skills_importance' => [
        'active_learning' => 'Active learning',
        'teamwork' => 'Ability to work in a team',
        'analytical_quantitative' => 'Analytical / quantitative skills',
        'business_management' => 'Business Management',
        'communication' => 'Communication',
        'creativity' => 'Creativity',
        'critical_thinking' => 'Critical thinking',
        'subject_depth' => 'Depth of knowledge in subject',
        'emotional_intelligence' => 'Emotional Intelligence',
        'entrepreneurship' => 'Entrepreneurship',
        'ethics_social' => 'Ethics & Social Responsibility',
        'interpersonal' => 'Interpersonal skills',
        'language' => 'Language skills',
        'leadership' => 'Leadership',
        'negotiating_sales' => 'Negotiating skills & Sales',
        'organizational' => 'Organizational skills',
        'problem_solving' => 'Problem-solving',
        'resilience_flexibility' => 'Resilience & Flexibility',
        'sustainability' => 'Sustainability mindset',
    ],

    /*
    |--------------------------------------------------------------------------
    | Skills Importance Rating Scale (QS Survey Page 15)
    |--------------------------------------------------------------------------
    */
    'skills_importance_scale' => [
        'not_important' => 'Not important',
        'important' => 'Important',
        'very_important' => 'Very important',
    ],

    /*
    |--------------------------------------------------------------------------
    | Skills Satisfaction (QS Survey Pages 16, 18)
    |--------------------------------------------------------------------------
    | 3 skills used for satisfaction ratings of universities
    */
    'skills_satisfaction' => [
        'interpersonal' => 'Interpersonal skills',
        'problem_solving' => 'Problem-solving',
        'resilience_flexibility' => 'Resilience & Flexibility',
    ],

    /*
    |--------------------------------------------------------------------------
    | Skills Satisfaction Rating Scale (QS Survey Pages 16, 18)
    |--------------------------------------------------------------------------
    */
    'skills_satisfaction_scale' => [
        'not_satisfied' => 'Not satisfied',
        'satisfied' => 'Satisfied',
        'very_satisfied' => 'Very satisfied',
    ],

    /*
    |--------------------------------------------------------------------------
    | Business School Regions (QS Survey Page 14)
    |--------------------------------------------------------------------------
    | 13 regions for regional business school nominations (up to 3 per region)
    */
    'business_school_regions' => [
        'canada' => 'Canada',
        'usa_east' => 'USA - East',
        'usa_midwest' => 'USA - Midwest',
        'usa_south' => 'USA - South',
        'usa_west' => 'USA - West',
        'latin_america' => 'Latin America',
        'europe_northern' => 'Europe - Northern',
        'europe_western' => 'Europe - Western',
        'europe_uk_ireland' => 'Europe - UK & Ireland',
        'europe_southern' => 'Europe - Southern',
        'europe_central_eastern' => 'Europe - Central & Eastern',
        'middle_east_africa' => 'Middle East & Africa',
        'asia_australia_nz' => 'Asia, Australia & New Zealand',
    ],

    /*
    |--------------------------------------------------------------------------
    | QS Occupational Categories (QS Survey Page 20)
    |--------------------------------------------------------------------------
    | 41 specific job titles from QS survey (replaces generic occupational_categories)
    */
    'qs_occupational_categories' => [
        'account_manager' => 'Account Manager',
        'actuaries' => 'Actuaries',
        'aerospace_engineers' => 'Aerospace Engineers',
        'ai_developers' => 'AI Developers',
        'ai_security_specialists' => 'AI Security Specialists',
        'ai_strategists' => 'AI Strategists',
        'automation_change_managers' => 'Automation Change Managers',
        'automotive_engineers' => 'Automotive Engineers',
        'b2c_sales_managers' => 'B2C Sales Managers',
        'biomedical_engineers' => 'Biomedical Engineers',
        'business_development_specialists' => 'Business Development Specialists',
        'business_intelligence_analysts' => 'Business Intelligence Analysts',
        'compliance_managers' => 'Compliance Managers',
        'computer_info_research_scientists' => 'Computer and Information Research Scientists',
        'computer_network_architects' => 'Computer Network Architects',
        'data_scientists' => 'Data Scientists',
        'database_administrators' => 'Database Administrators',
        'digital_marketing_specialist' => 'Digital Marketing Specialist',
        'electrical_engineers' => 'Electrical Engineers',
        'electronics_engineers' => 'Electronics Engineers',
        'engineering_managers' => 'Engineering Managers',
        'financial_investment_analysts' => 'Financial and Investment Analysts',
        'financial_managers' => 'Financial Managers',
        'financial_risk_specialists' => 'Financial Risk Specialists',
        'health_services_managers' => 'Health Services Managers',
        'human_resources_specialists' => 'Human Resources Specialists',
        'industrial_engineers' => 'Industrial Engineers',
        'information_security_analysts' => 'Information Security Analysts',
        'logisticians' => 'Logisticians',
        'management_consultants' => 'Management Consultants',
        'manufacturing_engineers' => 'Manufacturing Engineers',
        'market_research_marketing_specialists' => 'Market Research Analysts and Marketing Specialists',
        'mechanical_engineers' => 'Mechanical Engineers',
        'project_management_specialists' => 'Project Management Specialists',
        'public_relations_specialists' => 'Public Relations Specialists',
        'rd_engineers' => 'R&D Engineers',
        'sales_engineers' => 'Sales Engineers',
        'software_developers' => 'Software Developers',
        'software_qa_testers' => 'Software Quality Assurance Analysts and Testers',
        'validation_engineers' => 'Validation Engineers',
        'none' => 'None',
    ],

    /*
    |--------------------------------------------------------------------------
    | Occupation-Specific Skills (QS Survey Page 21)
    |--------------------------------------------------------------------------
    | Dynamic skills shown based on selected occupational categories
    | Each occupation has its own set of relevant skills
    */
    'occupation_skills' => [
        'account_manager' => [
            'Account Management',
            'Accounting',
            'Business Acumen',
            'Business Development',
            'CRM Software',
            'Customer Service',
            'Finance',
            'Marketing',
            'Microsoft Excel',
            'Microsoft Office',
            'Microsoft PowerPoint',
            'Microsoft Word',
            'Negotiation',
            'Sales',
            'Salesforce',
        ],
        'actuaries' => [
            'Actuarial Science',
            'Data Analysis',
            'Financial Modeling',
            'Mathematics',
            'Microsoft Excel',
            'Problem Solving',
            'Python',
            'R Programming',
            'Risk Assessment',
            'SQL',
            'Statistical Analysis',
            'Statistics',
        ],
        'aerospace_engineers' => [
            'Aerodynamics',
            'Aerospace Engineering',
            'AutoCAD',
            'CATIA',
            'CFD Analysis',
            'Engineering Design',
            'MATLAB',
            'Mechanical Engineering',
            'Project Management',
            'Systems Engineering',
            'Technical Documentation',
        ],
        'ai_developers' => [
            'Artificial Intelligence',
            'Computer Vision',
            'Data Science',
            'Deep Learning',
            'Machine Learning',
            'Natural Language Processing',
            'Neural Networks',
            'Python',
            'PyTorch',
            'TensorFlow',
        ],
        'ai_security_specialists' => [
            'Artificial Intelligence',
            'Cybersecurity',
            'Data Privacy',
            'Ethical AI',
            'Machine Learning',
            'Network Security',
            'Python',
            'Risk Assessment',
            'Security Auditing',
            'Threat Detection',
        ],
        'ai_strategists' => [
            'Artificial Intelligence',
            'Business Strategy',
            'Change Management',
            'Data Analytics',
            'Digital Transformation',
            'Machine Learning',
            'Project Management',
            'Stakeholder Management',
            'Strategic Planning',
            'Technology Assessment',
        ],
        'automation_change_managers' => [
            'Automation',
            'Business Process Improvement',
            'Change Management',
            'Digital Transformation',
            'Process Automation',
            'Project Management',
            'RPA',
            'Stakeholder Management',
            'Strategic Planning',
            'Training & Development',
        ],
        'automotive_engineers' => [
            'AutoCAD',
            'Automotive Engineering',
            'CAD/CAM',
            'CATIA',
            'Electric Vehicles',
            'Engineering Design',
            'Manufacturing',
            'MATLAB',
            'Mechanical Engineering',
            'Product Development',
            'Quality Control',
        ],
        'b2c_sales_managers' => [
            'Business Development',
            'Consumer Behavior',
            'CRM Software',
            'Customer Relationship Management',
            'Digital Marketing',
            'E-commerce',
            'Market Analysis',
            'Negotiation',
            'Retail Sales',
            'Sales Management',
            'Sales Strategy',
            'Team Leadership',
        ],
        'biomedical_engineers' => [
            'Biomedical Engineering',
            'Clinical Research',
            'FDA Regulations',
            'MATLAB',
            'Medical Device Design',
            'Product Development',
            'Quality Assurance',
            'R&D',
            'Regulatory Compliance',
            'SolidWorks',
            'Technical Documentation',
        ],
        'business_development_specialists' => [
            'Account Management',
            'B2B Sales',
            'Business Development',
            'Client Relations',
            'CRM Software',
            'Lead Generation',
            'Market Research',
            'Negotiation',
            'Partnership Development',
            'Sales',
            'Strategic Planning',
        ],
        'business_intelligence_analysts' => [
            'Business Intelligence',
            'Data Analysis',
            'Data Visualization',
            'ETL',
            'Microsoft Excel',
            'Power BI',
            'Python',
            'R Programming',
            'SQL',
            'Statistical Analysis',
            'Tableau',
        ],
        'compliance_managers' => [
            'Audit',
            'Compliance',
            'Corporate Governance',
            'Internal Controls',
            'Legal Research',
            'Policy Development',
            'Regulatory Compliance',
            'Risk Assessment',
            'Risk Management',
            'SOX Compliance',
        ],
        'computer_info_research_scientists' => [
            'Algorithm Development',
            'Artificial Intelligence',
            'Computer Science',
            'Data Structures',
            'Machine Learning',
            'Programming',
            'Python',
            'Research',
            'Software Development',
            'Technical Writing',
        ],
        'computer_network_architects' => [
            'Cisco',
            'Cloud Computing',
            'Cybersecurity',
            'Firewall',
            'LAN/WAN',
            'Network Architecture',
            'Network Design',
            'Network Security',
            'Routing & Switching',
            'System Administration',
            'TCP/IP',
        ],
        'data_scientists' => [
            'Data Analysis',
            'Data Mining',
            'Data Science',
            'Data Visualization',
            'Machine Learning',
            'Python',
            'R Programming',
            'SQL',
            'Statistical Analysis',
            'Statistics',
            'TensorFlow',
        ],
        'database_administrators' => [
            'Backup & Recovery',
            'Data Management',
            'Database Administration',
            'Database Design',
            'Database Security',
            'Microsoft SQL Server',
            'MySQL',
            'Oracle',
            'Performance Tuning',
            'PostgreSQL',
            'SQL',
        ],
        'digital_marketing_specialist' => [
            'Content Marketing',
            'Digital Marketing',
            'Email Marketing',
            'Google Ads',
            'Google Analytics',
            'Marketing Strategy',
            'SEO',
            'SEM',
            'Social Media Marketing',
            'Web Analytics',
        ],
        'electrical_engineers' => [
            'AutoCAD',
            'Circuit Design',
            'Control Systems',
            'Electrical Engineering',
            'Electronics',
            'Embedded Systems',
            'MATLAB',
            'PLC Programming',
            'Power Systems',
            'Schematic Design',
        ],
        'electronics_engineers' => [
            'Circuit Design',
            'Digital Electronics',
            'Embedded Systems',
            'Electronics Engineering',
            'FPGA',
            'Hardware Design',
            'Microcontrollers',
            'PCB Design',
            'Schematic Design',
            'Signal Processing',
            'VHDL/Verilog',
        ],
        'engineering_managers' => [
            'Budget Management',
            'Engineering Management',
            'Leadership',
            'Process Improvement',
            'Product Development',
            'Project Management',
            'Resource Management',
            'Strategic Planning',
            'Team Building',
            'Technical Leadership',
        ],
        'financial_investment_analysts' => [
            'Corporate Finance',
            'Equity Research',
            'Financial Analysis',
            'Financial Modeling',
            'Investment Analysis',
            'Microsoft Excel',
            'Portfolio Management',
            'Risk Analysis',
            'Valuation',
            'VBA',
        ],
        'financial_managers' => [
            'Accounting',
            'Budget Management',
            'Corporate Finance',
            'Financial Analysis',
            'Financial Planning',
            'Financial Reporting',
            'Forecasting',
            'Leadership',
            'Microsoft Excel',
            'Strategic Planning',
        ],
        'financial_risk_specialists' => [
            'Compliance',
            'Credit Risk',
            'Financial Modeling',
            'Market Risk',
            'Microsoft Excel',
            'Operational Risk',
            'Python',
            'Risk Analysis',
            'Risk Management',
            'SQL',
            'Statistical Analysis',
        ],
        'health_services_managers' => [
            'Budget Management',
            'Compliance',
            'Healthcare Administration',
            'Healthcare Management',
            'HIPAA',
            'Hospital Operations',
            'Leadership',
            'Patient Care',
            'Quality Improvement',
            'Regulatory Compliance',
            'Strategic Planning',
        ],
        'human_resources_specialists' => [
            'Compensation & Benefits',
            'Employee Relations',
            'HRIS',
            'Human Resources',
            'Interviewing',
            'Onboarding',
            'Performance Management',
            'Recruitment',
            'Talent Acquisition',
            'Training & Development',
        ],
        'industrial_engineers' => [
            'AutoCAD',
            'Continuous Improvement',
            'Industrial Engineering',
            'Lean Manufacturing',
            'MATLAB',
            'Process Improvement',
            'Quality Control',
            'Six Sigma',
            'Supply Chain',
            'Time & Motion Studies',
        ],
        'information_security_analysts' => [
            'Cybersecurity',
            'Firewall',
            'Incident Response',
            'Information Security',
            'Network Security',
            'Penetration Testing',
            'Risk Assessment',
            'Security Auditing',
            'SIEM',
            'Vulnerability Assessment',
        ],
        'logisticians' => [
            'Inventory Management',
            'Logistics',
            'Microsoft Excel',
            'Operations Management',
            'Procurement',
            'SAP',
            'Supply Chain Management',
            'Transportation',
            'Vendor Management',
            'Warehouse Management',
        ],
        'management_consultants' => [
            'Business Analysis',
            'Business Strategy',
            'Change Management',
            'Client Management',
            'Data Analysis',
            'Microsoft Excel',
            'Microsoft PowerPoint',
            'Presentation Skills',
            'Problem Solving',
            'Project Management',
            'Strategic Planning',
        ],
        'manufacturing_engineers' => [
            'AutoCAD',
            'Continuous Improvement',
            'Lean Manufacturing',
            'Manufacturing Engineering',
            'Manufacturing Processes',
            'Process Improvement',
            'Quality Control',
            'Root Cause Analysis',
            'Six Sigma',
            'SolidWorks',
        ],
        'market_research_marketing_specialists' => [
            'Consumer Insights',
            'Data Analysis',
            'Google Analytics',
            'Market Analysis',
            'Market Research',
            'Marketing Analytics',
            'Marketing Strategy',
            'Microsoft Excel',
            'SPSS',
            'Survey Design',
            'Tableau',
        ],
        'mechanical_engineers' => [
            'AutoCAD',
            'CAD/CAM',
            'CATIA',
            'Engineering Design',
            'Finite Element Analysis',
            'Manufacturing',
            'MATLAB',
            'Mechanical Engineering',
            'Product Development',
            'SolidWorks',
            'Thermodynamics',
        ],
        'project_management_specialists' => [
            'Agile',
            'Budget Management',
            'Microsoft Project',
            'PMP',
            'Project Management',
            'Project Planning',
            'Resource Management',
            'Risk Management',
            'Scrum',
            'Stakeholder Management',
        ],
        'public_relations_specialists' => [
            'Brand Management',
            'Communications',
            'Content Creation',
            'Crisis Management',
            'Event Planning',
            'Media Relations',
            'Press Releases',
            'Public Relations',
            'Social Media',
            'Writing',
        ],
        'rd_engineers' => [
            'Data Analysis',
            'Engineering Design',
            'Experimental Design',
            'Innovation',
            'MATLAB',
            'Product Development',
            'Prototyping',
            'R&D',
            'Research',
            'Technical Documentation',
            'Testing',
        ],
        'sales_engineers' => [
            'Account Management',
            'Business Development',
            'CRM Software',
            'Customer Relations',
            'Negotiation',
            'Presentation Skills',
            'Product Demonstration',
            'Sales',
            'Technical Knowledge',
            'Technical Sales',
        ],
        'software_developers' => [
            'Agile',
            'APIs',
            'Cloud Computing',
            'Databases',
            'Git',
            'Java',
            'JavaScript',
            'Problem Solving',
            'Python',
            'Software Development',
            'SQL',
        ],
        'software_qa_testers' => [
            'Agile',
            'Automated Testing',
            'Bug Tracking',
            'Manual Testing',
            'Quality Assurance',
            'Regression Testing',
            'Selenium',
            'Software Testing',
            'Test Cases',
            'Test Planning',
        ],
        'validation_engineers' => [
            'Compliance',
            'Documentation',
            'GMP',
            'IQ/OQ/PQ',
            'Process Validation',
            'Quality Assurance',
            'Regulatory Compliance',
            'Risk Assessment',
            'Validation',
            'Validation Protocols',
        ],
        'none' => [],
    ],
];
