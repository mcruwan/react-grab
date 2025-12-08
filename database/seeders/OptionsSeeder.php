<?php

namespace Database\Seeders;

use App\Models\Title;
use App\Models\Gender;
use App\Models\AcademicRank;
use App\Models\Region;
use App\Models\Country;
use App\Models\SubjectCategory;
use App\Models\Subject;
use App\Models\JobClassification;
use App\Models\SocialEngagementOption;
use App\Models\AcademicStatus;
use App\Models\ConsentStatus;
use App\Models\UniversityType;
use App\Models\UniversityStatus;
use App\Models\ResearchOutputLevel;
use App\Models\EmailStatus;
use App\Models\Language;
use Illuminate\Database\Seeder;

class OptionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTitles();
        $this->seedGenders();
        $this->seedAcademicRanks();
        $this->seedRegions();
        $this->seedCountries();
        $this->seedSubjects();
        $this->seedJobClassifications();
        $this->seedSocialEngagementOptions();
        $this->seedAcademicStatuses();
        $this->seedConsentStatuses();
        $this->seedUniversityTypes();
        $this->seedUniversityStatuses();
        $this->seedResearchOutputLevels();
        $this->seedEmailStatuses();
        $this->seedLanguages();

        $this->command->info('All option tables seeded successfully!');
    }

    private function seedTitles(): void
    {
        $titles = config('academic_options.titles');
        $order = 0;
        foreach ($titles as $slug => $name) {
            Title::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Titles seeded');
    }

    private function seedGenders(): void
    {
        $genders = config('academic_options.genders');
        $order = 0;
        foreach ($genders as $slug => $name) {
            Gender::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Genders seeded');
    }

    private function seedAcademicRanks(): void
    {
        $ranks = config('academic_options.academic_ranks');
        $order = 0;
        foreach ($ranks as $slug => $name) {
            AcademicRank::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Academic Ranks seeded');
    }

    private function seedRegions(): void
    {
        $mainRegions = config('academic_options.regional_knowledge_main');
        $subRegions = config('academic_options.regional_knowledge_sub');
        
        $order = 0;
        foreach ($mainRegions as $slug => $name) {
            $parent = Region::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'parent_id' => null,
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );

            // Create sub-regions if they exist
            if (isset($subRegions[$slug]) && count($subRegions[$slug]) > 0) {
                $subOrder = 0;
                foreach ($subRegions[$slug] as $subSlug => $subName) {
                    Region::firstOrCreate(
                        [
                            'slug' => $subSlug,
                        ],
                        [
                            'parent_id' => $parent->id,
                            'name' => $subName,
                            'sort_order' => $subOrder++,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
        $this->command->info('✓ Regions seeded (hierarchical)');
    }

    private function seedCountries(): void
    {
        $countries = config('academic_options.countries');
        $order = 0;
        foreach ($countries as $code => $name) {
            Country::firstOrCreate(
                [
                    'code' => $code,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Countries seeded');
    }

    private function seedSubjects(): void
    {
        $broadCategories = config('academic_options.broad_subject_categories');
        $subjectsByCategory = config('academic_options.specific_subjects_by_category');
        
        $catOrder = 0;
        foreach ($broadCategories as $catSlug => $catName) {
            $category = SubjectCategory::firstOrCreate(
                [
                    'slug' => $catSlug,
                ],
                [
                    'name' => $catName,
                    'sort_order' => $catOrder++,
                    'is_active' => true,
                ]
            );

            // Create subjects for this category
            if (isset($subjectsByCategory[$catSlug])) {
                $subOrder = 0;
                foreach ($subjectsByCategory[$catSlug] as $subSlug => $subName) {
                    Subject::firstOrCreate(
                        [
                            'slug' => $subSlug,
                        ],
                        [
                            'subject_category_id' => $category->id,
                            'name' => $subName,
                            'sort_order' => $subOrder++,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
        $this->command->info('✓ Subject Categories and Subjects seeded');
    }

    private function seedJobClassifications(): void
    {
        $jobs = config('academic_options.job_classifications');
        $order = 0;
        foreach ($jobs as $slug => $name) {
            JobClassification::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Job Classifications seeded');
    }

    private function seedSocialEngagementOptions(): void
    {
        $options = config('academic_options.social_engagement');
        $order = 0;
        foreach ($options as $slug => $name) {
            SocialEngagementOption::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Social Engagement Options seeded');
    }

    private function seedAcademicStatuses(): void
    {
        $statuses = config('academic_options.academic_status');
        $order = 0;
        foreach ($statuses as $slug => $name) {
            AcademicStatus::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Academic Statuses seeded');
    }

    private function seedConsentStatuses(): void
    {
        $statuses = config('academic_options.consent_status');
        $order = 0;
        foreach ($statuses as $slug => $name) {
            ConsentStatus::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Consent Statuses seeded');
    }

    private function seedUniversityTypes(): void
    {
        $types = config('academic_options.university_types');
        $order = 0;
        foreach ($types as $slug => $name) {
            UniversityType::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ University Types seeded');
    }

    private function seedUniversityStatuses(): void
    {
        $statuses = config('academic_options.university_status');
        $order = 0;
        foreach ($statuses as $slug => $name) {
            UniversityStatus::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ University Statuses seeded');
    }

    private function seedResearchOutputLevels(): void
    {
        $levels = config('academic_options.research_output');
        $order = 0;
        foreach ($levels as $slug => $name) {
            ResearchOutputLevel::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Research Output Levels seeded');
    }

    private function seedEmailStatuses(): void
    {
        $statuses = config('academic_options.email_status');
        $order = 0;
        foreach ($statuses as $slug => $name) {
            EmailStatus::firstOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Email Statuses seeded');
    }

    private function seedLanguages(): void
    {
        $languages = config('academic_options.languages');
        $order = 0;
        foreach ($languages as $code => $name) {
            Language::firstOrCreate(
                [
                    'code' => $code,
                ],
                [
                    'name' => $name,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('✓ Languages seeded');
    }
}
