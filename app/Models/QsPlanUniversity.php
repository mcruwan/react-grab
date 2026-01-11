<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QsPlanUniversity extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    /**
     * Source options for university addition.
     */
    public const SOURCE_PREVIOUS_YEAR = 'previous_year';
    public const SOURCE_PRESELECTED = 'preselected';
    public const SOURCE_SEARCH_ADDED = 'search_added';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'qs_plan_id',
        'qs_plan_country_id',
        'university_id',
        'notes',
        'is_preselected',
        'source',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_preselected' => 'boolean',
    ];

    /**
     * Get available source options.
     */
    public static function getSourceOptions(): array
    {
        return [
            self::SOURCE_PREVIOUS_YEAR => 'Previous Year Survey',
            self::SOURCE_PRESELECTED => 'Preselected',
            self::SOURCE_SEARCH_ADDED => 'Added from Search',
        ];
    }

    /**
     * Get the human-readable source label.
     */
    public function getSourceLabelAttribute(): string
    {
        return self::getSourceOptions()[$this->source] ?? $this->source;
    }

    /**
     * Get the plan this university belongs to.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(QsPlan::class, 'qs_plan_id');
    }

    /**
     * Get the plan country this university belongs to.
     */
    public function planCountry(): BelongsTo
    {
        return $this->belongsTo(QsPlanCountry::class, 'qs_plan_country_id');
    }

    /**
     * Get the actual university.
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * Check if this university is already in a QS Survey for the plan year.
     */
    public function isInSurvey(): bool
    {
        $plan = $this->plan;

        if ($plan->type === 'academic') {
            return QsSurveyParticipation::query()
                ->whereHas('qsSurvey', fn($q) => $q->where('year', $plan->year)->where('type', 'academic'))
                ->whereHasMorph('participant', [Academic::class], function ($q) {
                    $q->where('university_id', $this->university_id);
                })
                ->exists();
        }

        return false;
    }

    /**
     * Get count of academics from this university in surveys for the plan year.
     */
    public function getAcademicsInSurveyCountAttribute(): int
    {
        $plan = $this->plan;

        if ($plan->type !== 'academic') {
            return 0;
        }

        return QsSurveyParticipation::query()
            ->whereHas('qsSurvey', fn($q) => $q->where('year', $plan->year)->where('type', 'academic'))
            ->whereHasMorph('participant', [Academic::class], function ($q) {
                $q->where('university_id', $this->university_id);
            })
            ->count();
    }

    /**
     * Get count of academics from this university in the database.
     */
    public function getAcademicsInDatabaseCountAttribute(): int
    {
        return Academic::where('university_id', $this->university_id)->count();
    }

    /**
     * Get the latest QS ranking for this university.
     */
    public function getQsRankingAttribute(): ?int
    {
        $ranking = $this->university?->getLatestRanking('qs');
        return $ranking?->world_ranking;
    }
}
