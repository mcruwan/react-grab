<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SurveyResponseSnapshot extends Model
{
    use HasFactory;

    /**
     * Disable updated_at since we only track creation.
     */
    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'qs_survey_participation_id',
        'academic_id',
        'academic_snapshot',
        'university_snapshot',
        'survey_context',
        'snapshot_type',
        'page_number',
        'submitted_by_user_id',
        'submitted_by_type',
        'ip_address',
        'user_agent',
        'device_type',
        'session_id',
        'referrer_url',
        'browser_language',
        'timezone',
        'page_started_at',
        'page_submitted_at',
        'page_duration_seconds',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'academic_snapshot' => 'array',
        'university_snapshot' => 'array',
        'survey_context' => 'array',
        'page_number' => 'integer',
        'created_at' => 'datetime',
        'page_started_at' => 'datetime',
        'page_submitted_at' => 'datetime',
        'page_duration_seconds' => 'integer',
    ];

    /**
     * Get the survey participation this snapshot belongs to.
     */
    public function participation(): BelongsTo
    {
        return $this->belongsTo(QsSurveyParticipation::class, 'qs_survey_participation_id');
    }

    /**
     * Get the academic this snapshot belongs to.
     */
    public function academic(): BelongsTo
    {
        return $this->belongsTo(Academic::class);
    }

    /**
     * Get all university votes for this snapshot.
     */
    public function universityVotes(): HasMany
    {
        return $this->hasMany(SurveyUniversityVote::class);
    }

    /**
     * Get all displayed universities for this snapshot.
     */
    public function displayedUniversities(): HasMany
    {
        return $this->hasMany(SurveyDisplayedUniversity::class);
    }

    /**
     * Get all social responses for this snapshot.
     */
    public function socialResponses(): HasMany
    {
        return $this->hasMany(SurveySocialResponse::class);
    }

    /**
     * Scope: Filter by snapshot type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('snapshot_type', $type);
    }

    /**
     * Scope: Filter by page number.
     */
    public function scopeForPage($query, int $page)
    {
        return $query->where('page_number', $page);
    }

    /**
     * Scope: Get voting page snapshots.
     */
    public function scopeVotingPages($query)
    {
        return $query->where('snapshot_type', 'voting_page');
    }

    /**
     * Scope: Get social engagement snapshots.
     */
    public function scopeSocialEngagement($query)
    {
        return $query->where('snapshot_type', 'social_engagement');
    }

    /**
     * Get the user who submitted this snapshot.
     */
    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id');
    }
}

