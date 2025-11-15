<?php

namespace App\Services;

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
use Illuminate\Support\Facades\Cache;

class OptionsService
{
    protected int $cacheTTL = 86400; // 24 hours

    /**
     * Get all options as an array (mimics the old config structure).
     */
    public function getAllOptions(): array
    {
        return Cache::remember('all_options', $this->cacheTTL, function () {
            return [
                'titles' => $this->getTitles(),
                'genders' => $this->getGenders(),
                'academic_ranks' => $this->getAcademicRanks(),
                'regional_knowledge_main' => $this->getMainRegions(),
                'regional_knowledge_sub' => $this->getSubRegions(),
                'expertise_regions' => $this->getCountries(), // Same as countries
                'countries' => $this->getCountries(),
                'broad_subject_categories' => $this->getSubjectCategories(),
                'specific_subjects' => $this->getAllSubjects(),
                'specific_subjects_by_category' => $this->getSubjectsByCategory(),
                'job_classifications' => $this->getJobClassifications(),
                'social_engagement' => $this->getSocialEngagementOptions(),
                'academic_status' => $this->getAcademicStatuses(),
                'consent_status' => $this->getConsentStatuses(),
                'university_types' => $this->getUniversityTypes(),
                'university_status' => $this->getUniversityStatuses(),
                'research_output' => $this->getResearchOutputLevels(),
                'email_status' => $this->getEmailStatuses(),
                'languages' => $this->getLanguages(),
            ];
        });
    }

    public function getTitles(): array
    {
        return Cache::remember('options.titles', $this->cacheTTL, fn() => Title::getOptions());
    }

    public function getGenders(): array
    {
        return Cache::remember('options.genders', $this->cacheTTL, fn() => Gender::getOptions());
    }

    public function getAcademicRanks(): array
    {
        return Cache::remember('options.academic_ranks', $this->cacheTTL, fn() => AcademicRank::getOptions());
    }

    public function getMainRegions(): array
    {
        return Cache::remember('options.main_regions', $this->cacheTTL, function() {
            return Region::active()->mainRegions()->ordered()->pluck('name', 'slug')->toArray();
        });
    }

    public function getSubRegions(): array
    {
        return Cache::remember('options.sub_regions', $this->cacheTTL, function() {
            return Region::getHierarchicalOptions();
        });
    }

    public function getCountries(): array
    {
        return Cache::remember('options.countries', $this->cacheTTL, fn() => Country::getOptions());
    }

    public function getSubjectCategories(): array
    {
        return Cache::remember('options.subject_categories', $this->cacheTTL, fn() => SubjectCategory::getOptions());
    }

    public function getAllSubjects(): array
    {
        return Cache::remember('options.all_subjects', $this->cacheTTL, fn() => Subject::getOptions());
    }

    public function getSubjectsByCategory(): array
    {
        return Cache::remember('options.subjects_by_category', $this->cacheTTL, fn() => SubjectCategory::getOptionsWithSubjects());
    }

    public function getJobClassifications(): array
    {
        return Cache::remember('options.job_classifications', $this->cacheTTL, fn() => JobClassification::getOptions());
    }

    public function getSocialEngagementOptions(): array
    {
        return Cache::remember('options.social_engagement', $this->cacheTTL, fn() => SocialEngagementOption::getOptions());
    }

    public function getAcademicStatuses(): array
    {
        return Cache::remember('options.academic_statuses', $this->cacheTTL, fn() => AcademicStatus::getOptions());
    }

    public function getConsentStatuses(): array
    {
        return Cache::remember('options.consent_statuses', $this->cacheTTL, fn() => ConsentStatus::getOptions());
    }

    public function getUniversityTypes(): array
    {
        return Cache::remember('options.university_types', $this->cacheTTL, fn() => UniversityType::getOptions());
    }

    public function getUniversityStatuses(): array
    {
        return Cache::remember('options.university_statuses', $this->cacheTTL, fn() => UniversityStatus::getOptions());
    }

    public function getResearchOutputLevels(): array
    {
        return Cache::remember('options.research_output_levels', $this->cacheTTL, fn() => ResearchOutputLevel::getOptions());
    }

    public function getEmailStatuses(): array
    {
        return Cache::remember('options.email_statuses', $this->cacheTTL, fn() => EmailStatus::getOptions());
    }

    public function getLanguages(): array
    {
        return Cache::remember('options.languages', $this->cacheTTL, fn() => Language::getOptions());
    }

    /**
     * Clear all option caches.
     */
    public static function clearCache(): void
    {
        Cache::forget('all_options');
        Cache::forget('options.titles');
        Cache::forget('options.genders');
        Cache::forget('options.academic_ranks');
        Cache::forget('options.main_regions');
        Cache::forget('options.sub_regions');
        Cache::forget('options.countries');
        Cache::forget('options.subject_categories');
        Cache::forget('options.all_subjects');
        Cache::forget('options.subjects_by_category');
        Cache::forget('options.job_classifications');
        Cache::forget('options.social_engagement');
        Cache::forget('options.academic_statuses');
        Cache::forget('options.consent_statuses');
        Cache::forget('options.university_types');
        Cache::forget('options.university_statuses');
        Cache::forget('options.research_output_levels');
        Cache::forget('options.email_statuses');
        Cache::forget('options.languages');
    }
}

