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
        'veterinary_science' => 'Veterinary Science',
        'other' => 'Other',
    ],

    /**
     * Job classification options (QS Survey aligned)
     */
    'job_classifications' => [
        'teaching_assistant' => 'Teaching Assistant',
        'lecturer' => 'Lecturer',
        'senior_lecturer' => 'Senior Lecturer',
        'assistant_professor' => 'Assistant Professor',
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

