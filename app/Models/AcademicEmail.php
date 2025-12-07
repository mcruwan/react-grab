<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicEmail extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'academic_id',
        'email',
        'status',
        'verified_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'verified_at' => 'datetime',
    ];

    /**
     * Get the academic that owns the email.
     */
    public function academic(): BelongsTo
    {
        return $this->belongsTo(Academic::class);
    }

    /**
     * Get all survey participations that used this email.
     */
    public function surveyParticipations(): HasMany
    {
        return $this->hasMany(QsSurveyParticipation::class);
    }

    /**
     * Scope a query to only include active emails.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include verified emails.
     */
    public function scopeVerified($query)
    {
        return $query->whereNotNull('verified_at');
    }

    /**
     * Check if the email is verified.
     */
    public function getIsVerifiedAttribute(): bool
    {
        return $this->verified_at !== null;
    }

    /**
     * Check if this is the primary email for the academic.
     */
    public function isPrimary(): bool
    {
        // An email is primary if it's active and verified, or just the first active email
        $primaryEmail = $this->academic->emails()
            ->where('status', 'active')
            ->whereNotNull('verified_at')
            ->first();
        
        if ($primaryEmail && $primaryEmail->id === $this->id) {
            return true;
        }

        // If no verified email, check if it's the first active email
        if (!$primaryEmail) {
            $firstActive = $this->academic->emails()
                ->where('status', 'active')
                ->first();
            
            return $firstActive && $firstActive->id === $this->id;
        }

        return false;
    }

    /**
     * Scope a query to only include primary emails.
     */
    public function scopePrimary($query)
    {
        return $query->where('status', 'active')
            ->whereNotNull('verified_at')
            ->orderBy('created_at', 'asc');
    }
}
