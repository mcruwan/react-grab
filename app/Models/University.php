<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class University extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Boot method to set up model event observers.
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically update data completeness when university is saved
        static::saving(function ($university) {
            $university->data_completeness = $university->calculateDataCompleteness();
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'country',
        'city',
        'established_year',
        'website_url',
        'type',
        'status',
        'data_source',
        'data_completeness',
        // NOTE: QS ranking fields removed - now stored in university_rankings table
        'total_students',
        'total_faculty',
        'international_students_count',
        'international_faculty_count',
        'research_output',
        'subject_strengths',
        'affiliations',
        'accreditations',
        'logo_url',
        'description',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'established_year' => 'integer',
        'total_students' => 'integer',
        'total_faculty' => 'integer',
        'international_students_count' => 'integer',
        'international_faculty_count' => 'integer',
    ];

    /**
     * Get the academics for the university.
     */
    public function academics(): HasMany
    {
        return $this->hasMany(Academic::class);
    }

    /**
     * Get all rankings for this university.
     */
    public function rankings(): HasMany
    {
        return $this->hasMany(UniversityRanking::class);
    }

    /**
     * Get all internal websites for this university.
     */
    public function internalWebsites(): HasMany
    {
        return $this->hasMany(UniversityInternalWebsite::class);
    }

    /**
     * Get the default internal website for this university.
     */
    public function defaultInternalWebsite()
    {
        return $this->hasOne(UniversityInternalWebsite::class)->where('is_default', true);
    }

    /**
     * Get all of the university's activity logs.
     */
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }

    /**
     * Get the subjects this university is tagged with.
     * Uses pivot table with strength, source, and confidence fields.
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'university_subjects')
            ->withPivot(['strength', 'source', 'confidence'])
            ->withTimestamps();
    }

    /**
     * Get only strong subject tags.
     */
    public function strongSubjects(): BelongsToMany
    {
        return $this->subjects()->wherePivot('strength', 'strong');
    }

    /**
     * Scope a query to only include active universities.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to filter by country.
     */
    public function scopeByCountry($query, $country)
    {
        if ($country) {
            return $query->where('country', $country);
        }
        return $query;
    }

    /**
     * Scope a query to filter by ranking range.
     * NOTE: This is kept for backward compatibility but should use the rankings relationship instead.
     */
    public function scopeByRanking($query, $min = null, $max = null)
    {
        // This scope is deprecated - rankings are now in separate table
        // For now, this returns the query unchanged to avoid breaking existing code
        return $query;
    }

    /**
     * Scope a query to filter universities by subject slug.
     * Matches the subject slug used in academic's specific_subject_1/specific_subject_2 fields.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $subjectSlug Subject slug (e.g., 'computer_science')
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBySubject($query, string $subjectSlug)
    {
        return $query->whereHas('subjects', function ($q) use ($subjectSlug) {
            $q->where('slug', $subjectSlug);
        });
    }

    /**
     * Scope a query to filter universities by subject ID.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $subjectId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBySubjectId($query, int $subjectId)
    {
        return $query->whereHas('subjects', function ($q) use ($subjectId) {
            $q->where('subjects.id', $subjectId);
        });
    }

    /**
     * Scope a query to filter universities with any subject tags.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeTagged($query)
    {
        return $query->whereHas('subjects');
    }

    /**
     * Scope a query to filter universities without any subject tags.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUntagged($query)
    {
        return $query->whereDoesntHave('subjects');
    }

    /**
     * Check if this university has a specific subject tag.
     *
     * @param string $subjectSlug
     * @return bool
     */
    public function hasSubject(string $subjectSlug): bool
    {
        return $this->subjects()->where('slug', $subjectSlug)->exists();
    }

    /**
     * Get the count of subject tags for this university.
     *
     * @return int
     */
    public function getSubjectCountAttribute(): int
    {
        return $this->subjects()->count();
    }

    /**
     * Scope a query to search universities with advanced matching.
     * Prioritizes full matches and requires multiple keywords to match (AND logic).
     */
    public function scopeSearch($query, $search)
    {
        if (empty($search)) {
            return $query;
        }
        
        // Normalize search term
        $searchTerm = trim($search);
        
        // Split search term by spaces to handle multi-word searches
        $keywords = array_filter(explode(' ', $searchTerm));
        
        // Filter out very common words that would match too many universities
        $commonWords = ['university', 'of', 'the', 'college', 'institute', 'national', 'state'];
        $meaningfulKeywords = array_filter($keywords, function($keyword) use ($commonWords) {
            return strlen($keyword) >= 3 && !in_array(strtolower($keyword), $commonWords);
        });
        
        return $query->where(function($q) use ($searchTerm, $keywords, $meaningfulKeywords) {
            // Priority 1: Exact or near-exact match in university name
            $q->where('name', 'like', "%{$searchTerm}%");
            
            // Priority 2: Match in city or country with full search term
            $q->orWhere('city', 'like', "%{$searchTerm}%")
              ->orWhere('country', 'like', "%{$searchTerm}%");
            
            // Priority 3: Match in other text fields with full search term
            $q->orWhere('website_url', 'like', "%{$searchTerm}%")
              ->orWhere('description', 'like', "%{$searchTerm}%")
              ->orWhere('subject_strengths', 'like', "%{$searchTerm}%")
              ->orWhere('affiliations', 'like', "%{$searchTerm}%");
            
            // Priority 4: If multiple meaningful keywords exist, require ALL to match in name (AND logic)
            if (count($meaningfulKeywords) >= 2) {
                $q->orWhere(function($subQ) use ($meaningfulKeywords) {
                    foreach ($meaningfulKeywords as $keyword) {
                        $subQ->where('name', 'like', "%{$keyword}%");
                    }
                });
            }
            
            // Priority 5: Match in city/country for meaningful keywords (only if we have 1-2 keywords)
            if (count($meaningfulKeywords) >= 1 && count($meaningfulKeywords) <= 2) {
                foreach ($meaningfulKeywords as $keyword) {
                    $q->orWhere('city', 'like', "%{$keyword}%")
                      ->orWhere('country', 'like', "%{$keyword}%");
                }
            }
            
            // Handle dashes vs spaces conversion
            if (strpos($searchTerm, '-') !== false) {
                $searchWithSpaces = str_replace('-', ' ', $searchTerm);
                $q->orWhere('name', 'like', "%{$searchWithSpaces}%")
                  ->orWhere('city', 'like', "%{$searchWithSpaces}%");
            }
            
            if (strpos($searchTerm, ' ') !== false) {
                $searchWithDashes = str_replace(' ', '-', $searchTerm);
                $q->orWhere('name', 'like', "%{$searchWithDashes}%")
                  ->orWhere('city', 'like', "%{$searchWithDashes}%");
            }
            
            // Search in related academics' emails
            if (filter_var($searchTerm, FILTER_VALIDATE_EMAIL) || strpos($searchTerm, '@') !== false) {
                $q->orWhereHas('academics', function($academicQuery) use ($searchTerm) {
                    $academicQuery->where('email', 'like', "%{$searchTerm}%")
                        ->orWhere('university_email', 'like', "%{$searchTerm}%");
                });
            }
            
            // Search by year if numeric
            if (is_numeric($searchTerm) && strlen($searchTerm) == 4) {
                $q->orWhere('established_year', '=', $searchTerm);
            }
        });
    }

    /**
     * Get the display name with latest QS ranking.
     */
    public function getDisplayNameAttribute(): string
    {
        $latestQs = $this->getLatestRanking('qs');
        if ($latestQs && $latestQs->world_ranking) {
            return "{$this->name} (QS #{$latestQs->world_ranking})";
        }
        return $this->name;
    }

    /**
     * Get the latest ranking for a specific provider (or any provider).
     *
     * @param string|null $providerCode Provider code (e.g., 'qs', 'the')
     * @return UniversityRanking|null
     */
    public function getLatestRanking($providerCode = null)
    {
        $query = $this->rankings()->with('provider')->latestFirst();
        
        if ($providerCode) {
            $query->whereHas('provider', function ($q) use ($providerCode) {
                $q->where('code', $providerCode);
            });
        }
        
        return $query->first();
    }

    /**
     * Get rankings grouped by provider.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getRankingsByProvider()
    {
        return $this->rankings()
            ->with('provider')
            ->latestFirst()
            ->get()
            ->groupBy('ranking_provider_id');
    }

    /**
     * Calculate the data completeness level for this university.
     * 
     * Completeness Levels:
     * - Minimal: Only university name
     * - Basic: Name + country + any other field from Basic Information section
     * - Partial: Basic Information filled + at least 3 fields from Additional Information
     * - Complete: Basic + Statistics + Additional Information mostly filled
     * 
     * Note: 'notes' field is excluded as it's optional internal field
     *
     * @return string
     */
    public function calculateDataCompleteness(): string
    {
        // Check if country exists
        $hasCountry = !empty($this->country);
        
        // Count other basic information fields (beyond name and country)
        $basicInfoFields = [
            'city' => !empty($this->city),
            'established_year' => !empty($this->established_year),
            'website_url' => !empty($this->website_url),
            'type' => !empty($this->type),
            'status' => !empty($this->status),
        ];
        $basicInfoCount = count(array_filter($basicInfoFields));

        // Count statistics fields
        $statisticsFields = [
            'total_students' => !empty($this->total_students),
            'total_faculty' => !empty($this->total_faculty),
            'international_students_count' => !empty($this->international_students_count),
            'international_faculty_count' => !empty($this->international_faculty_count),
        ];
        $statisticsCount = count(array_filter($statisticsFields));

        // Count additional information fields (excluding notes)
        $additionalFields = [
            'research_output' => !empty($this->research_output),
            'subject_strengths' => !empty($this->subject_strengths),
            'affiliations' => !empty($this->affiliations),
            'accreditations' => !empty($this->accreditations),
            'description' => !empty($this->description),
        ];
        $additionalCount = count(array_filter($additionalFields));

        // Determine completeness level
        
        // Complete: Has basic info + statistics + most additional info
        if ($hasCountry && $basicInfoCount >= 3 && $statisticsCount >= 2 && $additionalCount >= 4) {
            return 'complete';
        }

        // Partial: Has basic information + at least 3 additional information fields
        if ($hasCountry && $basicInfoCount >= 1 && $additionalCount >= 3) {
            return 'partial';
        }

        // Basic: Has name + country + at least 1 other basic information field
        if ($hasCountry && $basicInfoCount >= 1) {
            return 'basic';
        }

        // Minimal: Only name (with or without country but no other fields)
        return 'minimal';
    }

    /**
     * Update the data completeness for this university.
     * Calculates and saves the completeness level.
     *
     * @return bool
     */
    public function updateDataCompleteness(): bool
    {
        $this->data_completeness = $this->calculateDataCompleteness();
        return $this->save();
    }

    /**
     * Scope to filter by data completeness level(s).
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|array $levels
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByDataCompleteness($query, $levels)
    {
        if (empty($levels)) {
            return $query;
        }

        if (is_string($levels)) {
            $levels = [$levels];
        }

        return $query->whereIn('data_completeness', $levels);
    }
}
