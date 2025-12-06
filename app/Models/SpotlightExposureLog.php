<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SpotlightExposureLog extends Model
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
        'spotlight_university_id',
        'participant_type',
        'participant_id',
        'shown_as',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Get the spotlight configuration this log belongs to.
     */
    public function spotlightUniversity(): BelongsTo
    {
        return $this->belongsTo(SpotlightUniversity::class);
    }

    /**
     * Get the participant (Academic or Employer) who saw the spotlight.
     */
    public function participant(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope: Filter by shown as domestic.
     */
    public function scopeDomestic($query)
    {
        return $query->where('shown_as', 'domestic');
    }

    /**
     * Scope: Filter by shown as international.
     */
    public function scopeInternational($query)
    {
        return $query->where('shown_as', 'international');
    }

    /**
     * Scope: Filter by participant type.
     */
    public function scopeForParticipantType($query, string $type)
    {
        return $query->where('participant_type', $type);
    }

    /**
     * Scope: Filter for today's exposures.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }
}


