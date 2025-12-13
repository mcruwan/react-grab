<?php

namespace App\Services;

use App\Models\University;
use App\Models\UniversityRanking;
use App\Models\RankingProvider;
use Illuminate\Support\Collection;

class RankingAnalyticsService
{
    /**
     * Official QS World University Rankings 2025/2026 Methodology Weights
     * Source: https://www.topuniversities.com/world-university-rankings/methodology
     */
    public const METRIC_WEIGHTS = [
        'academic_reputation' => 0.30,      // 30% - CRITICAL (VERIFIED)
        'citations_per_faculty' => 0.20,    // 20% - HIGH (VERIFIED)
        'employer_reputation' => 0.15,      // 15% - HIGH (VERIFIED)
        'faculty_student_ratio' => 0.10,    // 10% - MEDIUM (VERIFIED)
        'international_faculty_ratio' => 0.05,   // 5% - LOW (VERIFIED)
        'international_student_ratio' => 0.05,   // 5% - LOW (VERIFIED)
        'international_research_network' => 0.05, // 5% - LOW (VERIFIED)
        'employment_outcomes' => 0.05,      // 5% - LOW (VERIFIED)
        'sustainability' => 0.05,           // 5% - LOW (VERIFIED)
        'international_student_diversity' => 0.00, // 0% - NEW indicator (VERIFIED - currently 0% weight)
    ];

    /**
     * Lens groupings for QS methodology
     */
    public const LENS_GROUPS = [
        'research_discovery' => [
            'name' => 'Research & Discovery',
            'weight' => 0.50,
            'metrics' => ['academic_reputation', 'citations_per_faculty'],
            'color' => 'blue',
        ],
        'employability_outcomes' => [
            'name' => 'Employability & Outcomes',
            'weight' => 0.20,
            'metrics' => ['employer_reputation', 'employment_outcomes'],
            'color' => 'green',
        ],
        'learning_experience' => [
            'name' => 'Learning Experience',
            'weight' => 0.10,
            'metrics' => ['faculty_student_ratio'],
            'color' => 'purple',
        ],
        'global_engagement' => [
            'name' => 'Global Engagement',
            'weight' => 0.15,
            'metrics' => ['international_faculty_ratio', 'international_student_ratio', 'international_research_network', 'international_student_diversity'],
            'color' => 'orange',
        ],
        'sustainability' => [
            'name' => 'Sustainability',
            'weight' => 0.05,
            'metrics' => ['sustainability'],
            'color' => 'teal',
        ],
    ];

    /**
     * Human-readable labels for metrics
     */
    public const METRIC_LABELS = [
        'academic_reputation' => 'Academic Reputation',
        'citations_per_faculty' => 'Citations per Faculty',
        'employer_reputation' => 'Employer Reputation',
        'faculty_student_ratio' => 'Faculty/Student Ratio',
        'international_faculty_ratio' => 'International Faculty',
        'international_student_ratio' => 'International Students',
        'international_research_network' => 'International Research Network',
        'employment_outcomes' => 'Employment Outcomes',
        'sustainability' => 'Sustainability',
        'international_student_diversity' => 'International Student Diversity',
    ];

    /**
     * Official QS Hub Contact Limits
     * Source: https://support.qs.com/hc/en-gb/articles/4413986473618-Academic-and-Employer-Surveys
     */
    public const QS_HUB_LIMITS = [
        'max_contacts_per_list' => 400,     // Maximum contacts universities can upload per survey type
        'response_notification' => 350,      // QS notifies when you exceed this - stop contacting
        'global_academic_responses' => 150000, // ~150,000+ global academic responses annually
        'global_employer_responses' => 99000,  // ~99,000 global employer responses annually
        'institutions_evaluated' => 7000,     // ~7,000 institutions receive nominations annually
        'typical_response_rate' => 0.08,      // 5-10% typical survey response rate
    ];

    /**
     * QS Reputation Survey Configuration
     * Source: https://support.qs.com/hc/en-gb/articles/4405952675346
     */
    public const REPUTATION_CONFIG = [
        'academic_reputation' => [
            'domestic_weight' => 0.15,      // 15% from domestic votes
            'international_weight' => 0.85, // 85% from international votes
            'international_multiplier' => 5.67, // International votes are 5.67x more valuable
            'year_weights' => [
                1 => 1.00,  // Current year: 100%
                2 => 1.00,  // Year 2: 100%
                3 => 1.00,  // Year 3: 100%
                4 => 0.50,  // Year 4: 50%
                5 => 0.25,  // Year 5: 25%
            ],
            'total_ranking_weight' => 0.30, // 30% of total QS ranking
        ],
        'employer_reputation' => [
            'domestic_weight' => 0.50,      // 50% from domestic votes
            'international_weight' => 0.50, // 50% from international votes
            'international_multiplier' => 1.00, // Equal value
            'year_weights' => [
                1 => 1.00,
                2 => 1.00,
                3 => 1.00,
                4 => 0.50,
                5 => 0.25,
            ],
            'total_ranking_weight' => 0.15, // 15% of total QS ranking
        ],
    ];

    /**
     * QS Faculty Areas (equally weighted in World Rankings)
     */
    public const FACULTY_AREAS = [
        'arts_humanities' => [
            'name' => 'Arts & Humanities',
            'weight' => 0.20, // Each faculty is 20% of reputation score
            'subjects' => ['archaeology', 'architecture', 'art_design', 'classics', 'english', 'history', 'linguistics', 'modern_languages', 'performing_arts', 'philosophy', 'theology'],
        ],
        'engineering_technology' => [
            'name' => 'Engineering & Technology',
            'weight' => 0.20,
            'subjects' => ['computer_science', 'engineering_chemical', 'engineering_civil', 'engineering_electrical', 'engineering_mechanical', 'engineering_mineral'],
        ],
        'life_sciences_medicine' => [
            'name' => 'Life Sciences & Medicine',
            'weight' => 0.20,
            'subjects' => ['agriculture', 'anatomy', 'biological_sciences', 'dentistry', 'medicine', 'nursing', 'pharmacy', 'psychology', 'veterinary'],
        ],
        'natural_sciences' => [
            'name' => 'Natural Sciences',
            'weight' => 0.20,
            'subjects' => ['chemistry', 'earth_sciences', 'environmental_sciences', 'geography', 'materials_science', 'mathematics', 'physics'],
        ],
        'social_sciences_management' => [
            'name' => 'Social Sciences & Management',
            'weight' => 0.20,
            'subjects' => ['accounting_finance', 'anthropology', 'business_management', 'communication', 'development_studies', 'economics', 'education', 'hospitality', 'law', 'library_science', 'politics', 'social_policy', 'sociology', 'sports', 'statistics'],
        ],
    ];

    /**
     * Regional Distribution for Survey Targeting
     * NOTE: QS applies regional weightings but does not publish exact shares.
     * These are ESTIMATES for strategic planning only.
     */
    public const GLOBAL_REGIONS = [
        'americas' => [
            'name' => 'Americas',
            'sub_regions' => [
                'usa_west' => 'USA West Coast & South West',
                'usa_east' => 'USA East Coast & Mid-States',
                'canada' => 'Canada',
                'latin_america' => 'Latin & Central America',
            ],
            'estimated_respondent_share' => 0.25, // ESTIMATE: ~25% of global academic respondents
        ],
        'europe_middle_east_africa' => [
            'name' => 'Europe, Middle East & Africa',
            'sub_regions' => [
                'uk_ireland' => 'UK & Ireland',
                'eu' => 'EU (excluding UK & Ireland)',
                'other_europe' => 'Other Europe',
                'middle_east' => 'Middle East',
                'africa' => 'Africa',
            ],
            'estimated_respondent_share' => 0.35, // ~35% of global academic respondents
        ],
        'asia_pacific' => [
            'name' => 'Asia, Australia & New Zealand',
            'sub_regions' => [
                'east_asia' => 'East Asia (China, Japan, Korea)',
                'south_asia' => 'South Asia (India, Pakistan)',
                'southeast_asia' => 'Southeast Asia',
                'australia_nz' => 'Australia & New Zealand',
            ],
            'estimated_respondent_share' => 0.40, // ~40% of global academic respondents
        ],
    ];

    /**
     * Score tier benchmarks for reputation indicators
     * NOTE: These tiers are ESTIMATES based on analysis of QS ranking data.
     * QS does not publish official tier definitions.
     */
    public const REPUTATION_BENCHMARKS = [
        'world_class' => ['min' => 90, 'label' => 'World Class', 'description' => 'Top 50 globally', 'color' => 'emerald'],
        'excellent' => ['min' => 75, 'label' => 'Excellent', 'description' => 'Top 100 globally', 'color' => 'green'],
        'very_good' => ['min' => 60, 'label' => 'Very Good', 'description' => 'Top 200 globally', 'color' => 'blue'],
        'good' => ['min' => 45, 'label' => 'Good', 'description' => 'Top 400 globally', 'color' => 'yellow'],
        'developing' => ['min' => 30, 'label' => 'Developing', 'description' => 'Top 700 globally', 'color' => 'orange'],
        'emerging' => ['min' => 0, 'label' => 'Emerging', 'description' => 'Building reputation', 'color' => 'red'],
    ];

