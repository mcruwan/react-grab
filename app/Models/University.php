<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class University extends Model
{
    use HasFactory, SoftDeletes;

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
     * Get all of the university's activity logs.
     */
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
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
     * Scope a query to search universities by name.
     */
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->whereRaw('MATCH(name) AGAINST(? IN BOOLEAN MODE)', [$search])
                ->orWhere('name', 'like', "%{$search}%");
        }
        return $query;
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
}
