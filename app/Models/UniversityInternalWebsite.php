<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UniversityInternalWebsite extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'university_id',
        'url',
        'label',
        'year',
        'is_default',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_default' => 'boolean',
        'year' => 'integer',
    ];

    /**
     * Get the university that owns this internal website.
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * Scope to get only the default website.
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope to order by year descending (most recent first).
     */
    public function scopeLatestYear($query)
    {
        return $query->orderByDesc('year')->orderByDesc('created_at');
    }

    /**
     * Set this website as the default and unset others for the same university.
     */
    public function setAsDefault(): bool
    {
        // Unset all other defaults for this university
        self::where('university_id', $this->university_id)
            ->where('id', '!=', $this->id)
            ->update(['is_default' => false]);

        // Set this one as default
        $this->is_default = true;
        return $this->save();
    }
}