    /**
     * Comprehensive country targeting data for reputation building
     * NOTE: All values are ESTIMATES for strategic planning. QS does not publish country-specific data.
     * Priority: 5 = Critical, 4 = High, 3 = Medium, 2 = Low, 1 = Emerging
     * Vote pool estimates based on academic population and QS survey participation rates (NOT VERIFIED)
     */
    public const COUNTRY_TARGETING_DATA = [
        // AMERICAS - ~25% of global academic respondents
        'US' => [
            'name' => 'United States',
            'region' => 'americas',
            'priority' => 5,
            'vote_pool_estimate' => 15000,
            'language' => 'English',
            'top_universities' => ['Harvard University', 'MIT', 'Stanford University', 'UC Berkeley', 'Princeton University'],
            'key_conferences' => ['AAU Annual Meeting', 'APLU Annual Meeting', 'ACE Annual Meeting'],
            'notes' => 'Largest single-country academic pool. Focus on research-intensive R1 universities.',
        ],
        'CA' => [
            'name' => 'Canada',
            'region' => 'americas',
            'priority' => 4,
            'vote_pool_estimate' => 3500,
            'language' => 'English/French',
            'top_universities' => ['University of Toronto', 'McGill University', 'UBC', 'University of Alberta', 'McMaster University'],
            'key_conferences' => ['Universities Canada Conference', 'CAGS Annual Conference'],
            'notes' => 'Strong research universities. Bilingual academic community.',
        ],
        'BR' => [
            'name' => 'Brazil',
            'region' => 'americas',
            'priority' => 3,
            'vote_pool_estimate' => 2500,
            'language' => 'Portuguese',
            'top_universities' => ['USP', 'UNICAMP', 'UFRJ', 'UNESP', 'Federal University of Minas Gerais'],
            'key_conferences' => ['SBPC Annual Meeting', 'ANPED National Meeting'],
            'notes' => 'Largest Latin American academic community. Growing research output.',
        ],
        'MX' => [
            'name' => 'Mexico',
            'region' => 'americas',
            'priority' => 3,
            'vote_pool_estimate' => 1800,
            'language' => 'Spanish',
            'top_universities' => ['UNAM', 'Tecnológico de Monterrey', 'IPN', 'UAM', 'University of Guadalajara'],
            'key_conferences' => ['ANUIES Congress', 'COMIE Congress'],
            'notes' => 'Second largest Latin American market. Strong engineering programs.',
        ],
        'AR' => [
            'name' => 'Argentina',
            'region' => 'americas',
            'priority' => 2,
            'vote_pool_estimate' => 1200,
            'language' => 'Spanish',
            'top_universities' => ['University of Buenos Aires', 'National University of La Plata', 'University of Córdoba'],
            'key_conferences' => ['CIN Annual Meeting'],
            'notes' => 'Strong public university system.',
        ],
        'CL' => [
            'name' => 'Chile',
            'region' => 'americas',
            'priority' => 2,
            'vote_pool_estimate' => 800,
            'language' => 'Spanish',
            'top_universities' => ['Pontificia Universidad Católica de Chile', 'University of Chile', 'Universidad de Concepción'],
            'key_conferences' => ['CRUCH Annual Meeting'],
            'notes' => 'Highest research output per capita in Latin America.',
        ],
        'CO' => [
            'name' => 'Colombia',
            'region' => 'americas',
            'priority' => 2,
            'vote_pool_estimate' => 900,
            'language' => 'Spanish',
            'top_universities' => ['Universidad de los Andes', 'Universidad Nacional de Colombia', 'Pontificia Universidad Javeriana'],
            'key_conferences' => ['ASCUN Congress'],
            'notes' => 'Growing research investment and international partnerships.',
        ],

        // EUROPE - Part of ~35% EMEA
        'GB' => [
            'name' => 'United Kingdom',
            'region' => 'europe',
            'priority' => 5,
            'vote_pool_estimate' => 8000,
            'language' => 'English',
            'top_universities' => ['University of Oxford', 'University of Cambridge', 'Imperial College London', 'UCL', 'LSE'],
            'key_conferences' => ['Russell Group Events', 'Universities UK Conference', 'SRHE Annual Conference'],
            'notes' => 'Critical English-speaking market. Russell Group carries significant weight.',
        ],
        'DE' => [
            'name' => 'Germany',
            'region' => 'europe',
            'priority' => 5,
            'vote_pool_estimate' => 5500,
            'language' => 'German/English',
            'top_universities' => ['TU Munich', 'LMU Munich', 'Heidelberg University', 'Humboldt University', 'RWTH Aachen'],
            'key_conferences' => ['HRK Annual Meeting', 'DAAD Events', 'DFG Annual Meeting'],
            'notes' => 'Largest European academic system. Excellence Initiative universities key targets.',
        ],
        'FR' => [
            'name' => 'France',
            'region' => 'europe',
            'priority' => 4,
            'vote_pool_estimate' => 4000,
            'language' => 'French',
            'top_universities' => ['Paris-Saclay', 'PSL University', 'Sorbonne University', 'École Polytechnique', 'École Normale Supérieure'],
            'key_conferences' => ['CPU Conference', 'CNRS Events'],
            'notes' => 'Strong Grandes Écoles system. Recent university mergers created stronger brands.',
        ],
        'NL' => [
            'name' => 'Netherlands',
            'region' => 'europe',
            'priority' => 4,
            'vote_pool_estimate' => 2200,
            'language' => 'Dutch/English',
            'top_universities' => ['University of Amsterdam', 'Delft University of Technology', 'Utrecht University', 'Leiden University', 'Erasmus University Rotterdam'],
            'key_conferences' => ['VSNU Events', 'NWO Conference'],
            'notes' => 'Highly internationalized. English widely used in academia.',
        ],
        'CH' => [
            'name' => 'Switzerland',
            'region' => 'europe',
            'priority' => 4,
            'vote_pool_estimate' => 1800,
            'language' => 'German/French/English',
            'top_universities' => ['ETH Zurich', 'EPFL', 'University of Zurich', 'University of Geneva', 'University of Basel'],
            'key_conferences' => ['Swissuniversities Events', 'SNSF Conference'],
            'notes' => 'Extremely high research quality. ETH/EPFL globally renowned.',
        ],
        'SE' => [
            'name' => 'Sweden',
            'region' => 'europe',
            'priority' => 3,
            'vote_pool_estimate' => 1500,
            'language' => 'Swedish/English',
            'top_universities' => ['Karolinska Institute', 'KTH Royal Institute of Technology', 'Lund University', 'Uppsala University', 'Stockholm University'],
            'key_conferences' => ['SUHF Annual Meeting'],
            'notes' => 'Strong research tradition. Nobel Prize connections.',
        ],
        'IT' => [
            'name' => 'Italy',
            'region' => 'europe',
            'priority' => 3,
            'vote_pool_estimate' => 3000,
            'language' => 'Italian',
            'top_universities' => ['Politecnico di Milano', 'University of Bologna', 'Sapienza University of Rome', 'University of Padua', 'University of Milan'],
            'key_conferences' => ['CRUI Conference'],
            'notes' => 'Large academic community. Growing internationalization.',
        ],
        'ES' => [
            'name' => 'Spain',
            'region' => 'europe',
            'priority' => 3,
            'vote_pool_estimate' => 2500,
            'language' => 'Spanish',
            'top_universities' => ['University of Barcelona', 'Autonomous University of Madrid', 'Autonomous University of Barcelona', 'Complutense University of Madrid', 'University of Valencia'],
            'key_conferences' => ['CRUE Conference'],
            'notes' => 'Gateway to Latin American academic networks.',
        ],
        'BE' => [
            'name' => 'Belgium',
            'region' => 'europe',
            'priority' => 3,
            'vote_pool_estimate' => 1200,
            'language' => 'Dutch/French/English',
            'top_universities' => ['KU Leuven', 'Ghent University', 'UCLouvain', 'VUB', 'University of Antwerp'],
            'key_conferences' => ['VLIR Events', 'F.R.S.-FNRS Events'],
            'notes' => 'EU capital - high international visibility.',
        ],
        'AT' => [
            'name' => 'Austria',
            'region' => 'europe',
            'priority' => 2,
            'vote_pool_estimate' => 1000,
            'language' => 'German/English',
            'top_universities' => ['University of Vienna', 'TU Vienna', 'University of Innsbruck', 'Medical University of Vienna', 'TU Graz'],
            'key_conferences' => ['uniko Conference'],
            'notes' => 'Strong German-speaking academic network.',
        ],
        'DK' => [
            'name' => 'Denmark',
            'region' => 'europe',
            'priority' => 3,
            'vote_pool_estimate' => 900,
            'language' => 'Danish/English',
            'top_universities' => ['University of Copenhagen', 'DTU', 'Aarhus University', 'Aalborg University', 'Copenhagen Business School'],
            'key_conferences' => ['Danish Universities Events'],
            'notes' => 'High research quality per capita.',
        ],
        'NO' => [
            'name' => 'Norway',
            'region' => 'europe',
            'priority' => 2,
            'vote_pool_estimate' => 700,
            'language' => 'Norwegian/English',
            'top_universities' => ['University of Oslo', 'NTNU', 'University of Bergen', 'UiT Arctic University'],
            'key_conferences' => ['UHR Annual Conference'],
            'notes' => 'Strong research funding. Arctic research leadership.',
        ],
        'FI' => [
            'name' => 'Finland',
            'region' => 'europe',
            'priority' => 2,
            'vote_pool_estimate' => 800,
            'language' => 'Finnish/English',
            'top_universities' => ['University of Helsinki', 'Aalto University', 'University of Turku', 'University of Oulu'],
            'key_conferences' => ['UNIFI Events'],
            'notes' => 'Education innovation leader.',
        ],
        'PL' => [
            'name' => 'Poland',
            'region' => 'europe',
            'priority' => 2,
            'vote_pool_estimate' => 1800,
            'language' => 'Polish/English',
            'top_universities' => ['University of Warsaw', 'Jagiellonian University', 'Warsaw University of Technology', 'AGH UST'],
            'key_conferences' => ['KRASP Conference'],
            'notes' => 'Large and growing academic system.',
        ],
        'CZ' => [
            'name' => 'Czech Republic',
            'region' => 'europe',
            'priority' => 2,
            'vote_pool_estimate' => 800,
            'language' => 'Czech/English',
            'top_universities' => ['Charles University', 'Czech Technical University', 'Masaryk University'],
            'key_conferences' => ['Czech Rectors Conference'],
            'notes' => 'Central European research hub.',
        ],
        'PT' => [
            'name' => 'Portugal',
            'region' => 'europe',
            'priority' => 2,
            'vote_pool_estimate' => 700,
            'language' => 'Portuguese',
            'top_universities' => ['University of Lisbon', 'University of Porto', 'University of Coimbra', 'NOVA University'],
            'key_conferences' => ['CRUP Events'],
            'notes' => 'Gateway to Lusophone academic networks.',
        ],
        'IE' => [
            'name' => 'Ireland',
            'region' => 'europe',
            'priority' => 3,
            'vote_pool_estimate' => 600,
            'language' => 'English',
            'top_universities' => ['Trinity College Dublin', 'UCD', 'University College Cork', 'NUI Galway'],
            'key_conferences' => ['IUA Events'],
            'notes' => 'English-speaking EU member. Strong tech sector links.',
        ],
        'GR' => [
            'name' => 'Greece',
            'region' => 'europe',
            'priority' => 2,
            'vote_pool_estimate' => 800,
            'language' => 'Greek/English',
            'top_universities' => ['National Technical University of Athens', 'University of Athens', 'Aristotle University of Thessaloniki'],
            'key_conferences' => ['Greek Rectors Conference'],
            'notes' => 'Strong diaspora academic network.',
        ],
        'RU' => [
            'name' => 'Russia',
            'region' => 'europe',
            'priority' => 3,
            'vote_pool_estimate' => 4000,
            'language' => 'Russian',
            'top_universities' => ['Moscow State University', 'Saint Petersburg State University', 'MIPT', 'HSE University', 'Novosibirsk State University'],
            'key_conferences' => ['Russian Rectors Union Events'],
            'notes' => 'Large academic system. 5-100 Project universities key targets.',
        ],

        // MIDDLE EAST & AFRICA - Part of ~35% EMEA
        'IL' => [
            'name' => 'Israel',
            'region' => 'middle_east',
            'priority' => 4,
            'vote_pool_estimate' => 1200,
            'language' => 'Hebrew/English',
            'top_universities' => ['Hebrew University of Jerusalem', 'Technion', 'Tel Aviv University', 'Weizmann Institute', 'Ben-Gurion University'],
            'key_conferences' => ['CHE Israel Events'],
            'notes' => 'Exceptionally high research output per capita. Strong global academic connections.',
        ],
        'AE' => [
            'name' => 'United Arab Emirates',
            'region' => 'middle_east',
            'priority' => 3,
            'vote_pool_estimate' => 500,
            'language' => 'Arabic/English',
            'top_universities' => ['Khalifa University', 'UAE University', 'American University of Sharjah', 'NYU Abu Dhabi'],
            'key_conferences' => ['GCES Summit', 'QS APPLE Conference'],
            'notes' => 'Regional education hub. High international faculty.',
        ],
        'SA' => [
            'name' => 'Saudi Arabia',
            'region' => 'middle_east',
            'priority' => 3,
            'vote_pool_estimate' => 1000,
            'language' => 'Arabic/English',
            'top_universities' => ['King Saud University', 'KAUST', 'King Abdulaziz University', 'King Fahd University'],
            'key_conferences' => ['Saudi Universities Conference'],
            'notes' => 'Major research investment. KAUST highly internationalized.',
        ],
        'QA' => [
            'name' => 'Qatar',
            'region' => 'middle_east',
            'priority' => 2,
            'vote_pool_estimate' => 300,
            'language' => 'Arabic/English',
            'top_universities' => ['Qatar University', 'Hamad Bin Khalifa University', 'Education City branches'],
            'key_conferences' => ['WISE Summit'],
            'notes' => 'Education City hosts major branch campuses.',
        ],
        'EG' => [
            'name' => 'Egypt',
            'region' => 'middle_east',
            'priority' => 2,
            'vote_pool_estimate' => 1500,
            'language' => 'Arabic/English',
            'top_universities' => ['Cairo University', 'American University in Cairo', 'Ain Shams University', 'Alexandria University'],
            'key_conferences' => ['SCU Events'],
            'notes' => 'Largest Arab academic community.',
        ],
        'ZA' => [
            'name' => 'South Africa',
            'region' => 'africa',
            'priority' => 3,
            'vote_pool_estimate' => 1200,
            'language' => 'English',
            'top_universities' => ['University of Cape Town', 'University of the Witwatersrand', 'Stellenbosch University', 'University of Pretoria'],
            'key_conferences' => ['USAf Conference', 'SARUA Events'],
            'notes' => 'Research leader in Africa. English-speaking advantage.',
        ],
        'NG' => [
            'name' => 'Nigeria',
            'region' => 'africa',
            'priority' => 2,
            'vote_pool_estimate' => 800,
            'language' => 'English',
            'top_universities' => ['University of Ibadan', 'University of Lagos', 'Obafemi Awolowo University', 'University of Nigeria'],
            'key_conferences' => ['NUC Events'],
            'notes' => 'Largest African higher education system by enrollment.',
        ],
        'KE' => [
            'name' => 'Kenya',
            'region' => 'africa',
            'priority' => 2,
            'vote_pool_estimate' => 400,
            'language' => 'English/Swahili',
            'top_universities' => ['University of Nairobi', 'Kenyatta University', 'Strathmore University'],
            'key_conferences' => ['AAU Events'],
            'notes' => 'East African research hub.',
        ],

        // ASIA-PACIFIC - ~40% of global academic respondents
        'CN' => [
            'name' => 'China',
            'region' => 'asia',
            'priority' => 5,
            'vote_pool_estimate' => 12000,
            'language' => 'Mandarin/English',
            'top_universities' => ['Tsinghua University', 'Peking University', 'Fudan University', 'Shanghai Jiao Tong University', 'Zhejiang University'],
            'key_conferences' => ['CUAA Events', 'MOE Higher Education Forum', 'C9 League Events'],
            'notes' => 'Second largest academic pool globally. C9 League critical. Double First Class universities priority.',
        ],
        'JP' => [
            'name' => 'Japan',
            'region' => 'asia',
            'priority' => 5,
            'vote_pool_estimate' => 6000,
            'language' => 'Japanese/English',
            'top_universities' => ['University of Tokyo', 'Kyoto University', 'Osaka University', 'Tokyo Institute of Technology', 'Tohoku University'],
            'key_conferences' => ['JANU Annual Meeting', 'JST Events'],
            'notes' => 'Third largest national academic system. Imperial universities key targets.',
        ],
        'KR' => [
            'name' => 'South Korea',
            'region' => 'asia',
            'priority' => 5,
            'vote_pool_estimate' => 4000,
            'language' => 'Korean/English',
            'top_universities' => ['Seoul National University', 'KAIST', 'POSTECH', 'Yonsei University', 'Korea University'],
            'key_conferences' => ['KCUE Events', 'NRF Conference'],
            'notes' => 'Very high research output. SKY universities highly influential.',
        ],
        'AU' => [
            'name' => 'Australia',
            'region' => 'oceania',
            'priority' => 5,
            'vote_pool_estimate' => 4500,
            'language' => 'English',
            'top_universities' => ['University of Melbourne', 'University of Sydney', 'Australian National University', 'University of Queensland', 'UNSW Sydney'],
            'key_conferences' => ['Universities Australia Conference', 'Go8 Events'],
            'notes' => 'Critical English-speaking market. Group of Eight highly influential.',
        ],
        'SG' => [
            'name' => 'Singapore',
            'region' => 'asia',
            'priority' => 4,
            'vote_pool_estimate' => 1500,
            'language' => 'English',
            'top_universities' => ['National University of Singapore', 'Nanyang Technological University', 'Singapore Management University'],
            'key_conferences' => ['ASAIHL Events', 'QS APPLE Conference'],
            'notes' => 'Exceptional research quality. English-speaking hub for Asia.',
        ],
        'HK' => [
            'name' => 'Hong Kong',
            'region' => 'asia',
            'priority' => 4,
            'vote_pool_estimate' => 1200,
            'language' => 'English/Cantonese',
            'top_universities' => ['University of Hong Kong', 'HKUST', 'Chinese University of Hong Kong', 'City University of Hong Kong', 'Hong Kong Polytechnic University'],
            'key_conferences' => ['UGC Events'],
            'notes' => 'High-density research excellence. English-medium instruction.',
        ],
        'IN' => [
            'name' => 'India',
            'region' => 'asia',
            'priority' => 5,
            'vote_pool_estimate' => 8000,
            'language' => 'English/Hindi',
            'top_universities' => ['IIT Bombay', 'IIT Delhi', 'IISc Bangalore', 'IIT Madras', 'IIT Kanpur'],
            'key_conferences' => ['AIU Annual Meet', 'IIT Directors Conference'],
            'notes' => 'Massive academic pool. IITs and IISc globally recognized. English-medium.',
        ],
        'MY' => [
            'name' => 'Malaysia',
            'region' => 'asia',
            'priority' => 3,
            'vote_pool_estimate' => 1500,
            'language' => 'Malay/English',
            'top_universities' => ['University of Malaya', 'Universiti Putra Malaysia', 'Universiti Kebangsaan Malaysia', 'Universiti Sains Malaysia', 'Universiti Teknologi Malaysia'],
            'key_conferences' => ['MOHE Events', 'ASAIHL Events'],
            'notes' => 'Growing research investment. English widely used in universities.',
        ],
        'TH' => [
            'name' => 'Thailand',
            'region' => 'asia',
            'priority' => 2,
            'vote_pool_estimate' => 1000,
            'language' => 'Thai/English',
            'top_universities' => ['Chulalongkorn University', 'Mahidol University', 'Chiang Mai University', 'KMUTT'],
            'key_conferences' => ['CUPT Events'],
            'notes' => 'Largest ASEAN academic system.',
        ],
        'ID' => [
            'name' => 'Indonesia',
            'region' => 'asia',
            'priority' => 3,
            'vote_pool_estimate' => 1800,
            'language' => 'Indonesian/English',
            'top_universities' => ['University of Indonesia', 'Bandung Institute of Technology', 'Gadjah Mada University', 'Airlangga University'],
            'key_conferences' => ['APTIK Events'],
            'notes' => 'Largest Southeast Asian country. Growing research output.',
        ],
        'PH' => [
            'name' => 'Philippines',
            'region' => 'asia',
            'priority' => 2,
            'vote_pool_estimate' => 800,
            'language' => 'Filipino/English',
            'top_universities' => ['University of the Philippines', 'Ateneo de Manila University', 'De La Salle University'],
            'key_conferences' => ['PACU Events'],
            'notes' => 'English-speaking academic community.',
        ],
        'VN' => [
            'name' => 'Vietnam',
            'region' => 'asia',
            'priority' => 2,
            'vote_pool_estimate' => 1200,
            'language' => 'Vietnamese/English',
            'top_universities' => ['Vietnam National University Hanoi', 'Vietnam National University Ho Chi Minh City', 'Hanoi University of Science and Technology'],
            'key_conferences' => ['MOET Events'],
            'notes' => 'Rapidly growing higher education system.',
        ],
        'TW' => [
            'name' => 'Taiwan',
            'region' => 'asia',
            'priority' => 4,
            'vote_pool_estimate' => 2500,
            'language' => 'Mandarin/English',
            'top_universities' => ['National Taiwan University', 'National Tsing Hua University', 'National Chiao Tung University', 'National Cheng Kung University'],
            'key_conferences' => ['FICHET Events'],
            'notes' => 'High research output in engineering and sciences.',
        ],
        'PK' => [
            'name' => 'Pakistan',
            'region' => 'asia',
            'priority' => 2,
            'vote_pool_estimate' => 1500,
            'language' => 'Urdu/English',
            'top_universities' => ['Quaid-i-Azam University', 'LUMS', 'NUST', 'University of Punjab'],
            'key_conferences' => ['HEC Events'],
            'notes' => 'Large academic population. English-medium instruction common.',
        ],
        'BD' => [
            'name' => 'Bangladesh',
            'region' => 'asia',
            'priority' => 2,
            'vote_pool_estimate' => 800,
            'language' => 'Bengali/English',
            'top_universities' => ['University of Dhaka', 'BUET', 'University of Chittagong'],
            'key_conferences' => ['UGC Bangladesh Events'],
            'notes' => 'Growing academic system.',
        ],
        'NZ' => [
            'name' => 'New Zealand',
            'region' => 'oceania',
            'priority' => 3,
            'vote_pool_estimate' => 1000,
            'language' => 'English',
            'top_universities' => ['University of Auckland', 'University of Otago', 'Victoria University of Wellington', 'University of Canterbury'],
            'key_conferences' => ['Universities New Zealand Events'],
            'notes' => 'English-speaking. Strong research quality per capita.',
        ],
    ];

