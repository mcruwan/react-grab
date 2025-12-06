<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RankingProvider extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'logo_url',
        'website_url',
        'metrics_config',
        'is_active',
        'display_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'metrics_config' => 'array',
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Get all rankings for this provider.
     */
    public function rankings(): HasMany
    {
        return $this->hasMany(UniversityRanking::class, 'ranking_provider_id');
    }

    /**
     * Scope a query to only include active providers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to order by display order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order')->orderBy('name');
    }

    /**
     * Get formatted metrics configuration with defaults.
     */
    public function getFormattedMetricsAttribute()
    {
        if (!$this->metrics_config) {
            return [];
        }

        return collect($this->metrics_config)->map(function ($metric) {
            return array_merge([
                'field_name' => '',
                'label' => '',
                'type' => 'number',
                'min' => 0,
                'max' => 100,
            ], $metric);
        })->toArray();
    }

    /**
     * Get the count of universities with rankings from this provider.
     */
    public function getUniversitiesCountAttribute()
    {
        return $this->rankings()->distinct('university_id')->count('university_id');
    }
}

