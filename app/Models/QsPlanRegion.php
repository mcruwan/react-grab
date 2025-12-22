<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QsPlanRegion extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'qs_plan_id',
        'region_slug',
        'target_quota',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'target_quota' => 'integer',
    ];

    /**
     * Get the plan this region belongs to.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(QsPlan::class, 'qs_plan_id');
    }

    /**
     * Get all countries in this region.
     */
    public function countries(): HasMany
    {
        return $this->hasMany(QsPlanCountry::class, 'qs_plan_region_id');
    }

    /**
     * Get the human-readable region name.
     */
    public function getRegionNameAttribute(): string
    {
        $regions = config('qs_regions.regions', []);
        return $regions[$this->region_slug]['name'] ?? ucwords(str_replace('_', ' ', $this->region_slug));
    }

    /**
     * Get total country quotas for this region.
     */
    public function getTotalCountryQuotaAttribute(): int
    {
        return $this->countries()->sum('target_quota');
    }

    /**
     * Check if country quotas exceed region quota.
     */
    public function hasQuotaMismatch(): bool
    {
        return $this->total_country_quota > $this->target_quota;
    }

    /**
     * Calculate progress for this region.
     */
    public function calculateProgress(): int
    {
        $plan = $this->plan;
        $universityIds = $this->countries()
            ->with('universities')
            ->get()
            ->flatMap(fn($c) => $c->universities->pluck('university_id'))
            ->toArray();

        if (empty($universityIds)) {
            return 0;
        }

        if ($plan->type === 'academic') {
            return QsSurveyParticipation::query()
                ->whereHas('qsSurvey', fn($q) => $q->where('year', $plan->year)->where('type', 'academic'))
                ->whereHasMorph('participant', [Academic::class], function ($q) use ($universityIds) {
                    $q->whereIn('university_id', $universityIds);
                })
                ->count();
        }

        // For employer plans
        $countryCodes = $this->countries()->pluck('country_code')->toArray();

        return QsSurveyParticipation::query()
            ->whereHas('qsSurvey', fn($q) => $q->where('year', $plan->year)->where('type', 'employer'))
            ->whereHasMorph('participant', [EmployerContact::class], function ($q) use ($countryCodes) {
                $q->whereHas('employer', function ($eq) use ($countryCodes) {
                    $eq->whereIn('country', $countryCodes);
                });
            })
            ->count();
    }

    /**
     * Get progress percentage.
     */
    public function getProgressPercentageAttribute(): float
    {
        if ($this->target_quota === 0) {
            return 0;
        }

        $progress = $this->calculateProgress();
        return round(($progress / $this->target_quota) * 100, 1);
    }
}
