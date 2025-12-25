<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\EmployerContact;

class SpotlightUniversity extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'qs_survey_id',
        'university_id',
        'target_exposures',
        'current_exposures',
        'participant_type',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'target_exposures' => 'integer',
        'current_exposures' => 'integer',
    ];

    /**
     * Get the survey this spotlight belongs to.
     */
    public function survey(): BelongsTo
    {
        return $this->belongsTo(QsSurvey::class, 'qs_survey_id');
    }

    /**
     * Get the university being spotlighted.
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * Get all exposure logs for this spotlight.
     */
    public function exposureLogs(): HasMany
    {
        return $this->hasMany(SpotlightExposureLog::class);
    }

    /**
     * Scope: Only active spotlights.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Only completed spotlights.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope: Only paused spotlights.
     */
    public function scopePaused($query)
    {
        return $query->where('status', 'paused');
    }

    /**
     * Scope: Filter by participant type.
     */
    public function scopeForParticipantType($query, string $type)
    {
        return $query->where('participant_type', $type);
    }

    /**
     * Scope: Filter for academics.
     */
    public function scopeForAcademics($query)
    {
        return $query->where('participant_type', Academic::class);
    }

    /**
     * Scope: Filter for employers.
     */
    public function scopeForEmployers($query)
    {
        return $query->where('participant_type', EmployerContact::class);
    }

    /**
     * Scope: Spotlights that haven't reached their quota.
     */
    public function scopeUnderQuota($query)
    {
        return $query->whereColumn('current_exposures', '<', 'target_exposures');
    }

    /**
     * Scope: Eligible for display (active and under quota).
     */
    public function scopeEligible($query)
    {
        return $query->active()->underQuota();
    }

    /**
     * Check if this spotlight has reached its quota.
     */
    public function hasReachedQuota(): bool
    {
        return $this->current_exposures >= $this->target_exposures;
    }

    /**
     * Get the remaining exposures needed.
     */
    public function getRemainingExposuresAttribute(): int
    {
        return max(0, $this->target_exposures - $this->current_exposures);
    }

    /**
     * Get the completion percentage.
     */
    public function getCompletionPercentageAttribute(): float
    {
        if ($this->target_exposures === 0) {
            return 100.0;
        }
        return round(($this->current_exposures / $this->target_exposures) * 100, 1);
    }

    /**
     * Get the daily exposure rate.
     */
    public function getDailyRateAttribute(): float
    {
        if ($this->current_exposures === 0) {
            return 0.0;
        }

        $firstExposure = $this->exposureLogs()->oldest('created_at')->first();
        if (!$firstExposure) {
            return 0.0;
        }

        $daysSinceStart = max(1, $firstExposure->created_at->diffInDays(now()));
        return round($this->current_exposures / $daysSinceStart, 1);
    }

    /**
     * Get the estimated completion date.
     */
    public function getEstimatedCompletionAttribute(): ?Carbon
    {
        if ($this->current_exposures === 0) {
            return null; // No data yet
        }

        $firstExposure = $this->exposureLogs()->oldest('created_at')->first();
        if (!$firstExposure) {
            return null;
        }

        $daysSinceStart = max(1, $firstExposure->created_at->diffInDays(now()));
        $dailyRate = $this->current_exposures / $daysSinceStart;

        if ($dailyRate <= 0) {
            return null;
        }

        $remaining = $this->target_exposures - $this->current_exposures;
        if ($remaining <= 0) {
            return now(); // Already complete
        }

        $daysToComplete = (int) ceil($remaining / $dailyRate);
        return now()->addDays($daysToComplete);
    }

    /**
     * Get exposures count for today.
     */
    public function getExposuresTodayAttribute(): int
    {
        return $this->exposureLogs()
            ->whereDate('created_at', today())
            ->count();
    }

    /**
     * Get domestic exposures count.
     */
    public function getDomesticExposuresAttribute(): int
    {
        return $this->exposureLogs()
            ->where('shown_as', 'domestic')
            ->count();
    }

    /**
     * Get international exposures count.
     */
    public function getInternationalExposuresAttribute(): int
    {
        return $this->exposureLogs()
            ->where('shown_as', 'international')
            ->count();
    }

    /**
     * Increment exposure count atomically and update status if needed.
     */
    public function incrementExposure(): void
    {
        $this->increment('current_exposures');
        
        // Refresh to get updated count
        $this->refresh();
        
        // Auto-complete if quota reached
        if ($this->hasReachedQuota() && $this->status !== 'completed') {
            $this->update(['status' => 'completed']);
        }
    }

    /**
     * Check if a participant has already seen this spotlight.
     */
    public function hasBeenSeenBy(Model $participant): bool
    {
        return $this->exposureLogs()
            ->where('participant_type', get_class($participant))
            ->where('participant_id', $participant->id)
            ->exists();
    }
}


