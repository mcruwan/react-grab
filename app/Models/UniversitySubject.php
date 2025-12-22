<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UniversitySubject extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'university_subjects';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'university_id',
        'subject_id',
        'strength',
        'source',
        'confidence',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'confidence' => 'decimal:2',
        'university_id' => 'integer',
        'subject_id' => 'integer',
    ];

    /**
     * Valid strength values.
     */
    public const STRENGTHS = ['strong', 'moderate', 'weak'];

    /**
     * Valid source values.
     */
    public const SOURCES = ['ai_suggested', 'manual', 'parsed', 'qs_import'];

    /**
     * Get the university this tag belongs to.
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * Get the subject this tag refers to.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Scope: Filter by strong strength only.
     */
    public function scopeStrong($query)
    {
        return $query->where('strength', 'strong');
    }

    /**
     * Scope: Filter by moderate strength or higher.
     */
    public function scopeModerateOrHigher($query)
    {
        return $query->whereIn('strength', ['strong', 'moderate']);
    }

    /**
     * Scope: Filter by subject ID.
     */
    public function scopeBySubjectId($query, int $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    /**
     * Scope: Filter by subject slug.
     */
    public function scopeBySubjectSlug($query, string $slug)
    {
        return $query->whereHas('subject', function ($q) use ($slug) {
            $q->where('slug', $slug);
        });
    }

    /**
     * Scope: Filter by source.
     */
    public function scopeBySource($query, string $source)
    {
        return $query->where('source', $source);
    }

    /**
     * Scope: Filter AI-suggested tags.
     */
    public function scopeAiSuggested($query)
    {
        return $query->where('source', 'ai_suggested');
    }

    /**
     * Scope: Filter manually added tags.
     */
    public function scopeManual($query)
    {
        return $query->where('source', 'manual');
    }

    /**
     * Scope: Order by confidence descending.
     */
    public function scopeOrderByConfidence($query)
    {
        return $query->orderByDesc('confidence');
    }

    /**
     * Scope: Order by strength (strong first, then moderate, then weak).
     */
    public function scopeOrderByStrength($query)
    {
        return $query->orderByRaw("FIELD(strength, 'strong', 'moderate', 'weak')");
    }

    /**
     * Get the strength badge color class.
     */
    public function getStrengthBadgeClassAttribute(): string
    {
        return match ($this->strength) {
            'strong' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
            'moderate' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
            'weak' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
        };
    }

    /**
     * Get the source badge color class.
     */
    public function getSourceBadgeClassAttribute(): string
    {
        return match ($this->source) {
            'ai_suggested' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300',
            'manual' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
            'parsed' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300',
            'qs_import' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
        };
    }
}