    /**
     * Academic voter profile criteria for database filtering
     * NOTE: These are BEST PRACTICE RECOMMENDATIONS based on QS survey targeting principles.
     * QS does not publish specific eligibility criteria beyond basic survey rules.
     */
    public const ACADEMIC_PROFILE_CRITERIA = [
        'ideal' => [
            'positions' => ['Full Professor', 'Professor', 'Chair Professor', 'Distinguished Professor', 'Endowed Chair'],
            'min_experience_years' => 10,
            'min_h_index' => 20,
            'min_publications' => 50,
            'institution_tier' => 'Top 200 QS ranked',
            'recent_activity' => 'Published within last 2 years',
            'international_network' => 'Collaborated with 10+ countries',
            'description' => 'Senior academics with established international reputation. Votes carry highest implicit weight.',
        ],
        'high_value' => [
            'positions' => ['Associate Professor', 'Reader', 'Senior Lecturer', 'Research Professor'],
            'min_experience_years' => 7,
            'min_h_index' => 12,
            'min_publications' => 25,
            'institution_tier' => 'Top 500 QS ranked',
            'recent_activity' => 'Published within last 3 years',
            'international_network' => 'Collaborated with 5+ countries',
            'description' => 'Mid-career academics with growing international presence.',
        ],
        'standard' => [
            'positions' => ['Assistant Professor', 'Lecturer', 'Research Fellow', 'Postdoctoral Researcher'],
            'min_experience_years' => 3,
            'min_h_index' => 5,
            'min_publications' => 10,
            'institution_tier' => 'Top 1000 QS ranked',
            'recent_activity' => 'Published within last 3 years',
            'international_network' => 'Collaborated with 2+ countries',
            'description' => 'Early-career academics who are active researchers.',
        ],
        'survey_eligibility' => [
            // VERIFIED from official QS methodology (topuniversities.com/methodology)
            'verified_rules' => [
                'Cannot vote for their own institution',
                'Only participants\' most recent responses are used',
                'Data is collated over a five-year rolling period',
                'Regional weightings are applied to counter response rate discrepancies',
            ],
            // Best practice recommendations (not official QS requirements)
            'targeting_recommendations' => [
                'Focus on academics with research/teaching roles at recognized institutions',
                'Prioritize academics with international visibility and publication records',
                'Target academics who are actively engaged in their field',
                'Consider academics who have collaborated internationally',
            ],
            'source' => 'https://www.topuniversities.com/world-university-rankings/methodology',
        ],
    ];

    /**
     * Verified QS Vote Weighting Rules
     * Source: https://support.qs.com/hc/en-gb/articles/4405952675346 and 4407794203410
     * These are OFFICIAL rules that affect how votes are weighted
     */
    public const QS_VOTE_WEIGHTING_RULES = [
        'academic_reputation' => [
            'regional_familiarity' => [
                'rule' => 'Votes from respondents familiar with the region are weighted HIGHER',
                'implication' => 'Target academics who have experience/connections in the university\'s region',
                'strategy' => 'Prioritize academics who have worked, studied, or collaborated in your region',
            ],
            'faculty_knowledge' => [
                'rule' => 'Votes from academics expressing knowledge of a SINGLE specific discipline are weighted HIGHER',
                'implication' => 'Specialists are more valuable than generalists',
                'strategy' => 'Target academics with focused expertise in specific subject areas rather than broad generalists',
            ],
            'domestic_competition' => [
                'rule' => 'Institutions in larger countries with more recognized universities face more domestic competition',
                'implication' => 'Domestic votes are adjusted for country size and competition',
                'strategy' => 'For international votes, focus on smaller countries with fewer competing institutions',
            ],
            'self_nomination_excluded' => [
                'rule' => 'Academics cannot vote for their own institution',
                'implication' => 'Only external academics count',
                'strategy' => 'Focus 100% on academics from other institutions',
            ],
        ],
        'employer_reputation' => [
            'regional_familiarity' => [
                'rule' => 'Votes from employers familiar with the region are weighted HIGHER',
                'implication' => 'Target employers who recruit or operate in the university\'s region',
                'strategy' => 'Prioritize employers with regional offices or recruitment activities in your area',
            ],
            'discipline_focus' => [
                'rule' => 'Votes from employers expressing knowledge in FEWER disciplines are weighted HIGHER',
                'implication' => 'Industry-specific employers are more valuable than conglomerates',
                'strategy' => 'Target employers focused on specific industries aligned with your programs',
            ],
            'nomination_limit' => [
                'rule' => 'Employers can nominate up to 10 institutions',
                'implication' => 'Getting on an employer\'s top 10 list is crucial',
                'strategy' => 'Build strong, memorable relationships with fewer employers rather than shallow outreach to many',
            ],
        ],
        'key_insights' => [
            'Focus on QUALITY over quantity - specialist votes count more than generalist votes',
            'Regional familiarity matters - voters who know your region are weighted higher',
            'International votes are weighted 5.67x higher for AR (85% vs 15% split)',
            'Recency matters - most recent 3 years count at full weight',
            'Build relationships with focused experts in specific disciplines',
        ],
    ];

    /**
     * Employer voter profile criteria for database filtering
     * NOTE: These are BEST PRACTICE RECOMMENDATIONS for targeting employers.
     * QS does not publish specific criteria for employer survey eligibility.
     */
    public const EMPLOYER_PROFILE_CRITERIA = [
        'ideal' => [
            'company_types' => ['Fortune 500', 'Global 500', 'Forbes Global 2000', 'Major National Employers'],
            'company_size' => '10,000+ employees',
            'positions' => ['Chief Human Resources Officer', 'VP of Talent Acquisition', 'Global Head of University Relations', 'Chief People Officer'],
            'hiring_volume' => '500+ graduate hires annually',
            'geographic_reach' => 'Operations in 20+ countries',
            'industries' => 'All major sectors',
            'description' => 'C-suite and VP-level HR leaders at global corporations.',
        ],
        'high_value' => [
            'company_types' => ['Large Multinationals', 'Major Regional Employers', 'Leading Industry Players'],
            'company_size' => '1,000-10,000 employees',
            'positions' => ['HR Director', 'Talent Acquisition Director', 'University Recruitment Manager', 'Head of Graduate Programs'],
            'hiring_volume' => '100+ graduate hires annually',
            'geographic_reach' => 'Operations in 5+ countries',
            'industries' => 'Aligned with university strengths',
            'description' => 'Senior HR professionals at significant employers.',
        ],
        'standard' => [
            'company_types' => ['Growing Companies', 'Regional Leaders', 'Industry Specialists'],
            'company_size' => '250-1,000 employees',
            'positions' => ['HR Manager', 'Recruitment Manager', 'Campus Recruitment Lead', 'Graduate Program Manager'],
            'hiring_volume' => '20+ graduate hires annually',
            'geographic_reach' => 'National or multi-country',
            'industries' => 'Aligned with university programs',
            'description' => 'HR professionals involved in graduate recruitment.',
        ],
        'industries_by_faculty' => [
            'arts_humanities' => ['Media & Entertainment', 'Publishing', 'Museums & Cultural Institutions', 'Design Agencies', 'Advertising', 'Non-profits'],
            'engineering_technology' => ['Technology', 'Automotive', 'Aerospace', 'Manufacturing', 'Telecommunications', 'Energy', 'Construction'],
            'life_sciences_medicine' => ['Pharmaceuticals', 'Healthcare', 'Biotechnology', 'Medical Devices', 'Hospitals', 'Research Institutes'],
            'natural_sciences' => ['Chemical', 'Energy', 'Environmental', 'Materials', 'Research Labs', 'Government Science Agencies'],
            'social_sciences_management' => ['Consulting', 'Finance', 'Banking', 'Insurance', 'Retail', 'FMCG', 'Government', 'International Organizations'],
        ],
        'survey_eligibility' => [
            // VERIFIED from official QS methodology (topuniversities.com/methodology)
            'verified_rules' => [
                'Higher weighting is given to votes for universities from outside their own country',
                'Survey asks employers to identify universities producing the best graduates',
            ],
            // Best practice recommendations (not official QS requirements)
            'targeting_recommendations' => [
                'Focus on employers involved in graduate hiring decisions',
                'Prioritize employers with international hiring experience',
                'Target employers who recruit from multiple universities globally',
            ],
            'source' => 'https://www.topuniversities.com/world-university-rankings/methodology',
        ],
    ];

    /**
     * Faculty-specific conference and journal guide
     * NOTE: Conference/journal data is based on general academic knowledge.
     * Attendance figures and impact factors are approximate and may change.
     */
    public const CONFERENCE_JOURNAL_GUIDE = [
        'arts_humanities' => [
            'name' => 'Arts & Humanities',
            'top_conferences' => [
                ['name' => 'Modern Language Association (MLA) Annual Convention', 'location' => 'USA (rotating)', 'attendees' => '7000+', 'timing' => 'January'],
                ['name' => 'American Historical Association (AHA) Annual Meeting', 'location' => 'USA (rotating)', 'attendees' => '5000+', 'timing' => 'January'],
                ['name' => 'College Art Association (CAA) Annual Conference', 'location' => 'USA (rotating)', 'attendees' => '5000+', 'timing' => 'February'],
                ['name' => 'European Association of Archaeologists (EAA) Annual Meeting', 'location' => 'Europe (rotating)', 'attendees' => '3000+', 'timing' => 'September'],
                ['name' => 'Association for Asian Studies (AAS) Annual Conference', 'location' => 'USA (rotating)', 'attendees' => '3500+', 'timing' => 'March'],
                ['name' => 'International Congress of Historical Sciences', 'location' => 'Rotating globally', 'attendees' => '2000+', 'timing' => 'Every 5 years'],
                ['name' => 'American Philosophical Association (APA) Meetings', 'location' => 'USA (rotating)', 'attendees' => '3000+', 'timing' => 'January/March/April'],
                ['name' => 'European Society for the Study of English (ESSE) Conference', 'location' => 'Europe (rotating)', 'attendees' => '1500+', 'timing' => 'August/September'],
            ],
            'top_journals' => [
                'American Historical Review', 'The Art Bulletin', 'New Literary History', 'Philosophy and Phenomenological Research',
                'The Journal of Philosophy', 'Mind', 'Past & Present', 'Speculum', 'The Classical Quarterly', 'Theatre Journal',
            ],
            'key_networks' => ['Humanities Commons', 'H-Net', 'ACLS', 'NEH', 'British Academy', 'AHRC'],
            'funding_bodies' => ['NEH (USA)', 'AHRC (UK)', 'ERC (EU)', 'SSHRC (Canada)', 'ARC (Australia)'],
        ],
        'engineering_technology' => [
            'name' => 'Engineering & Technology',
            'top_conferences' => [
                ['name' => 'IEEE/CVF CVPR (Computer Vision)', 'location' => 'USA/Global', 'attendees' => '9000+', 'timing' => 'June'],
                ['name' => 'NeurIPS (Machine Learning)', 'location' => 'Global', 'attendees' => '15000+', 'timing' => 'December'],
                ['name' => 'ACM SIGCOMM (Networking)', 'location' => 'Global', 'attendees' => '1000+', 'timing' => 'August'],
                ['name' => 'IEEE ICRA (Robotics)', 'location' => 'Global', 'attendees' => '4000+', 'timing' => 'May'],
                ['name' => 'ACM CHI (Human-Computer Interaction)', 'location' => 'Global', 'attendees' => '4000+', 'timing' => 'April/May'],
                ['name' => 'ASME IMECE (Mechanical Engineering)', 'location' => 'USA', 'attendees' => '4000+', 'timing' => 'November'],
                ['name' => 'AIChE Annual Meeting (Chemical Engineering)', 'location' => 'USA', 'attendees' => '6000+', 'timing' => 'November'],
                ['name' => 'ASCE Conferences (Civil Engineering)', 'location' => 'USA/Global', 'attendees' => 'Varies', 'timing' => 'Various'],
            ],
            'top_journals' => [
                'Nature Electronics', 'IEEE TPAMI', 'ACM Computing Surveys', 'Science Robotics', 'JMLR',
                'IEEE Transactions on Information Theory', 'Journal of Mechanical Design', 'AIChE Journal', 'Cement and Concrete Research', 'Automatica',
            ],
            'key_networks' => ['IEEE', 'ACM', 'ASME', 'ASCE', 'AIChE', 'IET', 'SPIE'],
            'funding_bodies' => ['NSF (USA)', 'EPSRC (UK)', 'DFG (Germany)', 'ERC (EU)', 'JSPS (Japan)'],
        ],
        'life_sciences_medicine' => [
            'name' => 'Life Sciences & Medicine',
            'top_conferences' => [
                ['name' => 'ASCO Annual Meeting (Oncology)', 'location' => 'Chicago, USA', 'attendees' => '40000+', 'timing' => 'June'],
                ['name' => 'American Heart Association (AHA) Scientific Sessions', 'location' => 'USA (rotating)', 'attendees' => '15000+', 'timing' => 'November'],
                ['name' => 'FASEB SRC Series (Biomedical)', 'location' => 'USA', 'attendees' => 'Varies', 'timing' => 'Various'],
                ['name' => 'EMBO Conferences (Molecular Biology)', 'location' => 'Europe', 'attendees' => 'Varies', 'timing' => 'Various'],
                ['name' => 'AACR Annual Meeting (Cancer Research)', 'location' => 'USA', 'attendees' => '22000+', 'timing' => 'April'],
                ['name' => 'Society for Neuroscience (SfN) Annual Meeting', 'location' => 'USA', 'attendees' => '30000+', 'timing' => 'November'],
                ['name' => 'European Congress of Clinical Microbiology (ECCMID)', 'location' => 'Europe', 'attendees' => '14000+', 'timing' => 'April'],
                ['name' => 'American Psychological Association (APA) Convention', 'location' => 'USA', 'attendees' => '12000+', 'timing' => 'August'],
            ],
            'top_journals' => [
                'New England Journal of Medicine', 'The Lancet', 'Nature Medicine', 'Cell', 'JAMA',
                'Nature Genetics', 'Science Translational Medicine', 'Nature Neuroscience', 'The BMJ', 'Nature Biotechnology',
            ],
            'key_networks' => ['NIH', 'WHO', 'EMBO', 'AACR', 'AHA', 'Wellcome Trust Network'],
            'funding_bodies' => ['NIH (USA)', 'Wellcome Trust (UK)', 'MRC (UK)', 'ERC (EU)', 'CIHR (Canada)', 'NHMRC (Australia)'],
        ],
        'natural_sciences' => [
            'name' => 'Natural Sciences',
            'top_conferences' => [
                ['name' => 'American Physical Society (APS) March Meeting', 'location' => 'USA', 'attendees' => '12000+', 'timing' => 'March'],
                ['name' => 'American Chemical Society (ACS) National Meetings', 'location' => 'USA', 'attendees' => '15000+', 'timing' => 'Spring/Fall'],
                ['name' => 'AGU Fall Meeting (Earth Sciences)', 'location' => 'San Francisco, USA', 'attendees' => '25000+', 'timing' => 'December'],
                ['name' => 'European Geosciences Union (EGU) General Assembly', 'location' => 'Vienna, Austria', 'attendees' => '16000+', 'timing' => 'April'],
                ['name' => 'International Congress of Mathematicians (ICM)', 'location' => 'Rotating globally', 'attendees' => '5000+', 'timing' => 'Every 4 years'],
                ['name' => 'MRS Fall Meeting (Materials Science)', 'location' => 'Boston, USA', 'attendees' => '6000+', 'timing' => 'November/December'],
                ['name' => 'Ecological Society of America (ESA) Annual Meeting', 'location' => 'USA', 'attendees' => '4000+', 'timing' => 'August'],
                ['name' => 'IUPAC World Chemistry Congress', 'location' => 'Rotating globally', 'attendees' => '2000+', 'timing' => 'Biennial'],
            ],
            'top_journals' => [
                'Nature', 'Science', 'Physical Review Letters', 'Journal of the American Chemical Society', 'Angewandte Chemie',
                'Nature Physics', 'Nature Chemistry', 'Nature Geoscience', 'Annals of Mathematics', 'PNAS',
            ],
            'key_networks' => ['APS', 'ACS', 'AGU', 'EGU', 'IMU', 'IUPAC', 'Royal Society', 'National Academies'],
            'funding_bodies' => ['NSF (USA)', 'DOE (USA)', 'STFC (UK)', 'DFG (Germany)', 'ERC (EU)', 'JSPS (Japan)'],
        ],
        'social_sciences_management' => [
            'name' => 'Social Sciences & Management',
            'top_conferences' => [
                ['name' => 'Academy of Management (AOM) Annual Meeting', 'location' => 'USA', 'attendees' => '10000+', 'timing' => 'August'],
                ['name' => 'American Economic Association (AEA) Annual Meeting', 'location' => 'USA', 'attendees' => '13000+', 'timing' => 'January'],
                ['name' => 'American Political Science Association (APSA) Annual Meeting', 'location' => 'USA', 'attendees' => '7000+', 'timing' => 'September'],
                ['name' => 'American Sociological Association (ASA) Annual Meeting', 'location' => 'USA', 'attendees' => '6000+', 'timing' => 'August'],
                ['name' => 'American Finance Association (AFA) Annual Meeting', 'location' => 'USA', 'attendees' => '2500+', 'timing' => 'January'],
                ['name' => 'INFORMS Annual Meeting (Operations Research)', 'location' => 'USA', 'attendees' => '6000+', 'timing' => 'October/November'],
                ['name' => 'European Group for Organizational Studies (EGOS) Colloquium', 'location' => 'Europe (rotating)', 'attendees' => '3000+', 'timing' => 'July'],
                ['name' => 'World Congress of the International Political Science Association', 'location' => 'Rotating globally', 'attendees' => '3000+', 'timing' => 'Every 2 years'],
            ],
            'top_journals' => [
                'Quarterly Journal of Economics', 'American Economic Review', 'Journal of Finance', 'Academy of Management Review',
                'American Political Science Review', 'American Sociological Review', 'Administrative Science Quarterly', 'Strategic Management Journal',
                'Journal of Marketing', 'American Journal of Sociology',
            ],
            'key_networks' => ['AACSB', 'EFMD', 'AOM', 'AEA', 'APSA', 'ISA', 'EGOS'],
            'funding_bodies' => ['NSF Social Sciences (USA)', 'ESRC (UK)', 'DFG (Germany)', 'ERC (EU)', 'SSHRC (Canada)'],
        ],
    ];

