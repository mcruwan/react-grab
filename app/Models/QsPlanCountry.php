<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QsPlanCountry extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'qs_plan_id',
        'qs_plan_region_id',
        'country_code',
        'target_quota',
        'notes',
        'is_accepted',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'target_quota' => 'integer',
        'is_accepted' => 'boolean',
    ];

    /**
     * Get the plan this country belongs to.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(QsPlan::class, 'qs_plan_id');
    }

    /**
     * Get the region this country belongs to.
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(QsPlanRegion::class, 'qs_plan_region_id');
    }

    /**
     * Get all universities in this country for this plan.
     */
    public function universities(): HasMany
    {
        return $this->hasMany(QsPlanUniversity::class, 'qs_plan_country_id');
    }

    /**
     * Get the country name from the countries table.
     */
    public function getCountryNameAttribute(): string
    {
        $country = Country::where('code', $this->country_code)->first();
        return $country?->name ?? $this->country_code;
    }

    /**
     * Get count of universities added for this country.
     */
    public function getUniversityCountAttribute(): int
    {
        return $this->universities()->count();
    }

    /**
     * Calculate progress for this country.
     */
    public function calculateProgress(): int
    {
        $plan = $this->plan;
        $universityIds = $this->universities()->pluck('university_id')->toArray();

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
        return QsSurveyParticipation::query()
            ->whereHas('qsSurvey', fn($q) => $q->where('year', $plan->year)->where('type', 'employer'))
            ->whereHasMorph('participant', [EmployerContact::class], function ($q) {
                $q->whereHas('employer', function ($eq) {
                    $eq->where('country', $this->country_code);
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
     * Get available universities in this country that are not yet in the plan.
     */
    public function getAvailableUniversities()
    {
        $existingIds = $this->universities()->pluck('university_id')->toArray();

        return University::where('country', $this->country_code)
            ->whereNotIn('id', $existingIds)
            ->orderBy('name')
            ->get();
    }
}
