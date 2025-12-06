<?php

namespace Database\Seeders;

use App\Models\University;
use Illuminate\Database\Seeder;

class UniversitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $universities = [
            [
                'name' => 'Massachusetts Institute of Technology',
                'country' => 'United States',
                'city' => 'Cambridge',
                'established_year' => 1861,
                'type' => 'private',
                'status' => 'active',
                'data_source' => 'qs-import',
                'qs_world_ranking' => 1,
                'qs_overall_score' => 100.00,
                'academic_reputation_score' => 100.00,
                'employer_reputation_score' => 100.00,
            ],
            [
                'name' => 'University of Cambridge',
                'country' => 'United Kingdom',
                'city' => 'Cambridge',
                'established_year' => 1209,
                'type' => 'public',
                'status' => 'active',
                'data_source' => 'qs-import',
                'qs_world_ranking' => 2,
                'qs_overall_score' => 99.2,
                'academic_reputation_score' => 99.5,
                'employer_reputation_score' => 99.0,
            ],
            [
                'name' => 'Stanford University',
                'country' => 'United States',
                'city' => 'Stanford',
                'established_year' => 1885,
                'type' => 'private',
                'status' => 'active',
                'data_source' => 'qs-import',
                'qs_world_ranking' => 3,
                'qs_overall_score' => 98.5,
                'academic_reputation_score' => 98.8,
                'employer_reputation_score' => 98.2,
            ],
            [
                'name' => 'National University of Singapore',
                'country' => 'Singapore',
                'city' => 'Singapore',
                'established_year' => 1905,
                'type' => 'public',
                'status' => 'active',
                'data_source' => 'qs-import',
                'qs_world_ranking' => 8,
                'qs_asia_ranking' => 1,
                'qs_overall_score' => 92.7,
                'academic_reputation_score' => 95.2,
                'employer_reputation_score' => 93.4,
            ],
            [
                'name' => 'University of Melbourne',
                'country' => 'Australia',
                'city' => 'Melbourne',
                'established_year' => 1853,
                'type' => 'public',
                'status' => 'active',
                'data_source' => 'qs-import',
                'qs_world_ranking' => 14,
                'qs_overall_score' => 88.9,
                'academic_reputation_score' => 92.1,
                'employer_reputation_score' => 87.3,
            ],
        ];

        foreach ($universities as $university) {
            University::create($university);
        }
    }
}
