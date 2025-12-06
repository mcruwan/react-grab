<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RankingProvider;

class RankingProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = [
            [
                'name' => 'QS World University Rankings',
                'code' => 'qs',
                'description' => 'QS World University Rankings is an annual publication of university rankings by Quacquarelli Symonds (QS).',
                'website_url' => 'https://www.topuniversities.com/',
                'logo_url' => null,
                'is_active' => true,
                'display_order' => 1,
                'metrics_config' => [
                    // Metadata fields
                    [
                        'field_name' => 'previous_rank',
                        'label' => 'Previous Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                    [
                        'field_name' => 'region',
                        'label' => 'Region',
                        'type' => 'text',
                    ],
                    [
                        'field_name' => 'size',
                        'label' => 'Size',
                        'type' => 'text',
                    ],
                    [
                        'field_name' => 'focus',
                        'label' => 'Focus',
                        'type' => 'text',
                    ],
                    // Score fields
                    [
                        'field_name' => 'academic_reputation',
                        'label' => 'Academic Reputation',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'employer_reputation',
                        'label' => 'Employer Reputation',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'faculty_student_ratio',
                        'label' => 'Faculty/Student Ratio',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'citations_per_faculty',
                        'label' => 'Citations per Faculty',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'international_faculty_ratio',
                        'label' => 'International Faculty Ratio',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'international_student_ratio',
                        'label' => 'International Student Ratio',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'international_research_network',
                        'label' => 'International Research Network',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'employment_outcomes',
                        'label' => 'Employment Outcomes',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'sustainability',
                        'label' => 'Sustainability',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'isd_score',
                        'label' => 'International Student Diversity (2026)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    // Rank fields
                    [
                        'field_name' => 'academic_reputation_rank',
                        'label' => 'Academic Reputation Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                    [
                        'field_name' => 'employer_reputation_rank',
                        'label' => 'Employer Reputation Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                    [
                        'field_name' => 'faculty_student_ratio_rank',
                        'label' => 'Faculty/Student Ratio Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                    [
                        'field_name' => 'citations_per_faculty_rank',
                        'label' => 'Citations per Faculty Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                    [
                        'field_name' => 'international_faculty_ratio_rank',
                        'label' => 'International Faculty Ratio Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                    [
                        'field_name' => 'international_student_ratio_rank',
                        'label' => 'International Student Ratio Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                    [
                        'field_name' => 'international_research_network_rank',
                        'label' => 'International Research Network Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                    [
                        'field_name' => 'employment_outcomes_rank',
                        'label' => 'Employment Outcomes Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                    [
                        'field_name' => 'sustainability_rank',
                        'label' => 'Sustainability Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                    [
                        'field_name' => 'isd_rank',
                        'label' => 'International Student Diversity Rank',
                        'type' => 'number',
                        'min' => 1,
                        'max' => 9999,
                    ],
                ],
            ],
            [
                'name' => 'Times Higher Education World University Rankings',
                'code' => 'the',
                'description' => 'Times Higher Education World University Rankings is an annual publication of university rankings by Times Higher Education (THE) magazine.',
                'website_url' => 'https://www.timeshighereducation.com/world-university-rankings',
                'logo_url' => null,
                'is_active' => true,
                'display_order' => 2,
                'metrics_config' => [
                    [
                        'field_name' => 'teaching',
                        'label' => 'Teaching (Learning Environment)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'research',
                        'label' => 'Research (Volume, Income & Reputation)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'citations',
                        'label' => 'Citations (Research Influence)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'industry_income',
                        'label' => 'Industry Income (Knowledge Transfer)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'international_outlook',
                        'label' => 'International Outlook',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
            ],
            [
                'name' => 'Academic Ranking of World Universities (ARWU)',
                'code' => 'arwu',
                'description' => 'Academic Ranking of World Universities (ARWU), also known as Shanghai Ranking, is published by Shanghai Ranking Consultancy.',
                'website_url' => 'https://www.shanghairanking.com/',
                'logo_url' => null,
                'is_active' => true,
                'display_order' => 3,
                'metrics_config' => [
                    [
                        'field_name' => 'alumni',
                        'label' => 'Alumni (Nobel Prizes & Fields Medals)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'award',
                        'label' => 'Award (Staff Nobel Prizes & Fields Medals)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'hici',
                        'label' => 'HiCi (Highly Cited Researchers)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'ns',
                        'label' => 'N&S (Papers in Nature & Science)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'pub',
                        'label' => 'PUB (Papers Indexed in SCIE & SSCI)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                    [
                        'field_name' => 'pcp',
                        'label' => 'PCP (Per Capita Performance)',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
            ],
        ];

        foreach ($providers as $provider) {
            RankingProvider::updateOrCreate(
                ['code' => $provider['code']],
                $provider
            );
        }
    }
}

