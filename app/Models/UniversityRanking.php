<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UniversityRanking extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'university_id',
        'ranking_provider_id',
        'year',
        'world_ranking',
        'regional_ranking',
        'overall_score',
        'metrics_data',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'year' => 'integer',
        'world_ranking' => 'integer',
        'regional_ranking' => 'integer',
        'overall_score' => 'decimal:2',
        'metrics_data' => 'array',
    ];

    /**
     * Get the university that owns the ranking.
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * Get the ranking provider.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(RankingProvider::class, 'ranking_provider_id');
    }

    /**
     * Scope a query to filter by year.
     */
    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }

    /**
     * Scope a query to filter by provider.
     */
    public function scopeByProvider($query, $providerId)
    {
        return $query->where('ranking_provider_id', $providerId);
    }

    /**
     * Scope a query to order by year descending.
     */
    public function scopeLatestFirst($query)
    {
        return $query->orderBy('year', 'desc');
    }

    /**
     * Scope a query to get rankings within a year range.
     */
    public function scopeYearRange($query, $startYear, $endYear)
    {
        return $query->whereBetween('year', [$startYear, $endYear]);
    }

    /**
     * Get a specific metric value from metrics_data.
     */
    public function getMetric($fieldName)
    {
        if (!$this->metrics_data || !is_array($this->metrics_data)) {
            return null;
        }

        return $this->metrics_data[$fieldName] ?? null;
    }

    /**
     * Check if this ranking has any data beyond just marking as ranked.
     */
    public function hasRankingData()
    {
        return $this->year !== null || 
               $this->world_ranking !== null || 
               $this->regional_ranking !== null || 
               $this->overall_score !== null || 
               $this->metrics_data !== null;
    }

    /**
     * Validation rules for ranking data.
     */
    public static function validationRules($universityId = null, $providerId = null, $existingId = null, $isPlaceholder = false)
    {
        $baseRules = [
            'ranking_provider_id' => 'required|exists:ranking_providers,id',
            'world_ranking' => 'nullable|integer|min:1',
            'regional_ranking' => 'nullable|integer|min:1',
            'overall_score' => 'nullable|numeric|min:0|max:100',
            'metrics_data' => 'nullable|array',
            'notes' => 'nullable|string|max:1000',
        ];

        // For placeholder mode, year is optional and no uniqueness constraint
        if ($isPlaceholder) {
            $baseRules['year'] = 'nullable|integer|min:1900|max:' . (date('Y') + 1);
        } else {
            // For full ranking mode, year is required and unique per provider
            $uniqueRule = 'unique:university_rankings,year';
            
            if ($universityId && $providerId) {
                $uniqueRule .= ',' . ($existingId ?? 'NULL') . ',id,university_id,' . $universityId . ',ranking_provider_id,' . $providerId;
            }

            $baseRules['year'] = ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1), $uniqueRule];
        }

        return $baseRules;
    }
}

