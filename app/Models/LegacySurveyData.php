<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegacySurveyData extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'given_name',
        'family_name',
        'gender',
        'title',
        'job_title',
        'job_classification',
        'department',
        'university_name',
        'country',
        'years_in_academia',
        'broad_subject_categories',
        'specific_subject_1',
        'specific_subject_2',
        'specialized_in',
        'regional_knowledge',
        'research',
        'teaching',
        'administration',
        'other',
        'social_engagement',
        'influenced_decision',
        'signup_facility_other',
        'url',
        'import_status',
        'imported_to_academic_id',
        'imported_at',
        'import_notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'years_in_academia' => 'integer',
        'research' => 'boolean',
        'teaching' => 'boolean',
        'administration' => 'boolean',
        'other' => 'boolean',
        'imported_at' => 'datetime',
    ];

    /**
     * Get the academic this legacy record was imported to.
     */
    public function academic(): BelongsTo
    {
        return $this->belongsTo(Academic::class, 'imported_to_academic_id');
    }

    /**
     * Scope a query to only include pending records.
     */
    public function scopePending($query)
    {
        return $query->where('import_status', 'pending');
    }

    /**
     * Scope a query to only include imported records.
     */
    public function scopeImported($query)
    {
        return $query->where('import_status', 'imported');
    }

    /**
     * Scope a query to filter by university name.
     */
    public function scopeByUniversity($query, $universityName)
    {
        if ($universityName) {
            return $query->where('university_name', 'like', "%{$universityName}%");
        }
        return $query;
    }

    /**
     * Scope a query to search by email, name, or university.
     */
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('given_name', 'like', "%{$search}%")
                  ->orWhere('family_name', 'like', "%{$search}%")
                  ->orWhere('university_name', 'like', "%{$search}%");
            });
        }
        return $query;
    }

    /**
     * Map legacy data to academic data structure.
     *
     * @return array
     */
    public function mapToAcademicData(): array
    {
        // Convert broad_subject_categories to array if it's comma-separated
        $broadCategories = null;
        if ($this->broad_subject_categories) {
            $categories = array_map('trim', explode(',', $this->broad_subject_categories));
            $broadCategories = array_filter($categories);
        }

        // Normalize regional knowledge to valid enum values
        $regionalKnowledge = $this->normalizeRegionalKnowledge($this->regional_knowledge);
        
        // Normalize social engagement to valid enum values
        $socialEngagement = $this->normalizeSocialEngagement($this->social_engagement);
        
        // Normalize title to valid enum values
        $title = $this->normalizeTitle($this->title);
        
        // Normalize gender to valid enum values
        $gender = $this->normalizeGender($this->gender);

        return [
            'given_name' => $this->given_name,
            'family_name' => $this->family_name,
            'title' => $title,
            'gender' => $gender,
            'country' => $this->country,
            'department' => $this->department,
            'job_title' => $this->job_title,
            'job_classification' => $this->job_classification,
            'years_in_academia' => $this->years_in_academia,
            'regional_knowledge_main' => $regionalKnowledge,
            'broad_subject_categories' => $broadCategories,
            'specific_subject_1' => $this->specific_subject_1,
            'specific_subject_2' => $this->specific_subject_2,
            'specialized_in' => $this->specialized_in,
            'research' => $this->research ?? false,
            'teaching' => $this->teaching ?? false,
            'administration' => $this->administration ?? false,
            'other' => $this->other ?? false,
            'social_engagement' => $socialEngagement,
            'influenced_decision' => $this->influenced_decision,
            'source_recruitment_method' => $this->signup_facility_other,
            'website_url' => $this->url,
            'status' => 'legacy',
        ];
    }

    /**
     * Normalize regional knowledge from legacy format to current enum values.
     *
     * @param string|null $value
     * @return string|null
     */
    private function normalizeRegionalKnowledge(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $value = strtolower(trim($value));

        // Valid enum values
        $validValues = [
            'americas',
            'europe_middle_east_africa',
            'asia_australia_new_zealand',
        ];

        // If it's already a valid value, return it
        if (in_array($value, $validValues)) {
            return $value;
        }

        // Map common legacy values to current enum
        $mappings = [
            'all regions' => null, // Set to null if "All regions"
            'global' => null,
            'worldwide' => null,
            'all' => null,
            
            // Americas variations
            'americas' => 'americas',
            'america' => 'americas',
            'north america' => 'americas',
            'south america' => 'americas',
            'latin america' => 'americas',
            'usa' => 'americas',
            'canada' => 'americas',
            
            // Europe, Middle East, Africa variations
            'europe' => 'europe_middle_east_africa',
            'emea' => 'europe_middle_east_africa',
            'europe middle east africa' => 'europe_middle_east_africa',
            'middle east' => 'europe_middle_east_africa',
            'africa' => 'europe_middle_east_africa',
            'uk' => 'europe_middle_east_africa',
            'european union' => 'europe_middle_east_africa',
            
            // Asia, Australia, New Zealand variations
            'asia' => 'asia_australia_new_zealand',
            'australia' => 'asia_australia_new_zealand',
            'new zealand' => 'asia_australia_new_zealand',
            'asia pacific' => 'asia_australia_new_zealand',
            'apac' => 'asia_australia_new_zealand',
            'australia and new zealand' => 'asia_australia_new_zealand',
            'oceania' => 'asia_australia_new_zealand',
        ];

        return $mappings[$value] ?? null;
    }

    /**
     * Normalize social engagement from legacy format to current enum values.
     *
     * @param string|null $value
     * @return string|null
     */
    private function normalizeSocialEngagement(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $value = strtolower(trim($value));

        // Valid enum values from academics table
        $validValues = [
            'strongly_agree',
            'agree',
            'neutral',
            'disagree',
            'strongly_disagree',
        ];

        // If it's already a valid value, return it
        if (in_array($value, $validValues)) {
            return $value;
        }

        // Map common legacy values to current enum
        // Legacy data might have variations like "Agree or Strongly Agree", "Strongly Agree", etc.
        if (strpos($value, 'strongly agree') !== false || strpos($value, 'strogly agree') !== false) {
            return 'strongly_agree';
        }
        
        if (strpos($value, 'strongly disagree') !== false || strpos($value, 'strogly disagree') !== false) {
            return 'strongly_disagree';
        }
        
        if (strpos($value, 'agree') !== false) {
            return 'agree';
        }
        
        if (strpos($value, 'disagree') !== false) {
            return 'disagree';
        }
        
        if (strpos($value, 'neutral') !== false || strpos($value, 'neither') !== false) {
            return 'neutral';
        }

        // Default to neutral if we can't determine
        return 'neutral';
    }

    /**
     * Normalize title from legacy format to current enum values.
     *
     * @param string|null $value
     * @return string|null
     */
    private function normalizeTitle(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $value = strtolower(trim($value));

        // Valid enum values from academics table
        $validValues = ['mr', 'ms', 'mrs', 'dr', 'prof'];

        // If it's already a valid value, return it
        if (in_array($value, $validValues)) {
            return $value;
        }

        // Map common variations
        if (strpos($value, 'prof') !== false || strpos($value, 'professor') !== false) {
            return 'prof';
        }
        
        if (strpos($value, 'dr') !== false || strpos($value, 'doctor') !== false) {
            return 'dr';
        }
        
        if (strpos($value, 'mrs') !== false) {
            return 'mrs';
        }
        
        if (strpos($value, 'ms') !== false || strpos($value, 'miss') !== false) {
            return 'ms';
        }
        
        if (strpos($value, 'mr') !== false || strpos($value, 'mister') !== false) {
            return 'mr';
        }

        // Default to null if we can't determine
        return null;
    }

    /**
     * Normalize gender from legacy format to current enum values.
     *
     * @param string|null $value
     * @return string|null
     */
    private function normalizeGender(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $value = strtolower(trim($value));

        // Valid enum values from academics table
        $validValues = ['male', 'female', 'other', 'prefer_not_to_say'];

        // If it's already a valid value, return it
        if (in_array($value, $validValues)) {
            return $value;
        }

        // Map common variations
        if ($value === 'm' || strpos($value, 'male') !== false) {
            // Check if it's "female" first
            if (strpos($value, 'female') !== false || $value === 'f') {
                return 'female';
            }
            return 'male';
        }

        if ($value === 'f' || strpos($value, 'female') !== false) {
            return 'female';
        }

        // Default to null if we can't determine
        return null;
    }

    /**
     * Map legacy data to university data structure.
     *
     * @return array
     */
    public function mapToUniversityData(): array
    {
        return [
            'name' => $this->university_name,
            'country' => $this->country,
            'status' => 'active',
            'data_source' => 'legacy_import',
        ];
    }

    /**
     * Find similar universities based on name and country.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findSimilarUniversities()
    {
        if (!$this->university_name) {
            return collect();
        }

        $query = University::query()
            ->select('universities.*')
            ->selectRaw('(SELECT COUNT(*) FROM university_rankings WHERE university_rankings.university_id = universities.id) as rankings_count');
        
        // Country filter with flexible matching (handles both ISO codes and full names)
        if ($this->country) {
            $query->where(function($q) {
                // Match both ISO code and full country name
                $q->where('country', $this->country)
                  ->orWhere('country', $this->getCountryISOCode($this->country))
                  ->orWhere('country', $this->getCountryFullName($this->country));
            });
        }
        
        // Use full name match with wildcards (better than OR logic on individual words)
        $query->where('name', 'like', "%{$this->university_name}%");
        
        // Order by: universities with rankings first, then by name
        $query->orderByRaw('(SELECT COUNT(*) FROM university_rankings WHERE university_rankings.university_id = universities.id) DESC')
              ->orderBy('name');
        
        $results = $query->limit(10)->get();
        
        // If no exact matches found, try a more flexible word-based search with AND logic
        if ($results->isEmpty()) {
            $query = University::query()
                ->select('universities.*')
                ->selectRaw('(SELECT COUNT(*) FROM university_rankings WHERE university_rankings.university_id = universities.id) as rankings_count');
            
            if ($this->country) {
                $query->where(function($q) {
                    $q->where('country', $this->country)
                      ->orWhere('country', $this->getCountryISOCode($this->country))
                      ->orWhere('country', $this->getCountryFullName($this->country));
                });
            }
            
            // Split into significant words (longer than 2 chars, exclude common words)
            $commonWords = ['of', 'the', 'and', 'for', 'in', 'at', 'to', 'a', 'an'];
            $searchWords = array_filter(
                explode(' ', $this->university_name),
                fn($word) => strlen($word) > 2 && !in_array(strtolower($word), $commonWords)
            );
            
            // Use AND logic: university name must contain ALL significant words
            if (count($searchWords) > 0) {
                foreach ($searchWords as $word) {
                    $query->where('name', 'like', "%{$word}%");
                }
                
                // Order by: universities with rankings first, then by name
                $query->orderByRaw('(SELECT COUNT(*) FROM university_rankings WHERE university_rankings.university_id = universities.id) DESC')
                      ->orderBy('name');
                      
                $results = $query->limit(10)->get();
            }
        }
        
        return $results;
    }

    /**
     * Get ISO country code from full name.
     *
     * @param string $country
     * @return string|null
     */
    private function getCountryISOCode(?string $country): ?string
    {
        if (!$country) {
            return null;
        }

        // Common country name to ISO code mappings
        $countryMap = [
            'India' => 'IN',
            'United States' => 'US',
            'United Kingdom' => 'GB',
            'China' => 'CN',
            'Australia' => 'AU',
            'Canada' => 'CA',
            'Germany' => 'DE',
            'France' => 'FR',
            'Japan' => 'JP',
            'South Korea' => 'KR',
            'Brazil' => 'BR',
            'Russia' => 'RU',
            'Italy' => 'IT',
            'Spain' => 'ES',
            'Mexico' => 'MX',
            'Indonesia' => 'ID',
            'Netherlands' => 'NL',
            'Saudi Arabia' => 'SA',
            'Turkey' => 'TR',
            'Switzerland' => 'CH',
            'Poland' => 'PL',
            'Belgium' => 'BE',
            'Sweden' => 'SE',
            'Argentina' => 'AR',
            'Norway' => 'NO',
            'Austria' => 'AT',
            'UAE' => 'AE',
            'United Arab Emirates' => 'AE',
            'Ireland' => 'IE',
            'Denmark' => 'DK',
            'Singapore' => 'SG',
            'Malaysia' => 'MY',
            'Hong Kong' => 'HK',
            'Pakistan' => 'PK',
            'Egypt' => 'EG',
            'South Africa' => 'ZA',
            'New Zealand' => 'NZ',
            'Philippines' => 'PH',
            'Finland' => 'FI',
            'Chile' => 'CL',
            'Greece' => 'GR',
            'Portugal' => 'PT',
            'Czech Republic' => 'CZ',
            'Romania' => 'RO',
            'Vietnam' => 'VN',
            'Bangladesh' => 'BD',
            'Thailand' => 'TH',
        ];

        return $countryMap[$country] ?? null;
    }

    /**
     * Get full country name from ISO code.
     *
     * @param string $code
     * @return string|null
     */
    private function getCountryFullName(?string $code): ?string
    {
        if (!$code) {
            return null;
        }

        // ISO code to country name mappings
        $codeMap = [
            'IN' => 'India',
            'US' => 'United States',
            'GB' => 'United Kingdom',
            'CN' => 'China',
            'AU' => 'Australia',
            'CA' => 'Canada',
            'DE' => 'Germany',
            'FR' => 'France',
            'JP' => 'Japan',
            'KR' => 'South Korea',
            'BR' => 'Brazil',
            'RU' => 'Russia',
            'IT' => 'Italy',
            'ES' => 'Spain',
            'MX' => 'Mexico',
            'ID' => 'Indonesia',
            'NL' => 'Netherlands',
            'SA' => 'Saudi Arabia',
            'TR' => 'Turkey',
            'CH' => 'Switzerland',
            'PL' => 'Poland',
            'BE' => 'Belgium',
            'SE' => 'Sweden',
            'AR' => 'Argentina',
            'NO' => 'Norway',
            'AT' => 'Austria',
            'AE' => 'United Arab Emirates',
            'IE' => 'Ireland',
            'DK' => 'Denmark',
            'SG' => 'Singapore',
            'MY' => 'Malaysia',
            'HK' => 'Hong Kong',
            'PK' => 'Pakistan',
            'EG' => 'Egypt',
            'ZA' => 'South Africa',
            'NZ' => 'New Zealand',
            'PH' => 'Philippines',
            'FI' => 'Finland',
            'CL' => 'Chile',
            'GR' => 'Greece',
            'PT' => 'Portugal',
            'CZ' => 'Czech Republic',
            'RO' => 'Romania',
            'VN' => 'Vietnam',
            'BD' => 'Bangladesh',
            'TH' => 'Thailand',
        ];

        return $codeMap[$code] ?? null;
    }

    /**
     * Find duplicate academic by email.
     *
     * @return Academic|null
     */
    public function findDuplicateAcademic(): ?Academic
    {
        if (!$this->email) {
            return null;
        }

        // Search in academic_emails table
        $academicEmail = AcademicEmail::where('email', $this->email)->first();
        
        return $academicEmail ? $academicEmail->academic : null;
    }

    /**
     * Get the full name of the academic.
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->given_name} {$this->family_name}");
    }

    /**
     * Check if this record has a potential duplicate.
     */
    public function hasDuplicate(): bool
    {
        return $this->findDuplicateAcademic() !== null;
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->import_status) {
            'pending' => 'gray',
            'imported' => 'green',
            'skipped' => 'yellow',
            'error' => 'red',
            default => 'gray',
        };
    }
}

