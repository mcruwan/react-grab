<?php

return [
    /**
     * Title options for academics
     */
    'titles' => [
        'mr' => 'Mr',
        'ms' => 'Ms',
        'mrs' => 'Mrs',
        'dr' => 'Dr',
        'prof' => 'Prof',
    ],

    /**
     * Gender options
     */
    'genders' => [
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other',
        'prefer_not_to_say' => 'Prefer not to say',
    ],

    /**
     * Academic rank options
     */
    'academic_ranks' => [
        'assistant_professor' => 'Assistant Professor',
        'associate_professor' => 'Associate Professor',
        'full_professor' => 'Full Professor',
        'lecturer' => 'Lecturer',
        'senior_lecturer' => 'Senior Lecturer',
        'researcher' => 'Researcher',
        'postdoc' => 'Postdoc',
        'other' => 'Other',
    ],

    /**
     * Regional knowledge options (Hierarchical - QS Survey aligned)
     */
    'regional_knowledge_main' => [
        'americas' => 'Americas',
        'europe_middle_east_africa' => 'Europe, Middle East & Africa',
        'asia_australia_new_zealand' => 'Asia, Australia & New Zealand',
        'all_regions' => 'All regions',
    ],

    /**
     * Sub-regions for each main region (QS Survey aligned)
     */
    'regional_knowledge_sub' => [
        'americas' => [
            'usa_west_coast_south_west' => '> USA West Coast & South West',
            'usa_east_coast_mid_states' => '> USA East Coast & Mid-States',
            'canada' => '> Canada',
            'latin_central_america' => '> Latin & Central America',
        ],
        'europe_middle_east_africa' => [
            'uk_ireland' => '> UK & Ireland',
            'eu_excluding_uk_ireland' => '> EU (excluding UK & Ireland)',
            'other_europe' => '> Other Europe',
            'middle_east' => '> Middle East',
            'africa' => '> Africa',
        ],
        'asia_australia_new_zealand' => [
            'asia' => '> Asia',
            'australia_new_zealand' => '> Australia & New Zealand',
        ],
        'all_regions' => [], // No sub-regions for "All regions"
    ],

    /**
     * Expertise regions (for Country/Territory field in QS survey)
     * This is different from nationality - it's about regional higher education expertise
     */
    'expertise_regions' => [
        'US' => 'United States',
        'GB' => 'United Kingdom',
        'CA' => 'Canada',
        'AU' => 'Australia',
        'NZ' => 'New Zealand',
        'SG' => 'Singapore',
        'MY' => 'Malaysia',
        'IN' => 'India',
        'CN' => 'China',
        'JP' => 'Japan',
        'KR' => 'South Korea',
        'FR' => 'France',
        'DE' => 'Germany',
        'IT' => 'Italy',
        'ES' => 'Spain',
        'NL' => 'Netherlands',
        'SE' => 'Sweden',
        'NO' => 'Norway',
        'DK' => 'Denmark',
        'FI' => 'Finland',
        'CH' => 'Switzerland',
        'AT' => 'Austria',
        'BE' => 'Belgium',
        'BR' => 'Brazil',
        'MX' => 'Mexico',
        'AR' => 'Argentina',
        'CL' => 'Chile',
        'ZA' => 'South Africa',
        'AE' => 'United Arab Emirates',
        'SA' => 'Saudi Arabia',
        'EG' => 'Egypt',
        'IL' => 'Israel',
        'TH' => 'Thailand',
        'ID' => 'Indonesia',
        'PH' => 'Philippines',
        'VN' => 'Vietnam',
        'PK' => 'Pakistan',
        'BD' => 'Bangladesh',
        'RU' => 'Russia',
        'PL' => 'Poland',
        'TR' => 'Turkey',
        'IR' => 'Iran',
        'IQ' => 'Iraq',
        'JO' => 'Jordan',
        'LB' => 'Lebanon',
        'KW' => 'Kuwait',
        'QA' => 'Qatar',
        'OM' => 'Oman',
        'BH' => 'Bahrain',
        'HK' => 'Hong Kong',
        'TW' => 'Taiwan',
        'LK' => 'Sri Lanka',
        'MM' => 'Myanmar',
        'KH' => 'Cambodia',
        'LA' => 'Laos',
        'NP' => 'Nepal',
        'AF' => 'Afghanistan',
        'KZ' => 'Kazakhstan',
        'UZ' => 'Uzbekistan',
        'GE' => 'Georgia',
        'AM' => 'Armenia',
        'AZ' => 'Azerbaijan',
    ],

    /**
     * Broad subject categories (as per QS rankings)
     * Now supports multiple selections
     */
    'broad_subject_categories' => [
        'arts_humanities' => 'Arts & Humanities',
        'engineering_technology' => 'Engineering & Technology',
        'life_sciences_medicine' => 'Life Sciences & Medicine',
        'natural_sciences' => 'Natural Sciences',
        'social_sciences_management' => 'Social Sciences & Management',
    ],

    /**
     * Specific subjects (QS Survey - complete list of 60+ subjects)
     * Organized by broad subject categories
     * Academics can select up to 2 subjects
     */
    'specific_subjects_by_category' => [
        'arts_humanities' => [
            'archaeology' => 'Archaeology',
            'architecture_built_environment' => 'Architecture & Built Environment',
            'art_design' => 'Art & Design',
            'classics_ancient_history' => 'Classics & Ancient History',
            'cultural_studies' => 'Cultural Studies',
            'drama_dance_performing_arts' => 'Drama, Dance & Performing Arts',
            'english_language_literature' => 'English Language & Literature',
            'european_studies' => 'European Studies',
            'fashion' => 'Fashion', // NEW: Added for QS Survey alignment
            'history' => 'History',
            'history_art_architecture_design' => 'History of Art, Architecture, Design',
            'linguistics' => 'Linguistics',
            'modern_languages' => 'Modern Languages',
            'music' => 'Music',
            'philosophy' => 'Philosophy',
            'theology_divinity_religious_studies' => 'Theology, Divinity & Religious Studies',
        ],
        'engineering_technology' => [
            'computer_science' => 'Computer Science',
            'engineering_aeronautical_aerospace' => 'Engineering - Aeronautical & Aerospace',
            'engineering_chemical' => 'Engineering - Chemical',
            'engineering_civil_structural' => 'Engineering - Civil & Structural',
            'engineering_electrical_electronic' => 'Engineering - Electrical & Electronic',
            'engineering_mechanical_manufacturing' => 'Engineering - Mechanical & Manufacturing',
            'engineering_mineral_mining' => 'Engineering - Mineral & Mining',
            'engineering_other' => 'Engineering - Other',
            'materials_science' => 'Materials Science',
        ],
        'life_sciences_medicine' => [
            'agriculture_forestry' => 'Agriculture & Forestry',
            'anatomy_physiology' => 'Anatomy & Physiology',
            'biological_sciences' => 'Biological Sciences',
            'dentistry' => 'Dentistry',
            'marine_sciences' => 'Marine Sciences',
            'medicine' => 'Medicine',
            'nursing' => 'Nursing',
            'pharmacology' => 'Pharmacology',
            'pharmacy' => 'Pharmacy',
            'veterinary_science' => 'Veterinary Science',
        ],
        'natural_sciences' => [
            'astronomy' => 'Astronomy',
            'chemistry' => 'Chemistry',
            'earth_sciences' => 'Earth Sciences',
            'environmental_sciences' => 'Environmental Sciences',
            'geography' => 'Geography',
            'mathematics' => 'Mathematics',
            'physics' => 'Physics',
            'statistics_operational_research' => 'Statistics & Operational Research',
        ],
        'social_sciences_management' => [
            'accounting_finance' => 'Accounting & Finance',
            'anthropology' => 'Anthropology',
            'business_management_studies' => 'Business & Management Studies',
            'communication_media_studies' => 'Communication & Media Studies',
            'development_studies' => 'Development Studies',
            'economics_econometrics' => 'Economics & Econometrics',
            'education' => 'Education',
            'hospitality_leisure_management' => 'Hospitality & Leisure Management',
            'law' => 'Law',
            'library_information_management' => 'Library & Information Management',
            'marketing' => 'Marketing',
            'politics_international_studies' => 'Politics & International Studies',
            'psychology' => 'Psychology',
            'social_policy_administration' => 'Social Policy & Administration',
            'social_work' => 'Social Work',
            'sociology' => 'Sociology',
            'sports_related_subjects' => 'Sports-related Subjects',
            'tourism' => 'Tourism', // NEW: Added for QS Survey alignment
        ],
    ],

    /**
     * Flat list of all specific subjects (for validation and backward compatibility)
     */
    'specific_subjects' => [
        'accounting_finance' => 'Accounting & Finance',
        'agriculture_forestry' => 'Agriculture & Forestry',
        'anatomy_physiology' => 'Anatomy & Physiology',
        'anthropology' => 'Anthropology',
        'archaeology' => 'Archaeology',
        'architecture_built_environment' => 'Architecture & Built Environment',
        'art_design' => 'Art & Design',
        'astronomy' => 'Astronomy',
        'biological_sciences' => 'Biological Sciences',
        'business_management_studies' => 'Business & Management Studies',
        'chemistry' => 'Chemistry',
        'classics_ancient_history' => 'Classics & Ancient History',
        'communication_media_studies' => 'Communication & Media Studies',
        'computer_science' => 'Computer Science',
        'cultural_studies' => 'Cultural Studies',
        'dentistry' => 'Dentistry',
        'development_studies' => 'Development Studies',
        'drama_dance_performing_arts' => 'Drama, Dance & Performing Arts',
        'earth_sciences' => 'Earth Sciences',
        'economics_econometrics' => 'Economics & Econometrics',
        'education' => 'Education',
        'engineering_aeronautical_aerospace' => 'Engineering - Aeronautical & Aerospace',
        'engineering_chemical' => 'Engineering - Chemical',
        'engineering_civil_structural' => 'Engineering - Civil & Structural',
        'engineering_electrical_electronic' => 'Engineering - Electrical & Electronic',
        'engineering_mechanical_manufacturing' => 'Engineering - Mechanical & Manufacturing',
        'engineering_mineral_mining' => 'Engineering - Mineral & Mining',
        'engineering_other' => 'Engineering - Other',
        'english_language_literature' => 'English Language & Literature',
        'environmental_sciences' => 'Environmental Sciences',
        'european_studies' => 'European Studies',
        'fashion' => 'Fashion', // NEW: Added for QS Survey alignment
        'geography' => 'Geography',
        'history' => 'History',
        'history_art_architecture_design' => 'History of Art, Architecture, Design',
        'hospitality_leisure_management' => 'Hospitality & Leisure Management',
        'law' => 'Law',
        'library_information_management' => 'Library & Information Management',
        'linguistics' => 'Linguistics',
        'marine_sciences' => 'Marine Sciences',
        'marketing' => 'Marketing',
        'materials_science' => 'Materials Science',
        'mathematics' => 'Mathematics',
        'medicine' => 'Medicine',
        'modern_languages' => 'Modern Languages',
        'music' => 'Music',
        'nursing' => 'Nursing',
        'pharmacology' => 'Pharmacology',
        'pharmacy' => 'Pharmacy',
        'philosophy' => 'Philosophy',
        'physics' => 'Physics',
        'politics_international_studies' => 'Politics & International Studies',
        'psychology' => 'Psychology',
        'social_policy_administration' => 'Social Policy & Administration',
        'social_work' => 'Social Work',
        'sociology' => 'Sociology',
        'sports_related_subjects' => 'Sports-related Subjects',
        'statistics_operational_research' => 'Statistics & Operational Research',
        'theology_divinity_religious_studies' => 'Theology, Divinity & Religious Studies',
        'tourism' => 'Tourism', // NEW: Added for QS Survey alignment
        'veterinary_science' => 'Veterinary Science',
        'other' => 'Other',
    ],

    /**
     * Subject Sub-Specializations (QS Survey - dynamic questions per subject)
     * These appear as additional checkboxes when a specific subject is selected
     */
    'subject_sub_specializations' => [
        'computer_science' => [
            'artificial_intelligence' => 'Artificial Intelligence',
            'data_analytics' => 'Data Analytics',
            'data_science' => 'Data Science',
            'hardware_architecture' => 'Hardware and Architecture',
            'information_systems' => 'Information Systems',
            'machine_learning' => 'Machine Learning',
            'software_engineering' => 'Software Engineering',
            'user_experience_design' => 'User Experience Design',
            'visual_computing_robotics' => 'Visual Computing & Robotics',
            'other' => 'Other',
            'none' => 'None',
        ],
        'business_management_studies' => [
            'accounting' => 'Accounting',
            'business_analytics' => 'Business Analytics',
            'entrepreneurship_innovation' => 'Entrepreneurship / Innovation',
            'finance_economics' => 'Finance / Economics',
            'healthcare' => 'Healthcare',
            'human_resources' => 'Human Resources',
            'international_trade' => 'International Trade',
            'law' => 'Law',
            'leadership' => 'Leadership',
            'management' => 'Management',
            'marketing' => 'Marketing',
            'operations_management' => 'Operations Management',
            'real_estate' => 'Real Estate',
            'strategy' => 'Strategy',
            'supply_chain' => 'Supply Chain',
            'sustainability_management_csr' => 'Sustainability Management (CSR)',
            'technology' => 'Technology',
            'other' => 'Other',
            'none' => 'None',
        ],
        'art_design' => [
            'fashion_design' => 'Fashion design',
            'graphic_design' => 'Graphic design',
            'painting' => 'Painting',
            'photography' => 'Photography',
            'printmaking' => 'Printmaking',
            'sculpture' => 'Sculpture',
            'user_experience_design' => 'User Experience Design',
            'other' => 'Other',
            'none' => 'None',
        ],
        'drama_dance_performing_arts' => [
            'dance' => 'Dance',
            'drama' => 'Drama',
            'film' => 'Film',
            'music' => 'Music',
            'other' => 'Other',
            'none' => 'None',
        ],
    ],

    /**
     * US States/Territories (for USA academics - QS Survey conditional field)
     */
    'us_states' => [
        'AL' => 'Alabama',
        'AK' => 'Alaska',
        'AZ' => 'Arizona',
        'AR' => 'Arkansas',
        'CA' => 'California',
        'CO' => 'Colorado',
        'CT' => 'Connecticut',
        'DE' => 'Delaware',
        'DC' => 'District of Columbia',
        'FL' => 'Florida',
        'GA' => 'Georgia',
        'HI' => 'Hawaii',
        'ID' => 'Idaho',
        'IL' => 'Illinois',
        'IN' => 'Indiana',
        'IA' => 'Iowa',
        'KS' => 'Kansas',
        'KY' => 'Kentucky',
        'LA' => 'Louisiana',
        'ME' => 'Maine',
        'MD' => 'Maryland',
        'MA' => 'Massachusetts',
        'MI' => 'Michigan',
        'MN' => 'Minnesota',
        'MS' => 'Mississippi',
        'MO' => 'Missouri',
        'MT' => 'Montana',
        'NE' => 'Nebraska',
        'NV' => 'Nevada',
        'NH' => 'New Hampshire',
        'NJ' => 'New Jersey',
        'NM' => 'New Mexico',
        'NY' => 'New York',
        'NC' => 'North Carolina',
        'ND' => 'North Dakota',
        'OH' => 'Ohio',
        'OK' => 'Oklahoma',
        'OR' => 'Oregon',
        'PA' => 'Pennsylvania',
        'RI' => 'Rhode Island',
        'SC' => 'South Carolina',
        'SD' => 'South Dakota',
        'TN' => 'Tennessee',
        'TX' => 'Texas',
        'UT' => 'Utah',
        'VT' => 'Vermont',
        'VA' => 'Virginia',
        'WA' => 'Washington',
        'WV' => 'West Virginia',
        'WI' => 'Wisconsin',
        'WY' => 'Wyoming',
        // Territories
        'AS' => 'American Samoa',
        'GU' => 'Guam',
        'MP' => 'Northern Mariana Islands',
        'PR' => 'Puerto Rico',
        'VI' => 'U.S. Virgin Islands',
    ],

    /**
     * Chinese Provinces (for China academics - QS Survey conditional field)
     */
    'chinese_provinces' => [
        'anhui' => 'Anhui',
        'beijing' => 'Beijing',
        'chongqing' => 'Chongqing',
        'fujian' => 'Fujian',
        'gansu' => 'Gansu',
        'guangdong' => 'Guangdong',
        'guangxi' => 'Guangxi',
        'guizhou' => 'Guizhou',
        'hainan' => 'Hainan',
        'hebei' => 'Hebei',
        'heilongjiang' => 'Heilongjiang',
        'henan' => 'Henan',
        'hong_kong' => 'Hong Kong',
        'hubei' => 'Hubei',
        'hunan' => 'Hunan',
        'inner_mongolia' => 'Inner Mongolia',
        'jiangsu' => 'Jiangsu',
        'jiangxi' => 'Jiangxi',
        'jilin' => 'Jilin',
        'liaoning' => 'Liaoning',
        'macau' => 'Macau',
        'ningxia' => 'Ningxia',
        'qinghai' => 'Qinghai',
        'shaanxi' => 'Shaanxi',
        'shandong' => 'Shandong',
        'shanghai' => 'Shanghai',
        'shanxi' => 'Shanxi',
        'sichuan' => 'Sichuan',
        'taiwan' => 'Taiwan',
        'tianjin' => 'Tianjin',
        'tibet' => 'Tibet',
        'xinjiang' => 'Xinjiang',
        'yunnan' => 'Yunnan',
        'zhejiang' => 'Zhejiang',
    ],

    /**
     * Job classification options (QS Survey aligned)
     * Updated to match exact QS Academic Survey options
     */
    'job_classifications' => [
        // QS Survey Primary Options
        'president_vice_chancellor' => 'President / Vice-Chancellor',
        'vice_president_deputy_vc' => 'Vice-President / Deputy Vice-Chancellor',
        'senior_administrator' => 'Senior Administrator',
        'head_of_department' => 'Head of Department',
        'professor_associate_professor' => 'Professor / Associate Professor',
        'assistant_professor' => 'Assistant Professor',
        'senior_lecturer' => 'Senior Lecturer',
        'lecturer' => 'Lecturer',
        'research_specialist' => 'Research Specialist',
        'administrator_functional_manager' => 'Administrator / Functional Manager',
        'research_assistant' => 'Research Assistant',
        'teaching_assistant' => 'Teaching Assistant',
        'admissions_officer' => 'Admissions Officer',
        'librarian_library_assistant' => 'Librarian / Library Assistant',
        // Additional internal options (not in QS survey)
        'associate_professor' => 'Associate Professor',
        'professor' => 'Professor',
        'full_professor' => 'Full Professor',
        'research_fellow' => 'Research Fellow',
        'research_associate' => 'Research Associate',
        'postdoctoral_researcher' => 'Postdoctoral Researcher',
        'visiting_professor' => 'Visiting Professor',
        'emeritus_professor' => 'Emeritus Professor',
        'adjunct_professor' => 'Adjunct Professor',
        'instructor' => 'Instructor',
        'other' => 'Other',
    ],

    /**
     * Social engagement options (Likert scale)
     */
    'social_engagement' => [
        'strongly_agree' => 'Strongly Agree',
        'agree' => 'Agree',
        'neutral' => 'Neutral',
        'disagree' => 'Disagree',
        'strongly_disagree' => 'Strongly Disagree',
    ],

    /**
     * Status options for academics
     */
    'academic_status' => [
        'draft' => 'Draft (AI Generated)',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'do_not_contact' => 'Do Not Contact',
    ],

    /**
     * Consent status options
     */
    'consent_status' => [
        'consent_given' => 'Consent Given',
        'withdrawn' => 'Withdrawn',
        'pending' => 'Pending',
    ],

    /**
     * University type options
     */
    'university_types' => [
        'public' => 'Public',
        'private' => 'Private',
        'private_non_profit' => 'Private Non-Profit',
    ],

    /**
     * University status options
     */
    'university_status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],

    /**
     * Research output levels
     */
    'research_output' => [
        'very_high' => 'Very High',
        'high' => 'High',
        'medium' => 'Medium',
        'low' => 'Low',
    ],

    /**
     * Email status options
     */
    'email_status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],

    /**
     * Common countries list (expand as needed)
     */
    'countries' => [
        'US' => 'United States',
        'GB' => 'United Kingdom',
        'CA' => 'Canada',
        'AU' => 'Australia',
        'NZ' => 'New Zealand',
        'SG' => 'Singapore',
        'MY' => 'Malaysia',
        'IN' => 'India',
        'CN' => 'China',
        'JP' => 'Japan',
        'KR' => 'South Korea',
        'FR' => 'France',
        'DE' => 'Germany',
        'IT' => 'Italy',
        'ES' => 'Spain',
        'NL' => 'Netherlands',
        'SE' => 'Sweden',
        'NO' => 'Norway',
        'DK' => 'Denmark',
        'FI' => 'Finland',
        'CH' => 'Switzerland',
        'AT' => 'Austria',
        'BE' => 'Belgium',
        'BR' => 'Brazil',
        'MX' => 'Mexico',
        'AR' => 'Argentina',
        'CL' => 'Chile',
        'ZA' => 'South Africa',
        'AE' => 'United Arab Emirates',
        'SA' => 'Saudi Arabia',
        'EG' => 'Egypt',
        'IL' => 'Israel',
        'TH' => 'Thailand',
        'ID' => 'Indonesia',
        'PH' => 'Philippines',
        'VN' => 'Vietnam',
        'PK' => 'Pakistan',
        'BD' => 'Bangladesh',
        'RU' => 'Russia',
        'PL' => 'Poland',
        'TR' => 'Turkey',
        'IR' => 'Iran',
        'IQ' => 'Iraq',
        'JO' => 'Jordan',
        'LB' => 'Lebanon',
        'KW' => 'Kuwait',
        'QA' => 'Qatar',
        'OM' => 'Oman',
        'BH' => 'Bahrain',
    ],

    /**
     * Preferred languages
     */
    'languages' => [
        'en' => 'English',
        'es' => 'Spanish',
        'fr' => 'French',
        'de' => 'German',
        'it' => 'Italian',
        'pt' => 'Portuguese',
        'zh' => 'Chinese',
        'ja' => 'Japanese',
        'ko' => 'Korean',
        'ar' => 'Arabic',
        'ru' => 'Russian',
        'hi' => 'Hindi',
        'bn' => 'Bengali',
        'ur' => 'Urdu',
        'id' => 'Indonesian',
        'ms' => 'Malay',
        'th' => 'Thai',
        'vi' => 'Vietnamese',
        'tl' => 'Tagalog',
    ],
];

