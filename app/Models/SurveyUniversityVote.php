<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyUniversityVote extends Model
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
        'university_city',
        'vote_category',
        'vote_type',
        'is_spotlight',
        'display_position',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_spotlight' => 'boolean',
        'display_position' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * Get the snapshot this vote belongs to.
     */
    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(SurveyResponseSnapshot::class, 'survey_response_snapshot_id');
    }

    /**
     * Get the university this vote is for (nullable if manually entered).
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * Scope: Filter by vote type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('vote_type', $type);
    }

    /**
     * Scope: Get domestic votes.
     */
    public function scopeDomestic($query)
    {
        return $query->where('vote_type', 'domestic');
    }

    /**
     * Scope: Get international votes.
     */
    public function scopeInternational($query)
    {
        return $query->where('vote_type', 'international');
    }

    /**
     * Scope: Get spotlight votes.
     */
    public function scopeSpotlight($query)
    {
        return $query->where('is_spotlight', true);
    }

    /**
     * Scope: Filter by vote category.
     */
    public function scopeCategory($query, string $category)
    {
        return $query->where('vote_category', $category);
    }

    /**
     * Scope: Get broad subject votes.
     */
    public function scopeBroadSubject($query)
    {
        return $query->where('vote_category', 'broad_subject');
    }

    /**
     * Scope: Get votes for a specific university.
     */
    public function scopeForUniversity($query, int $universityId)
    {
        return $query->where('university_id', $universityId);
    }
}

