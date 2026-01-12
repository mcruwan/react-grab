<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QsSurvey extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'type',
        'year',
        'start_date',
        'end_date',
        'status',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'year' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get all participations for this survey.
     */
    public function participations(): HasMany
    {
        return $this->hasMany(QsSurveyParticipation::class);
    }

    /**
     * Get the plan for this survey (one-to-one relationship).
     */
    public function plan(): HasOne
    {
        return $this->hasOne(QsPlan::class, 'qs_survey_id');
    }

    /**
     * Get spotlight universities for this survey.
     */
    public function spotlightUniversities(): HasMany
    {
        return $this->hasMany(SpotlightUniversity::class);
    }

    /**
     * Check if this survey has a plan.
     */
    public function hasPlan(): bool
    {
        return $this->plan()->exists();
    }

    /**
     * Get academic participations for this survey.
     */
    public function academicParticipations(): HasMany
    {
        return $this->hasMany(QsSurveyParticipation::class)
            ->where('participant_type', Academic::class);
    }

    /**
     * Scope a query to only include academic surveys.
     */
    public function scopeAcademic($query)
    {
        return $query->where('type', 'academic');
    }

    /**
     * Scope a query to only include employer surveys.
     */
    public function scopeEmployer($query)
    {
        return $query->where('type', 'employer');
    }

    /**
     * Scope a query to only include active surveys.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Check if the survey is currently active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get the completion rate for this survey.
     */
    public function getCompletionRateAttribute(): float
    {
        $total = $this->participations()->count();
        if ($total === 0) {
            return 0;
        }
        
        $completed = $this->participations()->where('status', 'completed')->count();
        return round(($completed / $total) * 100, 1);
    }
}