    /**
     * Get comprehensive analytics for a university's QS rankings
     */
    public function getAnalytics(University $university): array
    {
        $qsProvider = RankingProvider::where('code', 'qs')->first();
        
        if (!$qsProvider) {
            return $this->getEmptyAnalytics();
        }

        $rankings = $university->rankings()
            ->where('ranking_provider_id', $qsProvider->id)
            ->orderBy('year', 'desc')
            ->get();

        if ($rankings->isEmpty()) {
            return $this->getEmptyAnalytics();
        }

        $latestRanking = $rankings->first();
        $previousRanking = $rankings->count() > 1 ? $rankings->skip(1)->first() : null;
        $metrics = $latestRanking->metrics_data ?? [];

        return [
            'hasData' => true,
            'provider' => $qsProvider,
            'summary' => $this->getSummary($latestRanking, $previousRanking, $metrics),
            'progression' => $this->getProgression($rankings),
            'lensPerformance' => $this->getLensPerformance($metrics),
            'metricDetails' => $this->getMetricDetails($metrics, $rankings),
            'strengthsWeaknesses' => $this->getStrengthsAndWeaknesses($metrics),
            'improvementPriorities' => $this->calculateImprovementPriority($metrics),
            'recommendations' => $this->generateRecommendations($metrics, $latestRanking),
            'yearComparison' => $this->getYearOverYearComparison($rankings),
            'rankings' => $rankings,
        ];
    }

    /**
     * Get empty analytics structure
     */
    protected function getEmptyAnalytics(): array
    {
        return [
            'hasData' => false,
            'provider' => null,
            'summary' => null,
            'progression' => [],
            'lensPerformance' => [],
            'metricDetails' => [],
            'strengthsWeaknesses' => ['strengths' => [], 'weaknesses' => []],
            'improvementPriorities' => [],
            'recommendations' => [],
            'yearComparison' => [],
            'rankings' => collect(),
        ];
    }

    /**
     * Get executive summary data
     */
    protected function getSummary(?UniversityRanking $latest, ?UniversityRanking $previous, array $metrics): array
    {
        $worldRankChange = null;
        $scoreChange = null;
        
        if ($previous) {
            if ($latest->world_ranking && $previous->world_ranking) {
                $worldRankChange = $previous->world_ranking - $latest->world_ranking; // Positive = improved
            }
            if ($latest->overall_score && $previous->overall_score) {
                $scoreChange = $latest->overall_score - $previous->overall_score;
            }
        }

        $weightedScore = $this->calculateWeightedScore($metrics);
        $quickWin = $this->findQuickWinOpportunity($metrics);

        return [
            'year' => $latest->year,
            'worldRanking' => $latest->world_ranking,
            'worldRankChange' => $worldRankChange,
            'overallScore' => $latest->overall_score,
            'scoreChange' => $scoreChange,
            'weightedScore' => $weightedScore,
            'quickWin' => $quickWin,
            'yearsOfData' => null, // Will be set by caller
        ];
    }

    /**
     * Calculate weighted score based on QS methodology
     */
    public function calculateWeightedScore(array $metrics): ?float
    {
        if (empty($metrics)) {
            return null;
        }

        $totalWeight = 0;
        $weightedSum = 0;

        foreach (self::METRIC_WEIGHTS as $metric => $weight) {
            if (isset($metrics[$metric]) && is_numeric($metrics[$metric])) {
                $weightedSum += $metrics[$metric] * $weight;
                $totalWeight += $weight;
            }
        }

        if ($totalWeight === 0) {
            return null;
        }

        // Normalize to account for missing metrics
        return round($weightedSum / $totalWeight * 100, 2) / 100 * $totalWeight * 100;
    }

    /**
     * Find the quick win opportunity (metric with best improvement potential)
     */
    protected function findQuickWinOpportunity(array $metrics): ?array
    {
        $priorities = $this->calculateImprovementPriority($metrics);
        
        if (empty($priorities)) {
            return null;
        }

        $topPriority = $priorities[0];
        
        return [
            'metric' => $topPriority['metric'],
            'label' => $topPriority['label'],
            'currentScore' => $topPriority['score'],
            'potentialGain' => round($topPriority['weight'] * 5, 2), // 5-point improvement potential
            'weight' => $topPriority['weight'] * 100,
        ];
    }

    /**
     * Get ranking progression data for charts
     */
    protected function getProgression(Collection $rankings): array
    {
        $data = $rankings->sortBy('year')->map(function ($ranking) {
            return [
                'year' => $ranking->year,
                'worldRanking' => $ranking->world_ranking,
                'overallScore' => $ranking->overall_score,
            ];
        })->values()->toArray();

        return $data;
    }

    /**
     * Calculate performance by lens (QS methodology groupings)
     */
    public function getLensPerformance(array $metrics): array
    {
        $lensScores = [];

        foreach (self::LENS_GROUPS as $lensKey => $lens) {
            $lensMetrics = [];
            $totalScore = 0;
            $totalWeight = 0;

            foreach ($lens['metrics'] as $metricKey) {
                $score = $metrics[$metricKey] ?? null;
                $weight = self::METRIC_WEIGHTS[$metricKey] ?? 0;
                
                $lensMetrics[] = [
                    'key' => $metricKey,
                    'label' => self::METRIC_LABELS[$metricKey] ?? $metricKey,
                    'score' => $score,
                    'weight' => $weight * 100,
                ];

                if ($score !== null && is_numeric($score)) {
                    $totalScore += $score * $weight;
                    $totalWeight += $weight;
                }
            }

            $avgScore = $totalWeight > 0 ? round($totalScore / $totalWeight, 1) : null;

            $lensScores[$lensKey] = [
                'name' => $lens['name'],
                'weight' => $lens['weight'] * 100,
                'color' => $lens['color'],
                'score' => $avgScore,
                'metrics' => $lensMetrics,
            ];
        }

        return $lensScores;
    }

    /**
     * Get detailed metric analysis
     */
    protected function getMetricDetails(array $metrics, Collection $rankings): array
    {
        $details = [];

        foreach (self::METRIC_WEIGHTS as $metricKey => $weight) {
            $score = $metrics[$metricKey] ?? null;
            $rank = $metrics[$metricKey . '_rank'] ?? null;
            
            // Get historical trend
            $trend = $rankings->sortBy('year')->map(function ($ranking) use ($metricKey) {
                $data = $ranking->metrics_data ?? [];
                return [
                    'year' => $ranking->year,
                    'value' => $data[$metricKey] ?? null,
                ];
            })->filter(fn($item) => $item['value'] !== null)->values()->toArray();

            // Calculate YoY change
            $yoyChange = null;
            if (count($trend) >= 2) {
                $latest = end($trend);
                $previous = $trend[count($trend) - 2];
                if ($latest['value'] !== null && $previous['value'] !== null) {
                    $yoyChange = round($latest['value'] - $previous['value'], 1);
                }
            }

            // Determine performance level
            $performanceLevel = $this->getPerformanceLevel($score);

            $details[$metricKey] = [
                'key' => $metricKey,
                'label' => self::METRIC_LABELS[$metricKey] ?? $metricKey,
                'score' => $score,
                'rank' => $rank,
                'weight' => $weight * 100,
                'weightedContribution' => $score !== null ? round($score * $weight, 2) : null,
                'yoyChange' => $yoyChange,
                'trend' => $trend,
                'performanceLevel' => $performanceLevel,
                'gap' => $score !== null ? round(100 - $score, 1) : null,
            ];
        }

        return $details;
    }

    /**
     * Get performance level classification
     */
    protected function getPerformanceLevel(?float $score): string
    {
        if ($score === null) {
            return 'unknown';
        }
        if ($score >= 80) {
            return 'excellent';
        }
        if ($score >= 60) {
            return 'good';
        }
        if ($score >= 40) {
            return 'average';
        }
        return 'needs_improvement';
    }

    /**
     * Identify strengths and weaknesses
     */
    public function getStrengthsAndWeaknesses(array $metrics): array
    {
        $scored = [];

        foreach (self::METRIC_WEIGHTS as $metric => $weight) {
            if (isset($metrics[$metric]) && is_numeric($metrics[$metric])) {
                $scored[] = [
                    'metric' => $metric,
                    'label' => self::METRIC_LABELS[$metric] ?? $metric,
                    'score' => $metrics[$metric],
                    'weight' => $weight * 100,
                ];
            }
        }

        // Sort by score
        usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);

