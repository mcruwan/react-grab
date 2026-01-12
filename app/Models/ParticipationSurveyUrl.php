<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParticipationSurveyUrl extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'participation_survey_urls';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'qs_survey_participation_id',
        'url',
        'received_at',
        'status',
        'notes',
        'sequence',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'received_at' => 'date',
        'sequence' => 'integer',
    ];

    /**
     * Status options.
     */
    const STATUS_ACTIVE = 'active';
    const STATUS_BROKEN = 'broken';
    const STATUS_EXPIRED = 'expired';
    const STATUS_USED = 'used';

    /**
     * Get the participation that owns the URL.
     */
    public function participation(): BelongsTo
    {
        return $this->belongsTo(QsSurveyParticipation::class, 'qs_survey_participation_id');
    }

    /**
     * Scope to get only active URLs.
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope to get URLs ordered by sequence (latest first).
     */
    public function scopeLatestFirst($query)
    {
        return $query->orderBy('sequence', 'desc');
    }

    /**
     * Check if URL is active.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Check if URL is broken.
     */
    public function isBroken(): bool
    {
        return $this->status === self::STATUS_BROKEN;
    }

    /**
     * Mark URL as broken.
     */
    public function markAsBroken(): void
    {
        $this->update(['status' => self::STATUS_BROKEN]);
    }

    /**
     * Mark URL as used.
     */
    public function markAsUsed(): void
    {
        $this->update(['status' => self::STATUS_USED]);
    }

    /**
     * Get a truncated version of the URL for display.
     */
    public function getTruncatedUrlAttribute(): string
    {
        if (strlen($this->url) > 50) {
            return substr($this->url, 0, 47) . '...';
        }
        return $this->url;
    }

    /**
     * Get the status badge class for display.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            self::STATUS_ACTIVE => 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300',
            self::STATUS_BROKEN => 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300',
            self::STATUS_EXPIRED => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300',
            self::STATUS_USED => 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300',
            default => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300',
        };
    }
}












































