<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Academic extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'regional_knowledge_main' => 'all_regions',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'given_name',
        'family_name',
        'gender',
        'country',
        'state_province', // For USA/China academics (QS Survey conditional field)
        'department',
        'job_title',
        'job_classification',
        'university_id',
        'generated_for_spotlight_id',
        'years_in_academia',
        'education_level_focus', // QS Survey Page 9 - determines Business Schools page visibility
        'regional_knowledge_main', // Main region (hierarchical)
        'regional_knowledge_sub',  // Sub-region (hierarchical)
        'broad_subject_categories', // Multiple categories (JSON)
        'specific_subject_1',
        'specific_subject_2',
        'subject_sub_specializations', // Sub-specializations per subject (JSON)
        'research',
        'teaching',
        'orcid_id',
        'status',
        'source_recruitment_method',
        'consent_status',
        'last_contacted_date',
        'survey_participation_count',
        // QS Survey Page 10A - Individual Social Engagement Statements (Likert scale)
        'social_climate_impact',
        'social_disability_support',
        'social_lgbt_equality',
        'social_gender_equality',
        'social_ethical_conduct',
        'social_positive_impact',
        // QS Survey Pages 11-13 - Contact Preferences
        'contact_pref_insights',
        'contact_pref_research',
        'contact_pref_future_surveys',
        // QS Survey Page 11 - Optional Section Preferences
        'optional_section_online_learning',
        'optional_section_student_flow',
        'optional_section_student_experience',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'years_in_academia' => 'integer',
        'broad_subject_categories' => 'array', // JSON field for multiple categories
        'subject_sub_specializations' => 'array', // JSON field for sub-specializations per subject
        'research' => 'boolean',
        'teaching' => 'boolean',
        'last_contacted_date' => 'date',
        'survey_participation_count' => 'integer',
        // QS Survey contact and optional section preferences
        'contact_pref_insights' => 'boolean',
        'contact_pref_research' => 'boolean',
        'contact_pref_future_surveys' => 'boolean',
        'optional_section_online_learning' => 'boolean',
        'optional_section_student_flow' => 'boolean',
        'optional_section_student_experience' => 'boolean',
    ];

    /**
     * Get the university that the academic belongs to.
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * Get the emails for the academic.
     */
    public function emails(): HasMany
    {
        return $this->hasMany(AcademicEmail::class);
    }

    /**
     * Get all of the academic's activity logs.
     */
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }

    /**
     * Get the spotlight university this academic was generated for.
     */
    public function generatedForSpotlight(): BelongsTo
    {
        return $this->belongsTo(SpotlightUniversity::class, 'generated_for_spotlight_id');
    }

    /**
     * Scope a query to filter by main region.
     */
    public function scopeByRegion($query, $region)
    {
        if ($region) {
            return $query->where('regional_knowledge_main', $region);
        }
        return $query;
    }

    /**
     * Scope a query to filter by sub-region.
     */
    public function scopeBySubRegion($query, $subRegion)
    {
        if ($subRegion) {
            return $query->where('regional_knowledge_sub', $subRegion);
        }
        return $query;
    }

    /**
     * Scope a query to filter by subject (JSON field - contains any of).
     */
    public function scopeBySubject($query, $subject)
    {
        if ($subject) {
            return $query->whereJsonContains('broad_subject_categories', $subject);
        }
        return $query;
    }

    /**
     * Scope a query to filter by university.
     */
    public function scopeByUniversity($query, $universityId)
    {
        if ($universityId) {
            return $query->where('university_id', $universityId);
        }
        return $query;
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Scope a query to get only AI-generated voter academics.
     */
    public function scopeGeneratedVoters($query)
    {
        return $query->where('source_recruitment_method', 'ai_generated_voter');
    }

    /**
     * Scope a query to get academics generated for a specific spotlight.
     */
    public function scopeForSpotlight($query, $spotlightId)
    {
        return $query->where('generated_for_spotlight_id', $spotlightId);
    }

    /**
     * Scope a query to search academics by name or email.
     */
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                // Only use FULLTEXT search if the search term doesn't contain special characters
                if (!preg_match('/[@#$%^&*()]/', $search)) {
                    $q->whereRaw('MATCH(given_name, family_name) AGAINST(? IN BOOLEAN MODE)', [$search]);
                }
                
                $q->orWhere('given_name', 'like', "%{$search}%")
                  ->orWhere('family_name', 'like', "%{$search}%")
                  ->orWhereHas('emails', function($emailQuery) use ($search) {
                      $emailQuery->where('email', 'like', "%{$search}%");
                  });
            });
        }
        return $query;
    }

    /**
     * Get the academic's full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->given_name} {$this->family_name}");
    }

    /**
     * Get the academic's primary email.
     */
    public function getPrimaryEmailAttribute(): ?string
    {
        // Get first active verified email, or first active email
        $verifiedEmail = $this->emails()
            ->where('status', 'active')
            ->whereNotNull('verified_at')
            ->first();
            
        if ($verifiedEmail) {
            return $verifiedEmail->email;
        }
        
        $activeEmail = $this->emails()
            ->where('status', 'active')
            ->first();
            
        return $activeEmail?->email;
    }

    /**
     * Get all QS survey participations for this academic.
     */
    public function qsSurveyParticipations(): MorphMany
    {
        return $this->morphMany(QsSurveyParticipation::class, 'participant');
    }

    /**
     * Alias for qsSurveyParticipations() for easier query access.
     */
    public function participations(): MorphMany
    {
        return $this->qsSurveyParticipations();
    }
}
