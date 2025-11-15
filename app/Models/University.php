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
        'qs_world_ranking',
        'qs_asia_ranking',
        'qs_overall_score',
        'academic_reputation_score',
        'employer_reputation_score',
        'faculty_student_ratio_score',
        'citations_per_faculty_score',
        'international_faculty_ratio_score',
        'international_student_ratio_score',
        'international_research_network_score',
        'employment_outcomes_score',
        'sustainability_score',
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
        'qs_world_ranking' => 'integer',
        'qs_asia_ranking' => 'integer',
        'qs_overall_score' => 'decimal:2',
        'academic_reputation_score' => 'decimal:2',
        'employer_reputation_score' => 'decimal:2',
        'faculty_student_ratio_score' => 'decimal:2',
        'citations_per_faculty_score' => 'decimal:2',
        'international_faculty_ratio_score' => 'decimal:2',
        'international_student_ratio_score' => 'decimal:2',
        'international_research_network_score' => 'decimal:2',
        'employment_outcomes_score' => 'decimal:2',
        'sustainability_score' => 'decimal:2',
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
     */
    public function scopeByRanking($query, $min = null, $max = null)
    {
        if ($min !== null) {
            $query->where('qs_world_ranking', '>=', $min);
        }
        if ($max !== null) {
            $query->where('qs_world_ranking', '<=', $max);
        }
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
     * Get the display name with QS ranking.
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->qs_world_ranking) {
            return "{$this->name} (QS #{$this->qs_world_ranking})";
        }
        return $this->name;
    }
}
