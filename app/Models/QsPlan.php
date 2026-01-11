<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class QsPlan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'qs_survey_id',
        'name',
        'status',
        'description',
        'notes',
        'copied_from_id',
    ];

    /**
     * Get the survey this plan belongs to.
     */
    public function survey(): BelongsTo
    {
        return $this->belongsTo(QsSurvey::class, 'qs_survey_id');
    }

    /**
     * Get the plan this was copied from.
     */
    public function copiedFrom(): BelongsTo
    {
        return $this->belongsTo(QsPlan::class, 'copied_from_id');
    }

    /**
     * Get plans that were copied from this plan.
     */
    public function copies(): HasMany
    {
        return $this->hasMany(QsPlan::class, 'copied_from_id');
    }

    /**
     * Get all regions for this plan.
     */
    public function regions(): HasMany
    {
        return $this->hasMany(QsPlanRegion::class);
    }

    /**
     * Get all countries for this plan.
     */
    public function countries(): HasMany
    {
        return $this->hasMany(QsPlanCountry::class);
    }

    /**
     * Get all universities for this plan.
     */
    public function universities(): HasMany
    {
        return $this->hasMany(QsPlanUniversity::class);
    }

    /**
     * Get the year from the linked survey.
     */
    public function getYearAttribute(): ?int
    {
        return $this->survey?->year;
    }

    /**
     * Get the type from the linked survey.
     */
    public function getTypeAttribute(): ?string
    {
        return $this->survey?->type;
    }

    /**
     * Scope a query to only include academic plans.
     */
    public function scopeAcademic($query)
    {
        return $query->whereHas('survey', fn($q) => $q->where('type', 'academic'));
    }

    /**
     * Scope a query to only include employer plans.
     */
    public function scopeEmployer($query)
    {
        return $query->whereHas('survey', fn($q) => $q->where('type', 'employer'));
    }

    /**
     * Scope a query to only include active plans.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to filter by year (through survey).
     */
    public function scopeForYear($query, int $year)
    {
        return $query->whereHas('survey', fn($q) => $q->where('year', $year));
    }

    /**
     * Get the total target quota across all regions.
     */
    public function getTotalTargetQuotaAttribute(): int
    {
        return $this->regions()->sum('target_quota');
    }

    /**
     * Get the total country-level target quota.
     */
    public function getTotalCountryQuotaAttribute(): int
    {
        return $this->countries()->sum('target_quota');
    }

    /**
     * Calculate progress for this plan based on this survey's participations.
     * Returns count of participants from plan universities in this specific survey.
     */
    public function calculateProgress(): int
    {
        $survey = $this->survey;
        if (!$survey) {
            return 0;
        }

        $universityIds = $this->universities()->pluck('university_id')->toArray();

        if (empty($universityIds)) {
            return 0;
        }

        if ($survey->type === 'academic') {
            return QsSurveyParticipation::query()
                ->where('qs_survey_id', $survey->id)
                ->whereHasMorph('participant', [Academic::class], function ($q) use ($universityIds) {
                    $q->whereIn('university_id', $universityIds);
                })
                ->count();
        }

        // For employer plans, count employer contacts from plan countries
        $countryCodes = $this->countries()->pluck('country_code')->toArray();

        return QsSurveyParticipation::query()
            ->where('qs_survey_id', $survey->id)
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
        $target = $this->total_target_quota;
        if ($target === 0) {
            return 0;
        }

        $progress = $this->calculateProgress();
        return round(($progress / $target) * 100, 1);
    }

    /**
     * Get university IDs that are already in this specific survey.
     */
    public function getUniversitiesInSurveys(): array
    {
        $survey = $this->survey;
        if (!$survey || $survey->type !== 'academic') {
            return [];
        }

        return QsSurveyParticipation::query()
            ->where('qs_survey_id', $survey->id)
            ->whereHasMorph('participant', [Academic::class])
            ->with(['participant' => fn($q) => $q->select('id', 'university_id')])
            ->get()
            ->pluck('participant.university_id')
            ->filter()
            ->unique()
            ->values()
            ->toArray();
    }

    /**
     * Copy this plan to another survey.
     */
    public function copyToSurvey(QsSurvey $targetSurvey, ?string $newName = null): QsPlan
    {
        // Check if target survey already has a plan
        if ($targetSurvey->plan()->exists()) {
            throw new \Exception("The target survey already has a plan.");
        }

        return DB::transaction(function () use ($targetSurvey, $newName) {
            // Create new plan
            $newPlan = $this->replicate(['id', 'qs_survey_id', 'created_at', 'updated_at']);
            $newPlan->qs_survey_id = $targetSurvey->id;
            $newPlan->name = $newName ?? "{$this->name} (Copy)";
            $newPlan->status = 'draft';
            $newPlan->copied_from_id = $this->id;
            $newPlan->notes = "Copied from {$this->survey->name} ({$this->survey->year}) on " . now()->format('Y-m-d');
            $newPlan->save();

            // Copy regions
            $regionMapping = [];
            foreach ($this->regions as $region) {
                $newRegion = $region->replicate(['id', 'qs_plan_id', 'created_at', 'updated_at']);
                $newRegion->qs_plan_id = $newPlan->id;
                $newRegion->save();
                $regionMapping[$region->id] = $newRegion->id;
            }

            // Copy countries
            $countryMapping = [];
            foreach ($this->countries as $country) {
                $newCountry = $country->replicate(['id', 'qs_plan_id', 'qs_plan_region_id', 'created_at', 'updated_at']);
                $newCountry->qs_plan_id = $newPlan->id;
                $newCountry->qs_plan_region_id = $regionMapping[$country->qs_plan_region_id];
                $newCountry->save();
                $countryMapping[$country->id] = $newCountry->id;
            }

            // Copy universities - mark them as from previous year
            foreach ($this->universities as $university) {
                $newUniversity = $university->replicate(['id', 'qs_plan_id', 'qs_plan_country_id', 'created_at', 'updated_at']);
                $newUniversity->qs_plan_id = $newPlan->id;
                $newUniversity->qs_plan_country_id = $countryMapping[$university->qs_plan_country_id];
                $newUniversity->source = QsPlanUniversity::SOURCE_PREVIOUS_YEAR;
                $newUniversity->is_preselected = true;
                $newUniversity->save();
            }

            return $newPlan;
        });
    }

    /**
     * Get progress by region.
     */
    public function getProgressByRegion(): array
    {
        $survey = $this->survey;
        if (!$survey) {
            return [];
        }

        $result = [];

        foreach ($this->regions()->with('countries.universities')->get() as $region) {
            $universityIds = $region->countries->flatMap(fn($c) => $c->universities->pluck('university_id'))->toArray();

            $progress = 0;
            if (!empty($universityIds) && $survey->type === 'academic') {
                $progress = QsSurveyParticipation::query()
                    ->where('qs_survey_id', $survey->id)
                    ->whereHasMorph('participant', [Academic::class], function ($q) use ($universityIds) {
                        $q->whereIn('university_id', $universityIds);
                    })
                    ->count();
            }

            $result[$region->region_slug] = [
                'region' => $region,
                'target' => $region->target_quota,
                'progress' => $progress,
                'percentage' => $region->target_quota > 0 ? round(($progress / $region->target_quota) * 100, 1) : 0,
            ];
        }

        return $result;
    }
}
