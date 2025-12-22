<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AiPrompt extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'key',
        'name',
        'description',
        'default_model_id',
        'usage_location',
        'system_message',
        'user_prompt',
        'variables',
        'is_active',
    ];

    protected $casts = [
        'variables' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Cache duration in seconds (1 hour).
     */
    const CACHE_DURATION = 3600;

    /**
     * Get the category for this prompt.
     */
    public function category()
    {
        return $this->belongsTo(AiPromptCategory::class, 'category_id');
    }

    /**
     * Get the versions for this prompt.
     */
    public function versions()
    {
        return $this->hasMany(AiPromptVersion::class, 'ai_prompt_id')->orderByDesc('version_number');
    }

    /**
     * Get the latest version for this prompt.
     */
    public function latestVersion()
    {
        return $this->hasOne(AiPromptVersion::class, 'ai_prompt_id')->latestOfMany('version_number');
    }

    /**
     * Scope to get only active prompts.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the cache key for this prompt.
     */
    public function getCacheKey(): string
    {
        return "ai_prompt_{$this->key}";
    }

    /**
     * Clear the cache for this prompt.
     */
    public function clearCache(): void
    {
        Cache::forget($this->getCacheKey());
    }

    /**
     * Get all variable names defined in this prompt.
     */
    public function getVariableNames(): array
    {
        if (!$this->variables) {
            return [];
        }

        return array_map(fn($var) => $var['name'] ?? '', $this->variables);
    }

    /**
     * Get required variable names.
     */
    public function getRequiredVariableNames(): array
    {
        if (!$this->variables) {
            return [];
        }

        return array_map(
            fn($var) => $var['name'] ?? '',
            array_filter($this->variables, fn($var) => ($var['required'] ?? false) === true)
        );
    }

    /**
     * Extract variables from prompt text.
     */
    public static function extractVariablesFromText(string $text): array
    {
        preg_match_all('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', $text, $matches);
        return array_unique($matches[1]);
    }

    /**
     * Check if all required variables are provided.
     */
    public function validateVariables(array $providedVariables): array
    {
        $required = $this->getRequiredVariableNames();
        $missing = array_diff($required, array_keys($providedVariables));

        if (!empty($missing)) {
            return [
                'valid' => false,
                'missing' => $missing,
                'message' => 'Missing required variables: ' . implode(', ', $missing),
            ];
        }

        return ['valid' => true];
    }

    /**
     * Render the prompt with variables replaced.
     */
    public function render(array $variables): array
    {
        $systemMessage = $this->system_message;
        $userPrompt = $this->user_prompt;

        foreach ($variables as $key => $value) {
            $placeholder = '{' . $key . '}';
            $systemMessage = str_replace($placeholder, $value, $systemMessage);
            $userPrompt = str_replace($placeholder, $value, $userPrompt);
        }

        return [
            'system' => $systemMessage,
            'user' => $userPrompt,
        ];
    }

    /**
     * Boot method to handle model events.
     */
    protected static function boot()
    {
        parent::boot();

        // Clear cache when prompt is updated or deleted
        static::updated(function ($prompt) {
            $prompt->clearCache();
        });

        static::deleted(function ($prompt) {
            $prompt->clearCache();
        });
    }
}
