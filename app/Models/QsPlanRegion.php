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

    /**
     * Get the gap between region target and sum of country quotas.
     * Positive = need more quota assigned, Negative = over-assigned
     */
    public function getQuotaGapAttribute(): int
    {
        return $this->target_quota - $this->total_country_quota;
    }

    /**
     * Check if country quotas are balanced (sum equals target).
     */
    public function isBalanced(): bool
    {
        return $this->quota_gap === 0;
    }

    /**
     * Get suggested quotas for all countries in this region.
     * Only provides suggestions when there's an imbalance (total != target).
     * Distributes the gap across countries intelligently.
     *
     * @return array<int, array{suggested: int, current: int, diff: int}>
     */
    public function getSuggestedQuotasAttribute(): array
    {
        $countries = $this->countries;
        $countryCount = $countries->count();
        
        if ($countryCount === 0) {
            return [];
        }
        
        $gap = $this->quota_gap;
        
        // If balanced, no suggestions needed - user has distributed as they want
        if ($gap === 0) {
            $suggestions = [];
            foreach ($countries as $country) {
                $suggestions[$country->id] = [
                    'suggested' => $country->target_quota,
                    'current' => $country->target_quota,
                    'diff' => 0,
                    'balanced' => true,
                ];
            }
            return $suggestions;
        }
        
        // There's an imbalance - suggest how to fix it
        // Strategy: Distribute the gap evenly, with remainder to first N countries
        $target = $this->target_quota;
        $baseQuota = intdiv($target, $countryCount);
        $remainder = $target % $countryCount;
        
        $suggestions = [];
        foreach ($countries as $index => $country) {
            $suggested = $baseQuota + ($index < $remainder ? 1 : 0);
            $suggestions[$country->id] = [
                'suggested' => $suggested,
                'current' => $country->target_quota,
                'diff' => $suggested - $country->target_quota,
                'balanced' => false,
            ];
        }
        
        return $suggestions;
    }

    /**
     * Check if suggestions should be shown (only when imbalanced).
     */
    public function hasSuggestionDifferences(): bool
    {
        // Only show suggestions when there's an actual imbalance
        return !$this->isBalanced();
    }

    /**
     * Get quota distribution data for Alpine.js
     */
    public function getQuotaDistributionData(): array
    {
        $countries = $this->countries->map(function ($country) {
            return [
                'id' => $country->id,
                'name' => $country->country_name,
                'code' => $country->country_code,
                'quota' => $country->target_quota,
                'isAccepted' => $country->is_accepted,
                'university_count' => $country->university_count,
                'total_universities_in_db' => University::where('country', $country->country_code)->count(),
                'notes' => $country->notes,
            ];
        })->values()->toArray();

        return [
            'regionId' => $this->id,
            'regionTarget' => $this->target_quota,
            'countries' => $countries,
            'totalQuota' => $this->total_country_quota,
            'gap' => $this->quota_gap,
            'isBalanced' => $this->isBalanced(),
        ];
    }
}
