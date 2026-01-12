<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyActivityLog extends Model
{
    use HasFactory;

    /**
     * Indicates if the model should have updated_at timestamp.
     *
     * @var bool
     */
    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'qs_survey_id',
        'user_id',
        'participant_id',
        'action',
        'description',
        'metadata',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get the survey this log belongs to.
     */
    public function survey(): BelongsTo
    {
        return $this->belongsTo(QsSurvey::class, 'qs_survey_id');
    }

    /**
     * Get the user who performed the action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the participant (Academic) related to this action.
     */
    public function participant(): BelongsTo
    {
        return $this->belongsTo(Academic::class, 'participant_id');
    }

    /**
     * Get the action category for display purposes.
     *
     * @return string
     */
    public function getActionCategoryAttribute(): string
    {
        if (str_starts_with($this->action, 'survey_')) {
            return 'survey_management';
        }
        
        if (str_starts_with($this->action, 'participant')) {
            return 'participant_management';
        }
        
        if (str_contains($this->action, 'url')) {
            return 'url_management';
        }
        
        if (in_array($this->action, ['survey_started', 'survey_completed', 'ip_check_performed', 'ip_warning_shown'])) {
            return 'survey_execution';
        }
        
        if (str_contains($this->action, 'email') || str_contains($this->action, 'legacy')) {
            return 'email_legacy';
        }
        
        return 'other';
    }

    /**
     * Get the badge color based on action category.
     *
     * @return string
     */
    public function getBadgeColorAttribute(): string
    {
        return match($this->action_category) {
            'survey_management' => 'blue',
            'survey_execution' => 'green',
            'participant_management' => 'purple',
            'url_management' => 'orange',
            'email_legacy' => 'yellow',
            default => 'gray',
        };
    }

    /**
     * Scope to filter by survey.
     */
    public function scopeForSurvey($query, $surveyId)
    {
        return $query->where('qs_survey_id', $surveyId);
    }

    /**
     * Scope to filter by action.
     */
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope to filter by action category.
     */
    public function scopeByActionCategory($query, $category)
    {
        $patterns = match($category) {
            'survey_management' => ['survey_%'],
            'participant_management' => ['participant%'],
            'url_management' => ['%url%'],
            'survey_execution' => ['survey_started', 'survey_completed', 'ip_check_performed', 'ip_warning_shown'],
            'email_legacy' => ['%email%', '%legacy%'],
            default => [],
        };

        if (empty($patterns)) {
            return $query;
        }

        return $query->where(function ($q) use ($patterns) {
            foreach ($patterns as $pattern) {
                if (str_contains($pattern, '%')) {
                    $q->orWhere('action', 'like', $pattern);
                } else {
                    $q->orWhere('action', $pattern);
                }
            }
        });
    }

    /**
     * Scope to filter by user.
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeDateRange($query, $from = null, $to = null)
    {
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }
        
        return $query;
    }

    /**
     * Scope to search in description and metadata.
     */
    public function scopeSearch($query, $search)
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('description', 'like', "%{$search}%")
              ->orWhere('action', 'like', "%{$search}%")
              ->orWhereRaw("JSON_SEARCH(metadata, 'one', ?) IS NOT NULL", ["%{$search}%"]);
        });
    }
}










































