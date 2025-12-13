<?php

namespace Database\Seeders;

use App\Models\RankingMethodology;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class QSMethodologySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RankingMethodology::updateOrCreate(
            ['provider_code' => 'qs', 'version' => '2025'],
            [
                'provider_name' => 'QS World University Rankings',
                'methodology_data' => $this->getQSMethodology(),
                'meta' => $this->getMeta(),
                'is_active' => true,
                'verified_at' => Carbon::parse('2024-12-14'),
            ]
        );
    }

    protected function getQSMethodology(): array
    {
        return [
            'overview' => [
                '_title' => 'QS World University Rankings Overview',
                '_description' => 'The QS World University Rankings evaluate universities using 9 weighted indicators grouped into 5 performance lenses.',
                'total_indicators' => 9,
                'total_lenses' => 5,
                'ranking_scope' => 'Global',
                'institutions_ranked' => '1500+',
                'institutions_evaluated' => '7000+',
                'data_collection_period' => '5-year rolling',
            ],

            'lenses' => [
                '_title' => 'Performance Lenses',
                '_description' => 'QS groups indicators into 5 strategic lenses for holistic assessment.',
                'research_discovery' => [
                    'name' => 'Research & Discovery',
                    'weight' => '50%',
                    'weight_decimal' => 0.50,
                    'indicators' => ['academic_reputation', 'citations_per_faculty'],
                    'focus' => 'Measures research quality, volume, and academic reputation',
                ],
                'employability_outcomes' => [
                    'name' => 'Employability & Outcomes',
                    'weight' => '20%',
                    'weight_decimal' => 0.20,
                    'indicators' => ['employer_reputation', 'employment_outcomes'],
                    'focus' => 'Measures graduate employment success and employer perception',
                ],
                'global_engagement' => [
                    'name' => 'Global Engagement',
                    'weight' => '15%',
                    'weight_decimal' => 0.15,
                    'indicators' => ['international_faculty_ratio', 'international_student_ratio', 'international_research_network', 'international_student_diversity'],
                    'focus' => 'Measures international diversity and global research collaboration',
                ],
                'learning_experience' => [
                    'name' => 'Learning Experience',
                    'weight' => '10%',
                    'weight_decimal' => 0.10,
                    'indicators' => ['faculty_student_ratio'],
                    'focus' => 'Measures teaching resources and student support',
                ],
                'sustainability' => [
                    'name' => 'Sustainability',
                    'weight' => '5%',
                    'weight_decimal' => 0.05,
                    'indicators' => ['sustainability'],
                    'focus' => 'Measures environmental and social sustainability commitment',
                ],
            ],

            'indicators' => [
                '_title' => 'Ranking Indicators',
                '_description' => 'Detailed breakdown of all 9 indicators used in the QS World University Rankings.',
                
                'academic_reputation' => [
                    'name' => 'Academic Reputation',
                    'abbreviation' => 'AR',
                    'weight' => '30%',
                    'weight_decimal' => 0.30,
                    'lens' => 'research_discovery',
                    'data_source' => 'QS Academic Survey',
                    'description' => 'Measures the reputation of institutions among academic experts worldwide.',
                    'methodology' => [
                        'survey_type' => 'Global academic survey',
                        'respondents_annually' => '150,000+',
                        'question' => 'Which universities are demonstrating academic excellence in your field?',
                        'nomination_limit' => 'Up to 10 domestic + unlimited international',
                    ],
                    'weighting_rules' => [
                        'domestic_international_split' => [
                            'domestic' => '15%',
                            'international' => '85%',
                            'domestic_decimal' => 0.15,
                            'international_decimal' => 0.85,
                            'note' => 'International votes are weighted 5.67x higher than domestic votes',
                        ],
                        'year_weights' => [
                            'year_1' => ['weight' => '100%', 'decimal' => 1.00, 'label' => 'Most recent year'],
                            'year_2' => ['weight' => '100%', 'decimal' => 1.00, 'label' => 'Second year'],
                            'year_3' => ['weight' => '100%', 'decimal' => 1.00, 'label' => 'Third year'],
                            'year_4' => ['weight' => '50%', 'decimal' => 0.50, 'label' => 'Fourth year'],
                            'year_5' => ['weight' => '25%', 'decimal' => 0.25, 'label' => 'Fifth year (oldest)'],
                        ],
                        'regional_familiarity' => [
                            'rule' => 'Votes from respondents familiar with the region are weighted HIGHER',
                            'implication' => 'Academics with regional knowledge are more valuable voters',
                        ],
                        'faculty_knowledge' => [
                            'rule' => 'Votes from academics with expertise in a SINGLE specific discipline are weighted HIGHER',
                            'implication' => 'Specialists are more valuable than generalists',
                        ],
                        'self_nomination' => [
                            'rule' => 'Academics CANNOT vote for their own institution',
                            'implication' => 'Focus on external academics only',
                        ],
                    ],
                    'faculty_areas' => [
                        'arts_humanities' => ['name' => 'Arts & Humanities', 'weight' => '20%'],
                        'engineering_technology' => ['name' => 'Engineering & Technology', 'weight' => '20%'],
                        'life_sciences_medicine' => ['name' => 'Life Sciences & Medicine', 'weight' => '20%'],
                        'natural_sciences' => ['name' => 'Natural Sciences', 'weight' => '20%'],
                        'social_sciences_management' => ['name' => 'Social Sciences & Management', 'weight' => '20%'],
                    ],
                    'calculation' => [
                        'step_1' => 'Collect nominations from academic survey',
                        'step_2' => 'Apply year weights (100/100/100/50/25)',
                        'step_3' => 'Apply regional familiarity weights',
                        'step_4' => 'Apply faculty knowledge weights',
                        'step_5' => 'Calculate domestic weighted count',
                        'step_6' => 'Calculate international weighted count',
                        'step_7' => 'Combine with 15%/85% split',
                        'step_8' => 'Normalize to 0-100 scale',
                    ],
                ],

                'employer_reputation' => [
                    'name' => 'Employer Reputation',
                    'abbreviation' => 'ER',
                    'weight' => '15%',
                    'weight_decimal' => 0.15,
                    'lens' => 'employability_outcomes',
                    'data_source' => 'QS Employer Survey',
                    'description' => 'Measures the reputation of institutions among employers worldwide.',
                    'methodology' => [
                        'survey_type' => 'Global employer survey',
                        'respondents_annually' => '99,000+',
                        'question' => 'From which universities do you recruit the best graduates?',
                        'nomination_limit' => 'Up to 10 institutions',
                    ],
                    'weighting_rules' => [
                        'domestic_international_split' => [
                            'domestic' => '50%',
                            'international' => '50%',
                            'domestic_decimal' => 0.50,
                            'international_decimal' => 0.50,
                            'note' => 'Equal weighting between domestic and international votes',
                        ],
                        'year_weights' => [
                            'year_1' => ['weight' => '100%', 'decimal' => 1.00],
                            'year_2' => ['weight' => '100%', 'decimal' => 1.00],
                            'year_3' => ['weight' => '100%', 'decimal' => 1.00],
                            'year_4' => ['weight' => '50%', 'decimal' => 0.50],
                            'year_5' => ['weight' => '25%', 'decimal' => 0.25],
                        ],
                        'discipline_focus' => [
                            'rule' => 'Votes from employers expressing knowledge in FEWER disciplines are weighted HIGHER',
                            'implication' => 'Industry-specific employers are more valuable than conglomerates',
                        ],
                        'regional_familiarity' => [
                            'rule' => 'Votes from employers familiar with the region are weighted HIGHER',
                            'implication' => 'Employers with regional presence are more valuable voters',
                        ],
                    ],
                ],

                'citations_per_faculty' => [
                    'name' => 'Citations per Faculty',
                    'abbreviation' => 'CPF',
                    'weight' => '20%',
                    'weight_decimal' => 0.20,
                    'lens' => 'research_discovery',
                    'data_source' => 'Scopus (Elsevier)',
                    'description' => 'Measures research impact through citation analysis.',
                    'methodology' => [
                        'database' => 'Scopus',
                        'period' => '5-year window',
                        'calculation' => 'Total citations / Number of faculty members',
                        'self_citations' => 'Included but monitored for manipulation',
                    ],
                ],

                'faculty_student_ratio' => [
                    'name' => 'Faculty/Student Ratio',
                    'abbreviation' => 'FSR',
                    'weight' => '10%',
                    'weight_decimal' => 0.10,
                    'lens' => 'learning_experience',
                    'data_source' => 'Institutional data submission',
                    'description' => 'Measures teaching resources relative to student population.',
                    'methodology' => [
                        'calculation' => 'Number of faculty / Number of students',
                        'faculty_definition' => 'Full-time equivalent academic staff',
                        'student_definition' => 'Full-time equivalent enrolled students',
                    ],
                ],

                'international_faculty_ratio' => [
                    'name' => 'International Faculty Ratio',
                    'abbreviation' => 'IFR',
                    'weight' => '5%',
                    'weight_decimal' => 0.05,
                    'lens' => 'global_engagement',
                    'data_source' => 'Institutional data submission',
                    'description' => 'Measures proportion of international academic staff.',
                ],

                'international_student_ratio' => [
                    'name' => 'International Student Ratio',
                    'abbreviation' => 'ISR',
                    'weight' => '5%',
                    'weight_decimal' => 0.05,
                    'lens' => 'global_engagement',
                    'data_source' => 'Institutional data submission',
                    'description' => 'Measures proportion of international students.',
                ],

                'international_research_network' => [
                    'name' => 'International Research Network',
                    'abbreviation' => 'IRN',
                    'weight' => '5%',
                    'weight_decimal' => 0.05,
                    'lens' => 'global_engagement',
                    'data_source' => 'Scopus collaboration data',
                    'description' => 'Measures global research collaboration breadth.',
                ],

                'employment_outcomes' => [
                    'name' => 'Employment Outcomes',
                    'abbreviation' => 'EO',
                    'weight' => '5%',
                    'weight_decimal' => 0.05,
                    'lens' => 'employability_outcomes',
                    'data_source' => 'Multiple sources',
                    'description' => 'Measures graduate employment success and alumni impact.',
                ],

                'sustainability' => [
                    'name' => 'Sustainability',
                    'abbreviation' => 'SUS',
                    'weight' => '5%',
                    'weight_decimal' => 0.05,
                    'lens' => 'sustainability',
                    'data_source' => 'QS Sustainability Rankings data',
                    'description' => 'Measures environmental and social sustainability initiatives.',
                ],

                'international_student_diversity' => [
                    'name' => 'International Student Diversity',
                    'abbreviation' => 'ISD',
                    'weight' => '0%',
                    'weight_decimal' => 0.00,
                    'lens' => 'global_engagement',
                    'data_source' => 'Institutional data submission',
                    'description' => 'NEW indicator measuring diversity of international student body.',
                    'note' => 'Currently at 0% weight - expected to be activated in future editions',
                ],
            ],

            'surveys' => [
                '_title' => 'Survey Methodologies',
                '_description' => 'Detailed information about the Academic and Employer surveys.',
                
                'academic_survey' => [
                    'name' => 'QS Academic Survey',
                    'purpose' => 'Collect nominations for Academic Reputation indicator',
                    'annual_responses' => '150,000+',
                    'rolling_period' => '5 years',
                    'respondent_types' => [
                        'University professors and lecturers',
                        'Research institute staff',
                        'Academic administrators with research background',
                    ],
                    'eligibility_rules' => [
                        'Cannot vote for own institution',
                        'Only most recent response per respondent is used',
                        'Must have academic/research role',
                    ],
                    'nomination_process' => [
                        'step_1' => 'Respondent identifies their faculty area expertise',
                        'step_2' => 'Respondent indicates regions they are familiar with',
                        'step_3' => 'Respondent nominates institutions (domestic and international)',
                        'step_4' => 'Nominations are weighted based on familiarity and expertise',
                    ],
                ],

                'employer_survey' => [
                    'name' => 'QS Employer Survey',
                    'purpose' => 'Collect nominations for Employer Reputation indicator',
                    'annual_responses' => '99,000+',
                    'rolling_period' => '5 years',
                    'respondent_types' => [
                        'HR Directors and Managers',
                        'Talent Acquisition professionals',
                        'Graduate recruitment specialists',
                        'C-suite executives involved in hiring',
                    ],
                    'eligibility_rules' => [
                        'Involved in graduate/university hiring decisions',
                        'Only most recent response per respondent is used',
                    ],
                ],
            ],

            'qs_hub' => [
                '_title' => 'QS Hub Contact System',
                '_description' => 'Official limits and guidelines for university contact submissions.',
                'contact_limits' => [
                    'max_per_survey_type' => 400,
                    'response_notification_threshold' => 350,
                    'note' => 'QS notifies when approaching limit - stop contacting after 350 responses',
                ],
                'best_practices' => [
                    'Quality over quantity - focus on relevant contacts',
                    'Verify contact information before submission',
                    'Target contacts aligned with survey eligibility',
                    'Maintain relationships for annual engagement',
                ],
            ],

            'calculation_methodology' => [
                '_title' => 'Score Calculation Process',
                '_description' => 'How final scores are calculated from raw data.',
                'normalization' => [
                    'method' => 'Z-score normalization with transformation',
                    'range' => '0-100 scale',
                    'outlier_handling' => 'Transformation techniques minimize outlier impact',
                ],
                'aggregation' => [
                    'step_1' => 'Calculate individual indicator scores',
                    'step_2' => 'Apply indicator weights',
                    'step_3' => 'Sum weighted scores for overall score',
                    'step_4' => 'Rank institutions by overall score',
                ],
            ],

            'strategic_insights' => [
                '_title' => 'Strategic Insights for Improvement',
                '_description' => 'Key insights for universities seeking to improve their rankings.',
                'reputation_building' => [
                    'International votes are 5.67x more valuable for AR (85/15 split)',
                    'Specialist academics/employers are weighted higher than generalists',
                    'Regional familiarity increases vote weight',
                    'Recency matters - focus on consistent annual engagement',
                    'Quality of relationships beats quantity of contacts',
                ],
                'research_improvement' => [
                    'Citations per faculty is 20% of total ranking',
                    'Focus on high-impact publications',
                    'International collaboration improves IRN score',
                    'Scopus indexing is essential for citation counting',
                ],
                'teaching_quality' => [
                    'Faculty/student ratio is only measure of teaching quality',
                    'Consider both full-time faculty and student counts',
                    'Administrative staff typically not counted as faculty',
                ],
            ],
        ];
    }

    protected function getMeta(): array
    {
        return [
            'sources' => [
                [
                    'name' => 'QS Official Methodology Page',
                    'url' => 'https://www.topuniversities.com/world-university-rankings/methodology',
                    'accessed' => '2024-12-14',
                ],
                [
                    'name' => 'QS Support - Academic Reputation',
                    'url' => 'https://support.qs.com/hc/en-gb/articles/4405952675346',
                    'accessed' => '2024-12-14',
                ],
                [
                    'name' => 'QS Support - Employer Reputation',
                    'url' => 'https://support.qs.com/hc/en-gb/articles/4407794203410',
                    'accessed' => '2024-12-14',
                ],
                [
                    'name' => 'QS Support - Survey Guidelines',
                    'url' => 'https://support.qs.com/hc/en-gb/articles/4413986473618',
                    'accessed' => '2024-12-14',
                ],
            ],
            'last_updated' => '2024-12-14',
            'verified_by' => 'System (AI-assisted verification)',
            'notes' => 'All data verified against official QS sources. Estimates are clearly marked.',
        ];
    }
}