        return [
            'strengths' => array_slice($scored, 0, 3),
            'weaknesses' => array_slice(array_reverse($scored), 0, 3),
        ];
    }

    /**
     * Calculate improvement priorities using weighted opportunity score
     * Formula: Priority = (100 - Current_Score) × Weight
     */
    public function calculateImprovementPriority(array $metrics): array
    {
        $priorities = [];

        foreach (self::METRIC_WEIGHTS as $metric => $weight) {
            $score = $metrics[$metric] ?? null;
            
            if ($score !== null && is_numeric($score)) {
                $gap = 100 - $score;
                $priorityScore = $gap * $weight;
                $potentialImpact = $gap * $weight; // Max points gainable
                
                $priorities[] = [
                    'metric' => $metric,
                    'label' => self::METRIC_LABELS[$metric] ?? $metric,
                    'score' => $score,
                    'weight' => $weight,
                    'gap' => round($gap, 1),
                    'priorityScore' => round($priorityScore, 2),
                    'potentialImpact' => round($potentialImpact, 2),
                    'impactLevel' => $this->getImpactLevel($weight),
                ];
            }
        }

        // Sort by priority score (highest first)
        usort($priorities, fn($a, $b) => $b['priorityScore'] <=> $a['priorityScore']);

        return $priorities;
    }

    /**
     * Get impact level based on weight
     */
    protected function getImpactLevel(float $weight): string
    {
        if ($weight >= 0.20) {
            return 'critical';
        }
        if ($weight >= 0.10) {
            return 'high';
        }
        if ($weight >= 0.05) {
            return 'medium';
        }
        return 'low';
    }

    /**
     * Simulate the impact of improving a specific metric
     */
    public function simulateImprovement(array $metrics, string $field, float $increase): array
    {
        if (!isset(self::METRIC_WEIGHTS[$field])) {
            return ['error' => 'Invalid metric field'];
        }

        $currentScore = $metrics[$field] ?? 0;
        $newScore = min(100, $currentScore + $increase);
        $weight = self::METRIC_WEIGHTS[$field];
        
        $currentWeighted = $this->calculateWeightedScore($metrics);
        
        $newMetrics = $metrics;
        $newMetrics[$field] = $newScore;
        $newWeighted = $this->calculateWeightedScore($newMetrics);

        return [
            'field' => $field,
            'label' => self::METRIC_LABELS[$field] ?? $field,
            'currentScore' => $currentScore,
            'newScore' => $newScore,
            'increase' => $increase,
            'weight' => $weight * 100,
            'currentWeightedTotal' => $currentWeighted,
            'newWeightedTotal' => $newWeighted,
            'overallGain' => $newWeighted !== null && $currentWeighted !== null 
                ? round($newWeighted - $currentWeighted, 2) 
                : null,
            'directImpact' => round($increase * $weight, 2),
        ];
    }

    /**
     * Get year-over-year comparison data
     */
    public function getYearOverYearComparison(Collection $rankings): array
    {
        if ($rankings->count() < 2) {
            return [];
        }

        $sortedRankings = $rankings->sortByDesc('year')->take(2);
        $latest = $sortedRankings->first();
        $previous = $sortedRankings->last();

        $comparison = [];
        $latestMetrics = $latest->metrics_data ?? [];
        $previousMetrics = $previous->metrics_data ?? [];

        foreach (self::METRIC_LABELS as $key => $label) {
            $latestValue = $latestMetrics[$key] ?? null;
            $previousValue = $previousMetrics[$key] ?? null;
            $change = null;
            $trend = 'stable';

            if ($latestValue !== null && $previousValue !== null) {
                $change = round($latestValue - $previousValue, 1);
                if ($change > 0.5) {
                    $trend = 'up';
                } elseif ($change < -0.5) {
                    $trend = 'down';
                }
            }

            $comparison[] = [
                'metric' => $key,
                'label' => $label,
                'weight' => (self::METRIC_WEIGHTS[$key] ?? 0) * 100,
                'latestYear' => $latest->year,
                'latestValue' => $latestValue,
                'previousYear' => $previous->year,
                'previousValue' => $previousValue,
                'change' => $change,
                'trend' => $trend,
            ];
        }

        // Add overall score and ranking
        array_unshift($comparison, [
            'metric' => 'overall_score',
            'label' => 'Overall Score',
            'weight' => 100,
            'latestYear' => $latest->year,
            'latestValue' => $latest->overall_score,
            'previousYear' => $previous->year,
            'previousValue' => $previous->overall_score,
            'change' => $latest->overall_score && $previous->overall_score 
                ? round($latest->overall_score - $previous->overall_score, 1) 
                : null,
            'trend' => $this->getTrend($latest->overall_score, $previous->overall_score),
        ]);

        array_unshift($comparison, [
            'metric' => 'world_ranking',
            'label' => 'World Ranking',
            'weight' => null,
            'latestYear' => $latest->year,
            'latestValue' => $latest->world_ranking,
            'previousYear' => $previous->year,
            'previousValue' => $previous->world_ranking,
            'change' => $latest->world_ranking && $previous->world_ranking 
                ? $previous->world_ranking - $latest->world_ranking // Inverted: positive = improved
                : null,
            'trend' => $this->getTrendInverted($latest->world_ranking, $previous->world_ranking),
        ]);

        return $comparison;
    }

    /**
     * Get trend direction
     */
    protected function getTrend(?float $latest, ?float $previous): string
    {
        if ($latest === null || $previous === null) {
            return 'stable';
        }
        $diff = $latest - $previous;
        if ($diff > 0.5) return 'up';
        if ($diff < -0.5) return 'down';
        return 'stable';
    }

    /**
     * Get trend direction (inverted for rankings where lower is better)
     */
    protected function getTrendInverted(?int $latest, ?int $previous): string
    {
        if ($latest === null || $previous === null) {
            return 'stable';
        }
        $diff = $previous - $latest; // Inverted
        if ($diff > 0) return 'up';
        if ($diff < 0) return 'down';
        return 'stable';
    }

    /**
     * Generate strategic recommendations
     */
    public function generateRecommendations(array $metrics, UniversityRanking $ranking): array
    {
        $recommendations = [];
        $priorities = $this->calculateImprovementPriority($metrics);
        $strengths = $this->getStrengthsAndWeaknesses($metrics);

        // High-impact area recommendations
        $criticalMetrics = ['academic_reputation', 'citations_per_faculty'];
        foreach ($criticalMetrics as $metric) {
            $score = $metrics[$metric] ?? null;
            if ($score !== null && $score < 70) {
                $weight = self::METRIC_WEIGHTS[$metric] * 100;
                $label = self::METRIC_LABELS[$metric];
                $potentialGain = round((100 - $score) * self::METRIC_WEIGHTS[$metric], 1);
                
                $recommendations[] = [
                    'type' => 'critical',
                    'title' => "Focus on {$label}",
                    'description' => "{$label} ({$weight}% weight) is at {$score}/100. This is a critical indicator. Improving by 10 points could add " . round(10 * self::METRIC_WEIGHTS[$metric], 1) . " points to your overall score.",
                    'metric' => $metric,
                    'impact' => 'high',
                ];
            }
        }

        // Quick wins (low-hanging fruit)
        if (!empty($priorities)) {
            $topPriority = $priorities[0];
            if ($topPriority['gap'] > 20) {
                $recommendations[] = [
                    'type' => 'opportunity',
                    'title' => "Quick Win: {$topPriority['label']}",
                    'description' => "With a {$topPriority['gap']} point gap and " . ($topPriority['weight'] * 100) . "% weight, improving {$topPriority['label']} offers the best return on investment.",
                    'metric' => $topPriority['metric'],
                    'impact' => 'medium',
                ];
            }
        }

        // Lens-based recommendations
        $lensPerformance = $this->getLensPerformance($metrics);
        $researchLens = $lensPerformance['research_discovery'] ?? null;
        if ($researchLens && $researchLens['score'] !== null && $researchLens['score'] < 60) {
            $recommendations[] = [
                'type' => 'strategic',
                'title' => 'Strengthen Research & Discovery',
                'description' => "The Research & Discovery lens accounts for 50% of your ranking but you're scoring {$researchLens['score']}/100. Focus on research output, citations, and building academic reputation.",
                'metric' => null,
                'impact' => 'critical',
            ];
        }

        // Leverage strengths
        if (!empty($strengths['strengths'])) {
            $topStrength = $strengths['strengths'][0];
            if ($topStrength['score'] >= 80) {
                $recommendations[] = [
                    'type' => 'maintain',
                    'title' => "Maintain Excellence in {$topStrength['label']}",
                    'description' => "You're performing well at {$topStrength['score']}/100 in {$topStrength['label']}. Continue investing here to maintain your competitive advantage.",
                    'metric' => $topStrength['metric'],
                    'impact' => 'low',
                ];
            }
        }

        // International metrics bundle
        $internationalMetrics = ['international_faculty_ratio', 'international_student_ratio', 'international_research_network'];
        $internationalScores = array_filter(array_map(fn($m) => $metrics[$m] ?? null, $internationalMetrics));
        if (!empty($internationalScores)) {
            $avgInternational = array_sum($internationalScores) / count($internationalScores);
            if ($avgInternational < 50) {
                $recommendations[] = [
                    'type' => 'strategic',
                    'title' => 'Boost Global Engagement',
                    'description' => "Your international metrics average {$avgInternational}/100. While each only weighs 5%, together they account for 15% of your ranking. Consider international faculty recruitment and student exchange programs.",
                    'metric' => null,
                    'impact' => 'medium',
                ];
            }
        }

        return $recommendations;
    }

    // ============================================================================
    // ADVANCED REPUTATION ANALYTICS
    // ============================================================================

    /**
     * Get comprehensive reputation analytics focused on Academic and Employer Reputation
     */
    public function getReputationAnalytics(University $university, Collection $rankings): array
    {
        if ($rankings->isEmpty()) {
            return $this->getEmptyReputationAnalytics();
        }

        $latestRanking = $rankings->first();
        $metrics = $latestRanking->metrics_data ?? [];
        
        $arScore = $metrics['academic_reputation'] ?? null;
        $erScore = $metrics['employer_reputation'] ?? null;
        $arRank = $metrics['academic_reputation_rank'] ?? null;
        $erRank = $metrics['employer_reputation_rank'] ?? null;

        return [
            'hasReputationData' => ($arScore !== null || $erScore !== null),
            'summary' => $this->getReputationSummary($metrics, $latestRanking),
            'academicReputation' => $this->getDetailedReputationAnalysis('academic_reputation', $metrics, $rankings),
            'employerReputation' => $this->getDetailedReputationAnalysis('employer_reputation', $metrics, $rankings),
            'voteImpactSimulator' => $this->getVoteImpactSimulator($arScore, $erScore),
            'domesticInternationalAnalysis' => $this->getDomesticInternationalAnalysis($arScore, $erScore),
            'regionalStrategy' => $this->getRegionalStrategy($university, $arScore, $erScore),
            'voteDecayProjection' => $this->getVoteDecayProjection($rankings),
            'facultyAreaAnalysis' => $this->getFacultyAreaAnalysis($metrics),
            'benchmarkComparison' => $this->getBenchmarkComparison($arScore, $erScore),
            'reputationTrajectory' => $this->getReputationTrajectory($rankings),
            'strategicRecommendations' => $this->generateReputationRecommendations($metrics, $university, $rankings),
            'actionPlan' => $this->generateActionPlan($arScore, $erScore, $university),
        ];
    }

    /**
     * Get empty reputation analytics structure
     */
    protected function getEmptyReputationAnalytics(): array
    {
        return [
            'hasReputationData' => false,
            'summary' => null,
            'academicReputation' => null,
            'employerReputation' => null,
            'voteImpactSimulator' => [],
            'domesticInternationalAnalysis' => null,
            'regionalStrategy' => [],
            'voteDecayProjection' => [],
            'facultyAreaAnalysis' => [],
            'benchmarkComparison' => null,
            'reputationTrajectory' => [],
            'strategicRecommendations' => [],
            'actionPlan' => [],
        ];
    }

    /**
     * Get reputation summary with key metrics
     */
    protected function getReputationSummary(array $metrics, UniversityRanking $ranking): array
    {
        $arScore = $metrics['academic_reputation'] ?? null;
        $erScore = $metrics['employer_reputation'] ?? null;
        $arRank = $metrics['academic_reputation_rank'] ?? null;
        $erRank = $metrics['employer_reputation_rank'] ?? null;

        // Calculate combined reputation impact (AR + ER = 45% of total)
        $combinedWeight = 0.45;
        $combinedScore = null;
        if ($arScore !== null && $erScore !== null) {
            // Weighted average based on their relative weights (30:15 = 2:1 ratio)
            $combinedScore = round(($arScore * 2 + $erScore) / 3, 1);
        }

        // Contribution to overall score
        $arContribution = $arScore !== null ? round($arScore * 0.30, 2) : null;
        $erContribution = $erScore !== null ? round($erScore * 0.15, 2) : null;
        $totalContribution = null;
        if ($arContribution !== null && $erContribution !== null) {
            $totalContribution = round($arContribution + $erContribution, 2);
        }

        return [
            'year' => $ranking->year,
            'academicReputation' => [
                'score' => $arScore,
                'rank' => $arRank,
                'weight' => 30,
                'contribution' => $arContribution,
                'tier' => $this->getScoreTier($arScore),
            ],
            'employerReputation' => [
                'score' => $erScore,
                'rank' => $erRank,
                'weight' => 15,
                'contribution' => $erContribution,
                'tier' => $this->getScoreTier($erScore),
            ],
            'combined' => [
                'score' => $combinedScore,
                'weight' => 45,
                'contribution' => $totalContribution,
                'maxPossibleContribution' => 45, // If both were 100
            ],
            'gapToMax' => $totalContribution !== null ? round(45 - $totalContribution, 2) : null,
        ];
    }

    /**
     * Get score tier classification
     */
    protected function getScoreTier(?float $score): ?array
    {
        if ($score === null) {
            return null;
        }

        foreach (self::REPUTATION_BENCHMARKS as $key => $benchmark) {
            if ($score >= $benchmark['min']) {
                return [
                    'key' => $key,
                    'label' => $benchmark['label'],
                    'description' => $benchmark['description'],
                    'color' => $benchmark['color'],
                ];
            }
        }

        return self::REPUTATION_BENCHMARKS['emerging'];
    }

    /**
     * Get detailed analysis for a specific reputation metric
     */
    protected function getDetailedReputationAnalysis(string $metric, array $metrics, Collection $rankings): ?array
    {
        $config = self::REPUTATION_CONFIG[$metric] ?? null;
        if (!$config) {
            return null;
        }

        $score = $metrics[$metric] ?? null;
        $rank = $metrics[$metric . '_rank'] ?? null;

        if ($score === null) {
            return null;
        }

        // Historical trend
        $history = $rankings->sortBy('year')->map(function ($r) use ($metric) {
            $data = $r->metrics_data ?? [];
            return [
                'year' => $r->year,
                'score' => $data[$metric] ?? null,
                'rank' => $data[$metric . '_rank'] ?? null,
            ];
        })->filter(fn($item) => $item['score'] !== null)->values()->toArray();

        // Calculate trends
        $avgChange = 0;
        $volatility = 0;
        if (count($history) >= 2) {
            $changes = [];
            for ($i = 1; $i < count($history); $i++) {
                $changes[] = $history[$i]['score'] - $history[$i - 1]['score'];
            }
            $avgChange = round(array_sum($changes) / count($changes), 2);
            
            // Volatility (standard deviation of changes)
            $mean = $avgChange;
            $squaredDiffs = array_map(fn($c) => pow($c - $mean, 2), $changes);
            $volatility = round(sqrt(array_sum($squaredDiffs) / count($squaredDiffs)), 2);
        }

        // Projected score (simple linear projection)
        $projectedScore = null;
        if (count($history) >= 2) {
            $projectedScore = min(100, max(0, round($score + $avgChange, 1)));
        }

        // Calculate "effective votes" estimate (conceptual)
        // Higher scores require exponentially more votes due to competition
        $estimatedVoteStrength = $this->estimateVoteStrength($score);

        return [
            'metric' => $metric,
            'label' => self::METRIC_LABELS[$metric] ?? $metric,
            'currentScore' => $score,
            'currentRank' => $rank,
            'weight' => $config['total_ranking_weight'] * 100,
            'domesticWeight' => $config['domestic_weight'] * 100,
            'internationalWeight' => $config['international_weight'] * 100,
            'internationalMultiplier' => $config['international_multiplier'],
            'contribution' => round($score * $config['total_ranking_weight'], 2),
            'maxContribution' => $config['total_ranking_weight'] * 100,
            'gapToMax' => round(100 - $score, 1),
            'potentialGain' => round((100 - $score) * $config['total_ranking_weight'], 2),
            'history' => $history,
            'trend' => [
                'avgYearlyChange' => $avgChange,
                'volatility' => $volatility,
                'direction' => $avgChange > 0.5 ? 'improving' : ($avgChange < -0.5 ? 'declining' : 'stable'),
            ],
            'projection' => [
                'nextYear' => $projectedScore,
                'confidence' => $volatility < 2 ? 'high' : ($volatility < 5 ? 'medium' : 'low'),
            ],
            'estimatedVoteStrength' => $estimatedVoteStrength,
            'tier' => $this->getScoreTier($score),
        ];
    }

    /**
     * Estimate vote strength based on score (conceptual model)
     * Higher scores require more votes due to competition
     */
    protected function estimateVoteStrength(float $score): array
    {
        // This is a conceptual model - actual QS calculations are proprietary
        // The idea: votes needed for +1 point increases as score increases
        
        $baseVotesPerPoint = 50; // Conceptual base
        $difficultyMultiplier = 1 + ($score / 100) * 2; // Gets harder at higher scores
        
        $votesFor1Point = round($baseVotesPerPoint * $difficultyMultiplier);
        $votesFor5Points = round($votesFor1Point * 5.5); // Slightly more than 5x due to difficulty
        $votesFor10Points = round($votesFor1Point * 12); // Much harder

        return [
            'estimatedVotesFor1Point' => $votesFor1Point,
            'estimatedVotesFor5Points' => $votesFor5Points,
            'estimatedVotesFor10Points' => $votesFor10Points,
            'difficultyLevel' => $score >= 80 ? 'very_hard' : ($score >= 60 ? 'hard' : ($score >= 40 ? 'moderate' : 'achievable')),
            'note' => 'Estimates based on conceptual model - actual QS calculations are proprietary',
        ];
    }

    /**
     * Get vote impact simulator data
     */
    protected function getVoteImpactSimulator(?float $arScore, ?float $erScore): array
    {
        $simulations = [];

        // Academic Reputation simulations
        if ($arScore !== null) {
            $arConfig = self::REPUTATION_CONFIG['academic_reputation'];
            
            foreach ([5, 10, 15, 20] as $increase) {
                $newScore = min(100, $arScore + $increase);
                $actualIncrease = $newScore - $arScore;
                $overallImpact = round($actualIncrease * $arConfig['total_ranking_weight'], 2);
                
                // Estimate votes needed (conceptual)
                $votesNeeded = $this->estimateVotesNeeded($arScore, $actualIncrease);
                
                $simulations['academic_reputation'][] = [
                    'targetIncrease' => $increase,
                    'actualIncrease' => round($actualIncrease, 1),
                    'newScore' => round($newScore, 1),
                    'overallImpact' => $overallImpact,
                    'estimatedVotesNeeded' => $votesNeeded,
                    'internationalVotesNeeded' => round($votesNeeded * 0.85), // 85% should be international
                    'domesticVotesNeeded' => round($votesNeeded * 0.15),
                    'feasibility' => $this->getFeasibilityRating($actualIncrease, $arScore),
                ];
            }
        }

        // Employer Reputation simulations
        if ($erScore !== null) {
            $erConfig = self::REPUTATION_CONFIG['employer_reputation'];
            
            foreach ([5, 10, 15, 20] as $increase) {
                $newScore = min(100, $erScore + $increase);
                $actualIncrease = $newScore - $erScore;
                $overallImpact = round($actualIncrease * $erConfig['total_ranking_weight'], 2);
                
                $votesNeeded = $this->estimateVotesNeeded($erScore, $actualIncrease);
                
                $simulations['employer_reputation'][] = [
                    'targetIncrease' => $increase,
                    'actualIncrease' => round($actualIncrease, 1),
                    'newScore' => round($newScore, 1),
                    'overallImpact' => $overallImpact,
                    'estimatedVotesNeeded' => $votesNeeded,
                    'internationalVotesNeeded' => round($votesNeeded * 0.50), // 50% international
                    'domesticVotesNeeded' => round($votesNeeded * 0.50), // 50% domestic
                    'feasibility' => $this->getFeasibilityRating($actualIncrease, $erScore),
                ];
            }
        }

        // Combined impact scenarios
        if ($arScore !== null && $erScore !== null) {
            $simulations['combined_scenarios'] = [
                [
                    'name' => 'Focused AR Strategy',
                    'arIncrease' => 10,
                    'erIncrease' => 2,
                    'totalImpact' => round(10 * 0.30 + 2 * 0.15, 2),
                    'description' => 'Focus 80% resources on Academic Reputation',
                ],
                [
                    'name' => 'Balanced Strategy',
                    'arIncrease' => 6,
                    'erIncrease' => 6,
                    'totalImpact' => round(6 * 0.30 + 6 * 0.15, 2),
                    'description' => 'Equal focus on both reputation indicators',
                ],
                [
                    'name' => 'Focused ER Strategy',
                    'arIncrease' => 3,
                    'erIncrease' => 10,
                    'totalImpact' => round(3 * 0.30 + 10 * 0.15, 2),
                    'description' => 'Focus 70% resources on Employer Reputation',
                ],
                [
                    'name' => 'Aggressive Growth',
                    'arIncrease' => 15,
                    'erIncrease' => 10,
                    'totalImpact' => round(15 * 0.30 + 10 * 0.15, 2),
                    'description' => 'Maximum effort on both indicators',
                ],
            ];
        }

        return $simulations;
    }

    /**
     * Estimate votes needed for score increase (conceptual model)
     */
    protected function estimateVotesNeeded(float $currentScore, float $increase): int
    {
        $baseVotes = 40;
        $difficultyFactor = 1 + pow($currentScore / 100, 1.5);
        $incrementFactor = pow($increase, 1.2);
        
        return round($baseVotes * $difficultyFactor * $incrementFactor);
    }

    /**
     * Get feasibility rating for a score increase
     */
    protected function getFeasibilityRating(float $increase, float $currentScore): array
    {
        $newScore = $currentScore + $increase;
        
        if ($increase <= 3) {
            return ['rating' => 'easy', 'label' => 'Highly Achievable', 'color' => 'green', 'timeframe' => '1 year'];
        }
        if ($increase <= 7) {
            return ['rating' => 'moderate', 'label' => 'Achievable', 'color' => 'blue', 'timeframe' => '1-2 years'];
        }
        if ($increase <= 12) {
            return ['rating' => 'challenging', 'label' => 'Challenging', 'color' => 'yellow', 'timeframe' => '2-3 years'];
        }
        if ($newScore <= 85) {
            return ['rating' => 'difficult', 'label' => 'Difficult', 'color' => 'orange', 'timeframe' => '3-5 years'];
        }
        return ['rating' => 'very_difficult', 'label' => 'Very Difficult', 'color' => 'red', 'timeframe' => '5+ years'];
    }

    /**
     * Analyze domestic vs international vote optimization
     */
    protected function getDomesticInternationalAnalysis(?float $arScore, ?float $erScore): ?array
    {
        if ($arScore === null && $erScore === null) {
            return null;
        }

        $arConfig = self::REPUTATION_CONFIG['academic_reputation'];
        $erConfig = self::REPUTATION_CONFIG['employer_reputation'];

        return [
            'academicReputation' => [
                'domesticWeight' => $arConfig['domestic_weight'] * 100,
                'internationalWeight' => $arConfig['international_weight'] * 100,
                'internationalMultiplier' => $arConfig['international_multiplier'],
                'strategy' => 'Focus heavily on international academic outreach',
                'insight' => 'Each international academic vote is worth 5.67x more than a domestic vote. Prioritize visibility in international academic communities.',
                'recommendedSplit' => [
                    'international' => 85,
                    'domestic' => 15,
                ],
                'tactics' => [
                    'Attend international academic conferences',
                    'Publish in high-impact international journals',
                    'Build research partnerships with international institutions',
                    'Invite international visiting scholars',
                    'Participate in international research networks',
                ],
            ],
            'employerReputation' => [
                'domesticWeight' => $erConfig['domestic_weight'] * 100,
                'internationalWeight' => $erConfig['international_weight'] * 100,
                'internationalMultiplier' => $erConfig['international_multiplier'],
                'strategy' => 'Balanced domestic and international employer engagement',
                'insight' => 'Domestic and international employer votes are equally weighted. Build strong local industry ties while developing international corporate partnerships.',
                'recommendedSplit' => [
                    'international' => 50,
                    'domestic' => 50,
                ],
                'tactics' => [
                    'Partner with local industry leaders',
                    'Host career fairs with multinational companies',
                    'Develop international internship programs',
                    'Track and publicize graduate employment at top firms',
                    'Build alumni networks in major employment hubs',
                ],
            ],
            'combinedStrategy' => [
                'summary' => 'For maximum impact, allocate ~70% of reputation-building resources to Academic Reputation (international focus) and ~30% to Employer Reputation (balanced domestic/international).',
                'rationale' => 'Academic Reputation has 2x the weight (30% vs 15%) and benefits more from international engagement (85% international weight).',
            ],
        ];
    }

    /**
     * Get regional strategy recommendations
     */
    protected function getRegionalStrategy(University $university, ?float $arScore, ?float $erScore): array
    {
        $strategies = [];
        $universityCountry = $university->country ?? 'Unknown';
        $universityRegion = $this->identifyRegion($universityCountry);

        foreach (self::GLOBAL_REGIONS as $regionKey => $region) {
            $isHomeRegion = ($regionKey === $universityRegion);
            $respondentShare = $region['estimated_respondent_share'];
            
            $priority = 'medium';
            $rationale = '';
            
            if ($isHomeRegion) {
                $priority = 'high';
                $rationale = 'Home region - academics here have higher familiarity weight for your institution.';
            } elseif ($respondentShare >= 0.35) {
                $priority = 'high';
                $rationale = "Large respondent pool ({$region['estimated_respondent_share']}% of global academics). High potential for vote capture.";
            } else {
                $rationale = "Important market representing {$respondentShare}% of global academic respondents.";
            }

            $strategies[] = [
                'region' => $regionKey,
                'name' => $region['name'],
                'isHomeRegion' => $isHomeRegion,
                'estimatedRespondentShare' => $respondentShare * 100,
                'priority' => $priority,
                'rationale' => $rationale,
                'subRegions' => array_values($region['sub_regions']),
                'recommendedActions' => $this->getRegionalActions($regionKey, $isHomeRegion),
                'potentialImpact' => $this->estimateRegionalImpact($respondentShare, $arScore),
            ];
        }

        // Sort by priority
        usort($strategies, function ($a, $b) {
            $priorityOrder = ['high' => 0, 'medium' => 1, 'low' => 2];
            return ($priorityOrder[$a['priority']] ?? 2) <=> ($priorityOrder[$b['priority']] ?? 2);
        });

        return [
            'universityCountry' => $universityCountry,
            'homeRegion' => $universityRegion,
            'strategies' => $strategies,
            'globalInsight' => "With 85% of Academic Reputation coming from international votes, focus on building visibility in regions outside your home region while maintaining strong local presence.",
        ];
    }

    /**
     * Identify which global region a country belongs to
     */
    protected function identifyRegion(string $country): string
    {
        $americasCountries = ['United States', 'USA', 'Canada', 'Brazil', 'Mexico', 'Argentina', 'Chile', 'Colombia', 'Peru'];
        $asiaPacificCountries = ['China', 'Japan', 'South Korea', 'India', 'Australia', 'Singapore', 'Malaysia', 'Indonesia', 'Thailand', 'Vietnam', 'Philippines', 'New Zealand', 'Taiwan', 'Hong Kong', 'Pakistan', 'Bangladesh'];
        
        if (in_array($country, $americasCountries)) {
            return 'americas';
        }
        if (in_array($country, $asiaPacificCountries)) {
            return 'asia_pacific';
        }
        return 'europe_middle_east_africa';
    }

    /**
     * Get recommended actions for a specific region
     */
    protected function getRegionalActions(string $region, bool $isHome): array
    {
        $baseActions = [
            'americas' => [
                'Present at major US/Canadian academic conferences (AAU, APLU)',
                'Collaborate with American research universities',
                'Publish in high-impact North American journals',
                'Engage Latin American academic networks',
            ],
            'europe_middle_east_africa' => [
                'Present at European research conferences (EUA, LERU)',
                'Build partnerships with EU universities',
                'Engage with UK Russell Group institutions',
                'Develop Middle Eastern academic partnerships',
            ],
            'asia_pacific' => [
                'Present at Asian academic conferences',
                'Partner with leading Chinese, Japanese, Korean universities',
                'Engage Indian academic institutions',
                'Build Australian/NZ research collaborations',
            ],
        ];

        $actions = $baseActions[$region] ?? [];
        
        if ($isHome) {
            array_unshift($actions, 'Leverage home-region familiarity through local academic associations');
        }

        return $actions;
    }

    /**
     * Estimate potential impact from a region
     */
    protected function estimateRegionalImpact(float $respondentShare, ?float $currentScore): array
    {
        if ($currentScore === null) {
            return ['estimatedImpact' => 'Unknown', 'votes' => 0];
        }

        // Conceptual model: potential votes from region
        $potentialVotes = round($respondentShare * 1000); // Base pool
        $captureRate = 0.05; // Realistic capture rate
        $expectedVotes = round($potentialVotes * $captureRate);
        
        $estimatedScoreImpact = $expectedVotes / 50; // Simplified model

        return [
            'estimatedNewVotes' => $expectedVotes,
            'estimatedScoreImpact' => round($estimatedScoreImpact, 1),
            'note' => 'Based on estimated respondent pool and typical capture rates',
        ];
    }

    /**
     * Project vote decay over time
     */
    protected function getVoteDecayProjection(Collection $rankings): array
    {
        $yearWeights = self::REPUTATION_CONFIG['academic_reputation']['year_weights'];
        $currentYear = date('Y');
        
        $projections = [];
        
        // Project for next 3 years
        for ($yearOffset = 0; $yearOffset <= 3; $yearOffset++) {
            $projectionYear = $currentYear + $yearOffset;
            
            $yearlyBreakdown = [];
            $totalWeight = 0;
            
            // Calculate weight contribution from each historical year
            for ($historyYear = 1; $historyYear <= 5; $historyYear++) {
                $dataYear = $projectionYear - $historyYear;
                $weight = $yearWeights[$historyYear] ?? 0;
                $totalWeight += $weight;
                
                $yearlyBreakdown[] = [
                    'dataYear' => $dataYear,
                    'yearsOld' => $historyYear,
                    'weight' => $weight * 100,
                    'status' => $historyYear <= 3 ? 'full_weight' : ($historyYear === 4 ? 'half_weight' : 'quarter_weight'),
                ];
            }
            
            $projections[] = [
                'projectionYear' => $projectionYear,
                'yearlyBreakdown' => $yearlyBreakdown,
                'insight' => $yearOffset === 0 
                    ? 'Current year: Focus on maximizing new votes'
                    : ($yearOffset === 1 
                        ? 'Year ' . ($currentYear - 4) . ' votes will drop to 50% weight'
                        : 'Votes from ' . ($projectionYear - 4) . ' will halve, ' . ($projectionYear - 5) . ' drops to 25%'),
            ];
        }

        return [
            'projections' => $projections,
            'keyInsight' => 'Votes from 4 years ago count at 50%, 5 years ago at 25%. Continuous engagement is essential to maintain and grow reputation scores.',
            'recommendation' => 'Budget for consistent annual outreach rather than sporadic campaigns. Recent votes (1-3 years) have full weight.',
        ];
    }

    /**
     * Analyze faculty area coverage for reputation
     */
    protected function getFacultyAreaAnalysis(array $metrics): array
    {
        $arScore = $metrics['academic_reputation'] ?? null;
        
        if ($arScore === null) {
            return [];
        }

        $analysis = [];
        
        foreach (self::FACULTY_AREAS as $key => $faculty) {
            // Since we don't have per-faculty breakdown, provide strategic guidance
            $analysis[] = [
                'key' => $key,
                'name' => $faculty['name'],
                'weight' => $faculty['weight'] * 100,
                'subjectCount' => count($faculty['subjects']),
                'exampleSubjects' => array_slice($faculty['subjects'], 0, 5),
                'recommendation' => $this->getFacultyRecommendation($key),
            ];
        }

        return [
            'areas' => $analysis,
            'insight' => 'QS weights all 5 faculty areas equally (20% each) for Academic Reputation. Universities with strong programs across multiple areas have an advantage.',
            'strategy' => 'Ensure research visibility and academic engagement spans all faculty areas relevant to your institution\'s programs.',
        ];
    }

    /**
     * Get recommendation for a faculty area
     */
    protected function getFacultyRecommendation(string $facultyKey): string
    {
        $recommendations = [
            'arts_humanities' => 'Engage humanities scholars through conferences, publications in top journals, and cultural research initiatives.',
            'engineering_technology' => 'Showcase technical research at IEEE/ACM conferences, highlight industry partnerships and patents.',
            'life_sciences_medicine' => 'Publish in high-impact medical journals, collaborate on clinical research, engage health professionals.',
            'natural_sciences' => 'Focus on Nature/Science publications, international research collaborations, and scientific conference presence.',
            'social_sciences_management' => 'Engage business schools, present at management conferences, build connections with economists and social scientists.',
        ];

        return $recommendations[$facultyKey] ?? 'Build visibility through research publications and conference participation.';
    }

    /**
     * Compare scores to reputation benchmarks
     */
    protected function getBenchmarkComparison(?float $arScore, ?float $erScore): ?array
    {
        if ($arScore === null && $erScore === null) {
            return null;
        }

        $benchmarks = [];
        
        foreach (self::REPUTATION_BENCHMARKS as $key => $benchmark) {
            $arStatus = $arScore !== null && $arScore >= $benchmark['min'];
            $erStatus = $erScore !== null && $erScore >= $benchmark['min'];
            
            $arGap = $arScore !== null ? round($benchmark['min'] - $arScore, 1) : null;
            $erGap = $erScore !== null ? round($benchmark['min'] - $erScore, 1) : null;

            $benchmarks[] = [
                'tier' => $key,
                'label' => $benchmark['label'],
                'description' => $benchmark['description'],
                'minScore' => $benchmark['min'],
                'color' => $benchmark['color'],
                'academicReputation' => [
                    'achieved' => $arStatus,
                    'gap' => $arStatus ? 0 : max(0, $arGap),
                ],
                'employerReputation' => [
                    'achieved' => $erStatus,
                    'gap' => $erStatus ? 0 : max(0, $erGap),
                ],
            ];
        }

        // Find current tier for each
        $arTier = $this->getScoreTier($arScore);
        $erTier = $this->getScoreTier($erScore);
        
        // Find next tier target
        $arNextTier = $this->getNextTier($arScore);
        $erNextTier = $this->getNextTier($erScore);

        return [
            'benchmarks' => $benchmarks,
            'currentTiers' => [
                'academicReputation' => $arTier,
                'employerReputation' => $erTier,
            ],
            'nextTargets' => [
                'academicReputation' => $arNextTier,
                'employerReputation' => $erNextTier,
            ],
        ];
    }

    /**
     * Get the next tier target for a score
     */
    protected function getNextTier(?float $score): ?array
    {
        if ($score === null) {
            return null;
        }

        $benchmarkArray = array_values(self::REPUTATION_BENCHMARKS);
        
        // Benchmarks are ordered high to low
        for ($i = count($benchmarkArray) - 1; $i >= 0; $i--) {
            if ($score < $benchmarkArray[$i]['min']) {
                return [
                    'tier' => array_keys(self::REPUTATION_BENCHMARKS)[$i],
                    'label' => $benchmarkArray[$i]['label'],
                    'targetScore' => $benchmarkArray[$i]['min'],
                    'gap' => round($benchmarkArray[$i]['min'] - $score, 1),
                ];
            }
        }

        return [
            'tier' => 'world_class',
            'label' => 'World Class',
            'targetScore' => 100,
            'gap' => round(100 - $score, 1),
            'message' => 'Already at highest tier - focus on maintaining position',
        ];
    }

    /**
     * Get reputation trajectory analysis
     */
    protected function getReputationTrajectory(Collection $rankings): array
    {
        if ($rankings->count() < 2) {
            return [];
        }

        $trajectory = [
            'academicReputation' => [],
            'employerReputation' => [],
        ];

        $sortedRankings = $rankings->sortBy('year');
        
        foreach (['academic_reputation', 'employer_reputation'] as $metric) {
            $dataPoints = [];
            $previousScore = null;
            
            foreach ($sortedRankings as $ranking) {
                $score = $ranking->metrics_data[$metric] ?? null;
                
                if ($score !== null) {
                    $change = $previousScore !== null ? round($score - $previousScore, 1) : null;
                    
                    $dataPoints[] = [
                        'year' => $ranking->year,
                        'score' => $score,
                        'change' => $change,
                        'tier' => $this->getScoreTier($score)['label'] ?? 'Unknown',
                    ];
                    
                    $previousScore = $score;
                }
            }

            if (count($dataPoints) >= 2) {
                // Calculate trajectory metrics
                $scores = array_column($dataPoints, 'score');
                $firstScore = reset($scores);
                $lastScore = end($scores);
                $totalChange = round($lastScore - $firstScore, 1);
                $yearsSpan = count($dataPoints) - 1;
                $avgYearlyChange = $yearsSpan > 0 ? round($totalChange / $yearsSpan, 2) : 0;

                // Determine trend
                $trend = 'stable';
                if ($avgYearlyChange > 1) $trend = 'strong_growth';
                elseif ($avgYearlyChange > 0.3) $trend = 'growth';
                elseif ($avgYearlyChange < -1) $trend = 'strong_decline';
                elseif ($avgYearlyChange < -0.3) $trend = 'decline';

                // Project future
                $projectedIn3Years = min(100, max(0, round($lastScore + ($avgYearlyChange * 3), 1)));
                $projectedIn5Years = min(100, max(0, round($lastScore + ($avgYearlyChange * 5), 1)));

                $key = $metric === 'academic_reputation' ? 'academicReputation' : 'employerReputation';
                $trajectory[$key] = [
                    'dataPoints' => $dataPoints,
                    'totalChange' => $totalChange,
                    'avgYearlyChange' => $avgYearlyChange,
                    'yearsOfData' => $yearsSpan + 1,
                    'trend' => $trend,
                    'projections' => [
                        'in3Years' => $projectedIn3Years,
                        'in5Years' => $projectedIn5Years,
                    ],
                ];
            }
        }

        return $trajectory;
    }

    /**
     * Generate comprehensive reputation recommendations
     */
    protected function generateReputationRecommendations(array $metrics, University $university, Collection $rankings): array
    {
        $recommendations = [];
        $arScore = $metrics['academic_reputation'] ?? null;
        $erScore = $metrics['employer_reputation'] ?? null;

        // Academic Reputation recommendations
        if ($arScore !== null) {
            if ($arScore < 40) {
                $recommendations[] = [
                    'priority' => 'critical',
                    'area' => 'academic_reputation',
                    'title' => 'Build Academic Visibility Foundation',
                    'description' => "Academic Reputation ({$arScore}/100) is below threshold. Focus on establishing international research presence.",
                    'actions' => [
                        'Identify and attend 3-5 major international conferences in your strongest fields',
                        'Target publications in internationally recognized journals',
                        'Establish research partnerships with 2-3 internationally recognized universities',
                        'Create a visiting scholars program to build international connections',
                    ],
                    'expectedTimeframe' => '2-3 years',
                    'potentialImpact' => '+10-15 points',
                ];
            } elseif ($arScore < 60) {
                $recommendations[] = [
                    'priority' => 'high',
                    'area' => 'academic_reputation',
                    'title' => 'Scale International Academic Engagement',
                    'description' => "Good foundation at {$arScore}/100. Time to scale international academic engagement systematically.",
                    'actions' => [
                        'Expand conference presence to all major regions (Americas, Europe, Asia)',
                        'Develop faculty exchange programs with top-ranked institutions',
                        'Launch international research initiatives with multi-country teams',
                        'Organize international academic symposiums at your institution',
                    ],
                    'expectedTimeframe' => '1-2 years',
                    'potentialImpact' => '+8-12 points',
                ];
            } elseif ($arScore < 80) {
                $recommendations[] = [
                    'priority' => 'medium',
                    'area' => 'academic_reputation',
                    'title' => 'Achieve Academic Excellence Recognition',
                    'description' => "Strong position at {$arScore}/100. Focus on breaking into top-tier recognition.",
                    'actions' => [
                        'Target keynote speaking opportunities at flagship conferences',
                        'Pursue high-profile research collaborations with Nobel laureates or top researchers',
                        'Establish your institution as a thought leader in specific domains',
                        'Host major international academic conferences',
                    ],
                    'expectedTimeframe' => '1-2 years',
                    'potentialImpact' => '+5-8 points',
                ];
            } else {
                $recommendations[] = [
                    'priority' => 'maintain',
                    'area' => 'academic_reputation',
                    'title' => 'Maintain World-Class Academic Standing',
                    'description' => "Excellent position at {$arScore}/100. Focus on maintaining and selective enhancement.",
                    'actions' => [
                        'Continue high-profile research output and conference presence',
                        'Mentor and develop emerging academic leaders',
                        'Strengthen ties with peer institutions in top 50',
                        'Innovate in new research areas to stay ahead',
                    ],
                    'expectedTimeframe' => 'Ongoing',
                    'potentialImpact' => '+2-5 points',
                ];
            }
        }

        // Employer Reputation recommendations
        if ($erScore !== null) {
            if ($erScore < 40) {
                $recommendations[] = [
                    'priority' => 'critical',
                    'area' => 'employer_reputation',
                    'title' => 'Build Industry Connections',
                    'description' => "Employer Reputation ({$erScore}/100) needs significant improvement.",
                    'actions' => [
                        'Establish corporate advisory boards with leading employers',
                        'Create structured internship programs with major companies',
                        'Host career fairs featuring top domestic and multinational employers',
                        'Track and publicize graduate employment outcomes',
                    ],
                    'expectedTimeframe' => '2-3 years',
                    'potentialImpact' => '+12-18 points',
                ];
            } elseif ($erScore < 60) {
                $recommendations[] = [
                    'priority' => 'high',
                    'area' => 'employer_reputation',
                    'title' => 'Expand Employer Network',
                    'description' => "Building momentum at {$erScore}/100. Expand employer engagement globally.",
                    'actions' => [
                        'Develop partnerships with Fortune 500 / Global 500 companies',
                        'Create executive education programs for corporate clients',
                        'Launch international internship placement programs',
                        'Build active alumni networks in major employment markets',
                    ],
                    'expectedTimeframe' => '1-2 years',
                    'potentialImpact' => '+8-12 points',
                ];
            } else {
                $recommendations[] = [
                    'priority' => 'medium',
                    'area' => 'employer_reputation',
                    'title' => 'Strengthen Premium Employer Relationships',
                    'description' => "Strong employer reputation at {$erScore}/100.",
                    'actions' => [
                        'Develop strategic partnerships with industry leaders',
                        'Create co-branded programs with prestigious employers',
                        'Establish innovation hubs with corporate partners',
                        'Position graduates for leadership roles at top firms',
                    ],
                    'expectedTimeframe' => '1-2 years',
                    'potentialImpact' => '+5-8 points',
                ];
            }
        }

        // Combined strategy recommendation
        if ($arScore !== null && $erScore !== null) {
            $arGap = 100 - $arScore;
            $erGap = 100 - $erScore;
            $arPotential = $arGap * 0.30;
            $erPotential = $erGap * 0.15;

            if ($arPotential > $erPotential * 1.5) {
                $recommendations[] = [
                    'priority' => 'strategic',
                    'area' => 'combined',
                    'title' => 'Prioritize Academic Reputation',
                    'description' => "Academic Reputation offers " . number_format($arPotential, 1) . " potential points vs " . number_format($erPotential, 1) . " from Employer Reputation. Focus resources on AR.",
                    'actions' => [
                        'Allocate 70% of reputation resources to academic engagement',
                        'Prioritize international academic visibility (85% weight)',
                        'Maintain but don\'t over-invest in employer relations (30% resources)',
                    ],
                    'expectedTimeframe' => '1-3 years',
                    'potentialImpact' => "Up to +" . number_format($arPotential, 1) . " points from AR alone",
                ];
            }
        }

        // Sort by priority
        $priorityOrder = ['critical' => 0, 'high' => 1, 'strategic' => 2, 'medium' => 3, 'maintain' => 4];
        usort($recommendations, fn($a, $b) => 
            ($priorityOrder[$a['priority']] ?? 5) <=> ($priorityOrder[$b['priority']] ?? 5)
        );

        return $recommendations;
    }

    /**
     * Generate a detailed action plan
     */
    protected function generateActionPlan(?float $arScore, ?float $erScore, University $university): array
    {
        $plan = [
            'immediate' => [
                'timeframe' => '0-3 months',
                'actions' => [],
            ],
            'shortTerm' => [
                'timeframe' => '3-12 months',
                'actions' => [],
            ],
            'mediumTerm' => [
                'timeframe' => '1-2 years',
                'actions' => [],
            ],
            'longTerm' => [
                'timeframe' => '2-5 years',
                'actions' => [],
            ],
        ];

        // Immediate actions
        $plan['immediate']['actions'] = [
            'Audit current international academic partnerships and conference participation',
            'Identify QS survey participation opportunities for academics at partner institutions',
            'Review and update research output visibility on international platforms',
            'Map employer relationships and identify gaps',
        ];

        // Short-term based on scores
        if ($arScore !== null && $arScore < 70) {
            $plan['shortTerm']['actions'][] = 'Develop targeted conference presentation strategy for 3+ international events';
            $plan['shortTerm']['actions'][] = 'Launch faculty international exchange pilot program';
            $plan['shortTerm']['actions'][] = 'Create research collaboration proposals for 5 international institutions';
        }

        if ($erScore !== null && $erScore < 70) {
            $plan['shortTerm']['actions'][] = 'Establish corporate advisory council with 10+ leading employers';
            $plan['shortTerm']['actions'][] = 'Launch enhanced career services with employer engagement metrics';
            $plan['shortTerm']['actions'][] = 'Develop graduate success tracking and communication program';
        }

        // Medium-term strategic initiatives
        $plan['mediumTerm']['actions'] = [
            'Scale international research partnerships to cover all major regions',
            'Host signature international academic conference/symposium',
            'Develop comprehensive alumni engagement program in key employment markets',
            'Create thought leadership content reaching international academic audiences',
        ];

        // Long-term goals
        $plan['longTerm']['actions'] = [
            'Establish recognized research centers of excellence',
            'Build network of 20+ strategic international partner institutions',
            'Achieve placement of graduates at top employers globally',
            'Position as regional/global leader in key academic disciplines',
        ];

        return $plan;
    }

    // ============================================================================
    // ENHANCED TARGETING ANALYTICS
    // ============================================================================

    /**
     * Get comprehensive targeting analytics including country matrix, profiles, and vote estimates
     */
    public function getTargetingAnalytics(University $university, array $metrics): array
    {
        $arScore = $metrics['academic_reputation'] ?? null;
        $erScore = $metrics['employer_reputation'] ?? null;
        $universityCountry = $university->country ?? 'Unknown';

        return [
            'countryTargeting' => $this->getCountryTargetingMatrix($universityCountry),
            'academicProfileCriteria' => $this->getAcademicProfileCriteria(),
            'employerProfileCriteria' => $this->getEmployerProfileCriteria(),
            'conferenceJournalGuide' => $this->getConferenceJournalGuide(),
            'voteVolumeEstimates' => $this->getVoteVolumeEstimates($arScore, $erScore),
            'outreachChecklist' => $this->generateOutreachChecklist($universityCountry, $arScore, $erScore),
            'yearlyTargets' => $this->getYearlyTargets($arScore, $erScore),
        ];
    }

    /**
     * Get country targeting matrix with priorities and details
     */
    public function getCountryTargetingMatrix(string $homeCountry): array
    {
        $countries = [];
        $homeCountryCode = $this->getCountryCode($homeCountry);

        foreach (self::COUNTRY_TARGETING_DATA as $code => $data) {
            $isHomeCountry = ($code === $homeCountryCode);
            
            $countries[] = [
                'code' => $code,
                'name' => $data['name'],
                'region' => $data['region'],
                'priority' => $data['priority'],
                'priorityLabel' => $this->getPriorityLabel($data['priority']),
                'votePoolEstimate' => $data['vote_pool_estimate'],
                'language' => $data['language'],
                'topUniversities' => $data['top_universities'],
                'keyConferences' => $data['key_conferences'],
                'notes' => $data['notes'],
                'isHomeCountry' => $isHomeCountry,
                'focusType' => $isHomeCountry ? 'domestic' : 'international',
            ];
        }

        // Sort by priority (highest first), then by vote pool
        usort($countries, function ($a, $b) {
            if ($a['priority'] !== $b['priority']) {
                return $b['priority'] - $a['priority'];
            }
            return $b['votePoolEstimate'] - $a['votePoolEstimate'];
        });

        // Calculate regional summaries
        $regionalSummary = $this->calculateRegionalSummary($countries);

        return [
            'countries' => $countries,
            'totalCountries' => count($countries),
            'totalVotePool' => array_sum(array_column($countries, 'votePoolEstimate')),
            'regionalSummary' => $regionalSummary,
            'homeCountry' => $homeCountry,
            'recommendation' => $this->getCountryTargetingRecommendation($homeCountryCode, $countries),
        ];
    }

    /**
     * Get country code from country name
     */
    protected function getCountryCode(string $countryName): string
    {
        $mapping = [
            'United States' => 'US', 'USA' => 'US', 'United States of America' => 'US',
            'United Kingdom' => 'GB', 'UK' => 'GB', 'Great Britain' => 'GB', 'England' => 'GB',
            'Germany' => 'DE', 'France' => 'FR', 'Netherlands' => 'NL', 'Switzerland' => 'CH',
            'Sweden' => 'SE', 'Italy' => 'IT', 'Spain' => 'ES', 'Belgium' => 'BE',
            'Austria' => 'AT', 'Denmark' => 'DK', 'Norway' => 'NO', 'Finland' => 'FI',
            'Poland' => 'PL', 'Czech Republic' => 'CZ', 'Czechia' => 'CZ',
            'Portugal' => 'PT', 'Ireland' => 'IE', 'Greece' => 'GR', 'Russia' => 'RU',
            'Canada' => 'CA', 'Brazil' => 'BR', 'Mexico' => 'MX', 'Argentina' => 'AR',
            'Chile' => 'CL', 'Colombia' => 'CO',
            'China' => 'CN', 'Japan' => 'JP', 'South Korea' => 'KR', 'Korea' => 'KR',
            'Australia' => 'AU', 'Singapore' => 'SG', 'Hong Kong' => 'HK',
            'India' => 'IN', 'Malaysia' => 'MY', 'Thailand' => 'TH', 'Indonesia' => 'ID',
            'Philippines' => 'PH', 'Vietnam' => 'VN', 'Taiwan' => 'TW',
            'Pakistan' => 'PK', 'Bangladesh' => 'BD', 'New Zealand' => 'NZ',
            'Israel' => 'IL', 'United Arab Emirates' => 'AE', 'UAE' => 'AE',
            'Saudi Arabia' => 'SA', 'Qatar' => 'QA', 'Egypt' => 'EG',
            'South Africa' => 'ZA', 'Nigeria' => 'NG', 'Kenya' => 'KE',
        ];

        return $mapping[$countryName] ?? 'XX';
    }

    /**
     * Get priority label from numeric priority
     */
    protected function getPriorityLabel(int $priority): string
    {
        return match ($priority) {
            5 => 'Critical',
            4 => 'High',
            3 => 'Medium',
            2 => 'Low',
            1 => 'Emerging',
            default => 'Unknown',
        };
    }

    /**
     * Calculate regional summary statistics
     */
    protected function calculateRegionalSummary(array $countries): array
    {
        $regions = [];
        
        foreach ($countries as $country) {
            $region = $country['region'];
            if (!isset($regions[$region])) {
                $regions[$region] = [
                    'name' => ucwords(str_replace('_', ' ', $region)),
                    'countryCount' => 0,
                    'totalVotePool' => 0,
                    'avgPriority' => 0,
                    'countries' => [],
                ];
            }
            $regions[$region]['countryCount']++;
            $regions[$region]['totalVotePool'] += $country['votePoolEstimate'];
            $regions[$region]['avgPriority'] += $country['priority'];
            $regions[$region]['countries'][] = $country['code'];
        }

        foreach ($regions as $key => $region) {
            $regions[$key]['avgPriority'] = round($region['avgPriority'] / $region['countryCount'], 1);
        }

        return $regions;
    }

    /**
     * Get country targeting recommendation
     */
    protected function getCountryTargetingRecommendation(string $homeCountryCode, array $countries): string
    {
        $criticalCountries = array_filter($countries, fn($c) => $c['priority'] === 5);
        $totalCritical = count($criticalCountries);
        
        $criticalVotePool = array_sum(array_column($criticalCountries, 'votePoolEstimate'));
        $totalVotePool = array_sum(array_column($countries, 'votePoolEstimate'));
        $criticalPercentage = round(($criticalVotePool / $totalVotePool) * 100);

        return "Focus on {$totalCritical} critical-priority countries representing {$criticalPercentage}% of the global academic vote pool. " .
               "Prioritize English-speaking countries (US, UK, Australia, Singapore) for international academic engagement. " .
               "Allocate 85% of academic outreach resources to international markets, 15% to domestic.";
    }

    /**
     * Get academic profile criteria for filtering
     */
    public function getAcademicProfileCriteria(): array
    {
        $criteria = self::ACADEMIC_PROFILE_CRITERIA;
        
        // Add SQL-like filter templates
        $criteria['filterTemplates'] = [
            'ideal' => [
                'description' => 'Senior academics at top institutions with established reputation',
                'sql' => "WHERE position IN ('Professor', 'Full Professor', 'Chair Professor', 'Distinguished Professor')\n" .
                        "AND years_experience >= 10\n" .
                        "AND h_index >= 20\n" .
                        "AND total_publications >= 50\n" .
                        "AND institution_qs_rank <= 200\n" .
                        "AND last_publication_year >= YEAR(NOW()) - 2\n" .
                        "AND international_collaborations >= 10",
                'priority' => 'highest',
            ],
            'high_value' => [
                'description' => 'Mid-career academics with growing international presence',
                'sql' => "WHERE position IN ('Associate Professor', 'Reader', 'Senior Lecturer', 'Research Professor')\n" .
                        "AND years_experience >= 7\n" .
                        "AND h_index >= 12\n" .
                        "AND total_publications >= 25\n" .
                        "AND institution_qs_rank <= 500\n" .
                        "AND last_publication_year >= YEAR(NOW()) - 3\n" .
                        "AND international_collaborations >= 5",
                'priority' => 'high',
            ],
            'standard' => [
                'description' => 'Active early-career researchers',
                'sql' => "WHERE position IN ('Assistant Professor', 'Lecturer', 'Research Fellow', 'Postdoctoral Researcher')\n" .
                        "AND years_experience >= 3\n" .
                        "AND h_index >= 5\n" .
                        "AND total_publications >= 10\n" .
                        "AND institution_qs_rank <= 1000\n" .
                        "AND last_publication_year >= YEAR(NOW()) - 3",
                'priority' => 'standard',
            ],
            'international_focus' => [
                'description' => 'Filter for international academics (85% of AR weight)',
                'sql' => "AND country NOT IN ('{home_country}')\n" .
                        "-- International votes are worth 5.67x more than domestic",
                'priority' => 'critical',
            ],
        ];

        return $criteria;
    }

    /**
     * Get employer profile criteria for filtering
     */
    public function getEmployerProfileCriteria(): array
    {
        $criteria = self::EMPLOYER_PROFILE_CRITERIA;
        
        // Add SQL-like filter templates
        $criteria['filterTemplates'] = [
            'ideal' => [
                'description' => 'C-suite/VP HR leaders at global corporations',
                'sql' => "WHERE company_type IN ('Fortune 500', 'Global 500', 'Forbes Global 2000')\n" .
                        "AND employee_count >= 10000\n" .
                        "AND position IN ('CHRO', 'VP Talent', 'VP HR', 'Chief People Officer')\n" .
                        "AND annual_graduate_hires >= 500\n" .
                        "AND countries_operating >= 20",
                'priority' => 'highest',
            ],
            'high_value' => [
                'description' => 'Senior HR at significant employers',
                'sql' => "WHERE company_type IN ('Large Multinational', 'Major Regional Employer')\n" .
                        "AND employee_count BETWEEN 1000 AND 10000\n" .
                        "AND position IN ('HR Director', 'Talent Director', 'Head of Graduate Programs')\n" .
                        "AND annual_graduate_hires >= 100\n" .
                        "AND countries_operating >= 5",
                'priority' => 'high',
            ],
            'standard' => [
                'description' => 'HR professionals in graduate recruitment',
                'sql' => "WHERE employee_count BETWEEN 250 AND 1000\n" .
                        "AND position IN ('HR Manager', 'Recruitment Manager', 'Campus Recruitment Lead')\n" .
                        "AND annual_graduate_hires >= 20",
                'priority' => 'standard',
            ],
            'balanced_focus' => [
                'description' => 'Equal domestic/international split for ER',
                'sql' => "-- For Employer Reputation: 50% domestic + 50% international weight\n" .
                        "-- Balance outreach between home country and international employers",
                'priority' => 'note',
            ],
        ];

        return $criteria;
    }

    /**
     * Get conference and journal guide by faculty area
     */
    public function getConferenceJournalGuide(): array
    {
        return self::CONFERENCE_JOURNAL_GUIDE;
    }

    /**
     * Calculate vote volume estimates based on current scores
     */
    public function getVoteVolumeEstimates(?float $arScore, ?float $erScore): array
    {
        $estimates = [
            'academic_reputation' => null,
            'employer_reputation' => null,
            'combined' => null,
        ];

        if ($arScore !== null) {
            $estimates['academic_reputation'] = $this->calculateVoteEstimates($arScore, 'academic');
        }

        if ($erScore !== null) {
            $estimates['employer_reputation'] = $this->calculateVoteEstimates($erScore, 'employer');
        }

        if ($arScore !== null && $erScore !== null) {
            $estimates['combined'] = [
                'totalCurrentVotes' => ($estimates['academic_reputation']['currentVotes'] ?? 0) + 
                                       ($estimates['employer_reputation']['currentVotes'] ?? 0),
                'totalTargetVotes' => ($estimates['academic_reputation']['targetVotes'] ?? 0) + 
                                      ($estimates['employer_reputation']['targetVotes'] ?? 0),
                'totalNewVotesNeeded' => ($estimates['academic_reputation']['newVotesNeeded'] ?? 0) + 
                                         ($estimates['employer_reputation']['newVotesNeeded'] ?? 0),
            ];
        }

        return $estimates;
    }

    /**
     * Calculate vote estimates for a specific metric
     * Based on official QS Hub limits: max 400 contacts per survey type
     * Source: https://support.qs.com/hc/en-gb/articles/4413986473618-Academic-and-Employer-Surveys
     */
    protected function calculateVoteEstimates(float $score, string $type): array
    {
        // Official QS Hub limits
        $maxContacts = self::QS_HUB_LIMITS['max_contacts_per_list'];
        $responseRate = self::QS_HUB_LIMITS['typical_response_rate'];
        $globalResponses = $type === 'academic' 
            ? self::QS_HUB_LIMITS['global_academic_responses'] 
            : self::QS_HUB_LIMITS['global_employer_responses'];
        $institutionsEvaluated = self::QS_HUB_LIMITS['institutions_evaluated'];
        
        // Calculate potential votes from max contacts
        $potentialVotesFromContacts = round($maxContacts * $responseRate);
        
        // Find next tier target
        $nextTier = $this->getNextTier($score);
        $targetScore = $nextTier['targetScore'] ?? min(100, $score + 15);
        
        // Calculate expected improvement from outreach
        // Score improvement estimate: each vote has diminishing returns at higher scores
        $scoreImpactPerVote = $score < 30 ? 0.3 : ($score < 50 ? 0.2 : ($score < 70 ? 0.1 : 0.05));
        $potentialScoreIncrease = $potentialVotesFromContacts * $scoreImpactPerVote;
        
        // Split by domestic/international
        $internationalWeight = $type === 'academic' ? 0.85 : 0.50;
        $domesticWeight = 1 - $internationalWeight;
        
        return [
            'currentScore' => $score,
            'targetScore' => $targetScore,
            'targetTier' => $nextTier['label'] ?? 'Next Level',
            // Official limits
            'maxContactsAllowed' => $maxContacts,
            'responseNotificationThreshold' => self::QS_HUB_LIMITS['response_notification'],
            // Potential outcomes
            'potentialVotesFromMaxContacts' => $potentialVotesFromContacts,
            'assumedResponseRate' => $responseRate * 100,
            'potentialScoreIncrease' => round($potentialScoreIncrease, 1),
            'projectedScoreWithOutreach' => min(100, round($score + $potentialScoreIncrease, 1)),
            // Recommended contact split
            'recommendedInternationalContacts' => round($maxContacts * $internationalWeight),
            'recommendedDomesticContacts' => round($maxContacts * $domesticWeight),
            'internationalWeight' => $internationalWeight * 100,
            'domesticWeight' => $domesticWeight * 100,
            // Context
            'globalResponses' => $globalResponses,
            'institutionsEvaluated' => $institutionsEvaluated,
            'avgVotesPerInstitution' => round($globalResponses / $institutionsEvaluated),
            'methodology' => 'Based on official QS Hub limits (max 400 contacts/survey). Response rate & score impact are estimates.',
            'source' => 'https://support.qs.com/hc/en-gb/articles/4413986473618-Academic-and-Employer-Surveys',
        ];
    }

    /**
     * Generate outreach checklist
     */
    public function generateOutreachChecklist(string $homeCountry, ?float $arScore, ?float $erScore): array
    {
        $checklist = [
            'immediate' => [],
            'shortTerm' => [],
            'mediumTerm' => [],
            'ongoing' => [],
        ];

        $homeCountryCode = $this->getCountryCode($homeCountry);

        // Get priority countries (excluding home country for international focus)
        $criticalCountries = array_filter(
            self::COUNTRY_TARGETING_DATA, 
            fn($c) => $c['priority'] >= 4
        );

        // Immediate actions
        $checklist['immediate'] = [
            [
                'category' => 'Database Audit',
                'action' => 'Audit academic contact database and tag by country, seniority, and institution tier',
                'priority' => 'critical',
            ],
            [
                'category' => 'Database Audit',
                'action' => 'Audit employer contact database and tag by company size, industry, and HR role',
                'priority' => 'critical',
            ],
            [
                'category' => 'Segmentation',
                'action' => 'Create segments for "Ideal", "High-Value", and "Standard" academic contacts',
                'priority' => 'high',
            ],
            [
                'category' => 'Segmentation',
                'action' => 'Create segments for domestic vs international contacts (85/15 split for AR)',
                'priority' => 'high',
            ],
        ];

        // Short-term actions - country specific
        foreach ($criticalCountries as $code => $country) {
            if ($code !== $homeCountryCode) {
                $checklist['shortTerm'][] = [
                    'category' => 'International Outreach',
                    'action' => "Target academics from {$country['name']} - Top universities: " . implode(', ', array_slice($country['top_universities'], 0, 3)),
                    'priority' => $country['priority'] === 5 ? 'critical' : 'high',
                    'countryCode' => $code,
                    'votePool' => $country['vote_pool_estimate'],
                ];
            }
        }

        // Add conference attendance
        foreach (self::CONFERENCE_JOURNAL_GUIDE as $faculty => $data) {
            $topConf = $data['top_conferences'][0] ?? null;
            if ($topConf) {
                $checklist['shortTerm'][] = [
                    'category' => 'Conferences',
                    'action' => "Attend {$topConf['name']} ({$data['name']}) - {$topConf['attendees']} attendees, {$topConf['timing']}",
                    'priority' => 'high',
                    'faculty' => $faculty,
                ];
            }
        }

        // Medium-term actions
        $checklist['mediumTerm'] = [
            [
                'category' => 'Partnerships',
                'action' => 'Establish research partnerships with Top 100 universities in key countries',
                'priority' => 'high',
            ],
            [
                'category' => 'Publications',
                'action' => 'Increase visibility in high-impact journals (see journal guide)',
                'priority' => 'high',
            ],
            [
                'category' => 'Employer Relations',
                'action' => 'Build corporate advisory board with Fortune 500 / Global 500 companies',
                'priority' => 'medium',
            ],
            [
                'category' => 'Events',
                'action' => 'Host international academic symposium inviting peers from priority countries',
                'priority' => 'medium',
            ],
        ];

        // Ongoing actions
        $checklist['ongoing'] = [
            [
                'category' => 'Relationship Management',
                'action' => 'Maintain regular contact with academic partners (quarterly touchpoints)',
                'priority' => 'high',
            ],
            [
                'category' => 'Track & Measure',
                'action' => 'Track new academic connections by country and update annually',
                'priority' => 'medium',
            ],
            [
                'category' => 'Alumni Engagement',
                'action' => 'Engage alumni in academic and employer roles for survey participation',
                'priority' => 'medium',
            ],
            [
                'category' => 'Content Strategy',
                'action' => 'Publish research highlights to maintain visibility in international academic community',
                'priority' => 'medium',
            ],
        ];

        // Add score-specific actions
        if ($arScore !== null && $arScore < 50) {
            array_unshift($checklist['immediate'], [
                'category' => 'Priority Focus',
                'action' => 'URGENT: Academic Reputation below 50 - prioritize international academic engagement immediately',
                'priority' => 'critical',
            ]);
        }

        if ($erScore !== null && $erScore < 50) {
            array_unshift($checklist['immediate'], [
                'category' => 'Priority Focus',
                'action' => 'URGENT: Employer Reputation below 50 - strengthen employer relationships immediately',
                'priority' => 'critical',
            ]);
        }

        return $checklist;
    }

    /**
     * Get yearly targets based on vote decay
     */
    public function getYearlyTargets(?float $arScore, ?float $erScore): array
    {
        $currentYear = (int) date('Y');
        $targets = [];

        for ($year = 0; $year <= 4; $year++) {
            $targetYear = $currentYear + $year;
            
            $arTarget = null;
            $erTarget = null;

            if ($arScore !== null) {
                // Target incremental improvement
                $yearlyGrowth = match($year) {
                    0 => 0, // Current year baseline
                    1 => 3, // First year focus
                    2 => 4, // Momentum building
                    3 => 3, // Consolidation
                    4 => 2, // Maintenance
                    default => 2,
                };
                $arTarget = min(100, $arScore + ($year > 0 ? array_sum(array_map(fn($y) => match($y) { 1 => 3, 2 => 4, 3 => 3, 4 => 2, default => 0 }, range(1, $year))) : 0));
            }

            if ($erScore !== null) {
                $yearlyGrowth = match($year) {
                    0 => 0,
                    1 => 4,
                    2 => 5,
                    3 => 4,
                    4 => 3,
                    default => 2,
                };
                $erTarget = min(100, $erScore + ($year > 0 ? array_sum(array_map(fn($y) => match($y) { 1 => 4, 2 => 5, 3 => 4, 4 => 3, default => 0 }, range(1, $year))) : 0));
            }

            $targets[] = [
                'year' => $targetYear,
                'yearOffset' => $year,
                'academicReputationTarget' => $arTarget,
                'employerReputationTarget' => $erTarget,
                'focus' => $this->getYearlyFocus($year),
                'voteDecayNote' => $year >= 4 ? "Votes from " . ($targetYear - 4) . " drop to 50% weight" : null,
            ];
        }

        return $targets;
    }

    /**
     * Get focus area for a specific year
     */
    protected function getYearlyFocus(int $yearOffset): string
    {
        return match($yearOffset) {
            0 => 'Establish baseline. Audit databases and create targeting segments.',
            1 => 'Primary outreach year. Focus on critical-priority countries.',
            2 => 'Expand reach. Add high-priority countries and strengthen partnerships.',
            3 => 'Consolidate gains. Maintain relationships and push for tier upgrade.',
            4 => 'Sustain momentum. Replace decaying votes with fresh engagement.',
            default => 'Maintain consistent annual engagement.',
        };
    }
}

