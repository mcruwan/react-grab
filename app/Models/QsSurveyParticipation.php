<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class QsSurveyParticipation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'qs_survey_id',
        'participant_type',
        'participant_id',
        'academic_email_id',
        'unique_survey_url',
        'url_received_at',
        'notes',
        'voting_data',
        'status',
        'current_page',
        'ip_address',
        'started_at',
        'completed_at',
        'conducted_by_user_id',
        'user_agent',
        'device_type',
        'session_id',
        'browser_language',
        'timezone',
        'total_duration_seconds',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'current_page' => 'integer',
        'url_received_at' => 'date',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'voting_data' => 'array',
        'total_duration_seconds' => 'integer',
    ];

    /**
     * The total number of pages in the academic survey wizard.
     * 
     * Pages:
     * 1: Personal Details (copy-paste)
     * 2: Knowledge Specification (guidance)
     * 3: Specific Subjects (guidance)
     * 4: Broad Category Voting #1 (copy-paste)
     * 5: Broad Category Voting #2 (copy-paste, conditional)
     * 6: Influence Factors (guidance)
     * 7: Subject Voting #1 (copy-paste)
     * 8: Subject Voting #2 (copy-paste, conditional)
     * 9: Education Level Focus (guidance)
     * 10: Business Schools (copy-paste, conditional)
     * 11: Social Engagement (guidance)
     * 12: Contact Preferences (guidance)
     * 12: Survey Completion Options (Thank You + Optional Sections)
     * 13: Contact Preferences
     * 14: Final Thank You (Survey Complete)
     */
    const ACADEMIC_TOTAL_PAGES = 14;

    /**
     * The total number of pages in the employer survey wizard.
     * 
     * Pages:
     * 1: Personal & Company Details
     * 2: Education
     * 3: Masters Graduation Timing (conditional: if Masters+)
     * 4: Industry & Organization
     * 5: Hiring Decision Levels
     * 6: Recruitment Regions (conditional: based on Page 5)
     * 7: Graduate Business Programs (conditional: if MBA track)
     * 8: Graduate Business Programs OR Regional Experience (conditional)
     * 9: Regional Experience (MBA path only)
     * 10: Top Universities Nomination (domestic + international)
     * 11: Disciplines & Specializations
     * 12: Hiring Functions
     * 13: Skills Importance Rating
     * 14: Skills Satisfaction by Country
     * 15: Most Active Recruitment University
     * 16: Skills Satisfaction by University
     * 17: International Study Experience
     * 18: Occupational Categories Selection
     * 19: Occupation-Specific Skills Selection
     * 20: Skills Satisfaction by Country (filtered by Page 19)
     * 21: Skills Satisfaction by University (filtered by Page 19)
     * 22: Contact Preferences & Consent
     * 23: Survey Completion
     */
    const EMPLOYER_TOTAL_PAGES = 23;

    /**
     * Get the total pages based on participant type.
     */
    public function getTotalPages(): int
    {
        if ($this->participant_type === EmployerContact::class) {
            return self::EMPLOYER_TOTAL_PAGES;
        }
        return self::ACADEMIC_TOTAL_PAGES;
    }

    /**
     * Get the survey this participation belongs to.
     */
    public function survey(): BelongsTo
    {
        return $this->belongsTo(QsSurvey::class, 'qs_survey_id');
    }

    /**
     * Get the participant (Academic or Employer).
     */
    public function participant(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the academic email used for this participation.
     */
    public function academicEmail(): BelongsTo
    {
        return $this->belongsTo(AcademicEmail::class);
    }

    /**
     * Get all survey URLs for this participation.
     * Ordered by sequence DESC (highest first), then by created_at DESC as a fallback.
     */
    public function surveyUrls(): HasMany
    {
        return $this->hasMany(ParticipationSurveyUrl::class, 'qs_survey_participation_id')
                    ->orderBy('sequence', 'desc')
                    ->orderBy('created_at', 'desc');
    }

    /**
     * Get all survey response snapshots for this participation.
     */
    public function responseSnapshots(): HasMany
    {
        return $this->hasMany(SurveyResponseSnapshot::class, 'qs_survey_participation_id')
                    ->orderBy('created_at', 'desc');
    }

    /**
     * Get the user who conducted/assisted with this survey.
     */
    public function conductedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'conducted_by_user_id');
    }

    /**
     * Get the latest active survey URL.
     */
    public function getLatestActiveUrlAttribute(): ?ParticipationSurveyUrl
    {
        return $this->surveyUrls()
                    ->where('status', 'active')
                    ->orderBy('sequence', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->first();
    }

    /**
     * Get the primary (most recent) survey URL string.
     * This maintains backwards compatibility with the old unique_survey_url field.
     */
    public function getPrimarySurveyUrlAttribute(): ?string
    {
        $latestUrl = $this->surveyUrls()->first();
        return $latestUrl?->url ?? $this->unique_survey_url;
    }

    /**
     * Check if participation has any survey URLs.
     */
    public function hasSurveyUrls(): bool
    {
        return $this->surveyUrls()->exists() || $this->unique_survey_url;
    }

    /**
     * Get count of survey URLs.
     */
    public function getSurveyUrlCountAttribute(): int
    {
        return $this->surveyUrls()->count();
    }

    /**
     * Scope a query to only include pending participations.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include in-progress participations.
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    /**
     * Scope a query to only include completed participations.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Start the survey participation.
     */
    public function start(): void
    {
        $this->update([
            'status' => 'in_progress',
            'started_at' => now(),
            'current_page' => 1,
        ]);
    }

    /**
     * Move to a specific page.
     */
    public function goToPage(int $page): void
    {
        $this->update(['current_page' => min($page, $this->getTotalPages())]);
    }

    /**
     * Mark the survey as completed.
     */
    public function complete(): void
    {
        $completedAt = now();
        $duration = null;
        
        // Calculate total duration if we have a start time
        if ($this->started_at) {
            $duration = $this->started_at->diffInSeconds($completedAt);
        }
        
        $this->update([
            'status' => 'completed',
            'completed_at' => $completedAt,
            'current_page' => $this->getTotalPages(),
            'total_duration_seconds' => $duration,
        ]);
    }

    /**
     * Get the progress percentage (as attribute accessor).
     */
    public function getProgressPercentageAttribute(): int
    {
        return $this->getProgressPercentage();
    }

    /**
     * Get the progress percentage.
     */
    public function getProgressPercentage(): int
    {
        return (int) round((($this->current_page ?? 0) / $this->getTotalPages()) * 100);
    }

    /**
     * Check if the participation is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if the participation is in progress.
     */
    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if the participation is pending (not started).
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}

