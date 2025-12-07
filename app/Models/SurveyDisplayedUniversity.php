<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyDisplayedUniversity extends Model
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
        'survey_response_snapshot_id',
        'university_id',
        'university_name',
        'university_country',
        'display_type',
        'display_position',
        'is_spotlight',
        'was_voted',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'display_position' => 'integer',
        'is_spotlight' => 'boolean',
        'was_voted' => 'boolean',
        'created_at' => 'datetime',
    ];

    /**
     * Get the snapshot this displayed university belongs to.
     */
    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(SurveyResponseSnapshot::class, 'survey_response_snapshot_id');
    }

    /**
     * Get the university.
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * Scope: Filter by display type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('display_type', $type);
    }

    /**
     * Scope: Get domestic universities.
     */
    public function scopeDomestic($query)
    {
        return $query->where('display_type', 'domestic');
    }

    /**
     * Scope: Get international universities.
     */
    public function scopeInternational($query)
    {
        return $query->where('display_type', 'international');
    }

    /**
     * Scope: Get spotlight universities.
     */
    public function scopeSpotlight($query)
    {
        return $query->where('is_spotlight', true);
    }

    /**
     * Scope: Get universities that were voted for.
     */
    public function scopeVoted($query)
    {
        return $query->where('was_voted', true);
    }

    /**
     * Scope: Get universities that were NOT voted for.
     */
    public function scopeNotVoted($query)
    {
        return $query->where('was_voted', false);
    }
}

