<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveySocialResponse extends Model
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
        'question_key',
        'response_value',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'response_value' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * Get the snapshot this response belongs to.
     */
    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(SurveyResponseSnapshot::class, 'survey_response_snapshot_id');
    }

    /**
     * Scope: Filter by question key.
     */
    public function scopeForQuestion($query, string $questionKey)
    {
        return $query->where('question_key', $questionKey);
    }

    /**
     * Scope: Filter by response value.
     */
    public function scopeWithValue($query, int $value)
    {
        return $query->where('response_value', $value);
    }

    /**
     * Scope: Get positive responses (4 or 5 - Agree or Strongly Agree).
     */
    public function scopePositive($query)
    {
        return $query->whereIn('response_value', [4, 5]);
    }

    /**
     * Scope: Get negative responses (1 or 2 - Disagree or Strongly Disagree).
     */
    public function scopeNegative($query)
    {
        return $query->whereIn('response_value', [1, 2]);
    }

    /**
     * Scope: Get neutral responses (3 - Neither agree nor disagree).
     */
    public function scopeNeutral($query)
    {
        return $query->where('response_value', 3);
    }
}

