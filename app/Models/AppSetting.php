<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
    ];

    /**
     * Cache duration in seconds (1 hour).
     */
    const CACHE_DURATION = 3600;

    /**
     * Get a setting value by key.
     */
    public static function getValue(string $key, $default = null)
    {
        $cacheKey = "app_setting_{$key}";
        
        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            
            if (!$setting) {
                return $default;
            }

            return $setting->getDecodedValue();
        });
    }

    /**
     * Set a setting value.
     */
    public static function setValue(string $key, $value, array $attributes = []): self
    {
        $type = $attributes['type'] ?? 'string';
        
        // Pre-process value based on type
        $processedValue = $value;
        if ($type === 'json' && is_array($value)) {
            $processedValue = json_encode($value);
        } elseif ($type === 'encrypted' && !empty($value)) {
            $processedValue = Crypt::encryptString($value);
        } elseif ($type === 'boolean') {
            $processedValue = $value ? '1' : '0';
        }

        $setting = self::updateOrCreate(
            ['key' => $key],
            array_merge(['value' => $processedValue], $attributes)
        );

        // Clear cache
        Cache::forget("app_setting_{$key}");

        return $setting;
    }

    /**
     * Get decoded value based on type.
     */
    public function getDecodedValue()
    {
        if (empty($this->value)) {
            return null;
        }

        switch ($this->type) {
            case 'encrypted':
                try {
                    return Crypt::decryptString($this->value);
                } catch (\Exception $e) {
                    return null;
                }
            case 'boolean':
                return filter_var($this->value, FILTER_VALIDATE_BOOLEAN);
            case 'json':
                return json_decode($this->value, true);
            case 'integer':
                return (int) $this->value;
            default:
                return $this->value;
        }
    }

    /**
     * Set value attribute (simple passthrough - encoding is handled in setValue).
     */
    public function setValueAttribute($value)
    {
        $this->attributes['value'] = $value;
    }

    /**
     * Get all settings by group.
     */
    public static function getByGroup(string $group): array
    {
        return self::where('group', $group)->get()->mapWithKeys(function ($setting) {
            return [$setting->key => $setting->getDecodedValue()];
        })->toArray();
    }

    /**
     * Clear all settings cache.
     */
    public static function clearCache(): void
    {
        $settings = self::all();
        foreach ($settings as $setting) {
            Cache::forget("app_setting_{$setting->key}");
        }
    }

    /**
     * Check if OpenRouter API is configured.
     */
    public static function isOpenRouterConfigured(): bool
    {
        $apiKey = self::getValue('openrouter_api_key');
        return !empty($apiKey);
    }

    /**
     * Get enabled AI models (returns array of model objects).
     */
    public static function getEnabledModels(): array
    {
        return self::getValue('enabled_ai_models', []);
    }

    /**
     * Get enabled AI model IDs only.
     */
    public static function getEnabledModelIds(): array
    {
        $models = self::getEnabledModels();
        return array_map(function($model) {
            return is_array($model) ? ($model['id'] ?? $model) : $model;
        }, $models);
    }

    /**
     * Check if a specific model is enabled.
     */
    public static function isModelEnabled(string $modelId): bool
    {
        $enabledModelIds = self::getEnabledModelIds();
        return in_array($modelId, $enabledModelIds);
    }

    /**
     * Get the best available model for a given task type.
     * 
     * @param string $taskType One of: 'fast', 'balanced', 'capable'
     * @return string|null Model ID or null if none available
     */
    public static function getBestModelForTask(string $taskType = 'balanced'): ?string
    {
        $enabledModelIds = self::getEnabledModelIds();
        
        if (empty($enabledModelIds)) {
            return null;
        }

        // Model preferences by task type (in order of preference)
        // Using partial matching for flexibility with model versions
        $preferences = [
            'fast' => [
                'gemini-flash',
                'gpt-4o-mini',
                'claude-3-haiku',
                'claude-3.5-haiku',
                'mixtral',
                'llama',
            ],
            'balanced' => [
                'claude-3.5-sonnet',
                'claude-3-sonnet',
                'gpt-4o',
                'gemini-pro',
                'gemini-1.5-pro',
                'llama-3.1-70b',
            ],
            'capable' => [
                'claude-3-opus',
                'gpt-4-turbo',
                'gpt-4o',
                'claude-3.5-sonnet',
                'gemini-1.5-pro',
            ],
        ];

        $preferredPatterns = $preferences[$taskType] ?? $preferences['balanced'];

        // Find the first enabled model matching preferences
        foreach ($preferredPatterns as $pattern) {
            foreach ($enabledModelIds as $modelId) {
                if (stripos($modelId, $pattern) !== false) {
                    return $modelId;
                }
            }
        }

        // Fallback to the first enabled model
        return $enabledModelIds[0] ?? null;
    }

    /**
     * Get the OpenRouter API key.
     */
    public static function getOpenRouterApiKey(): ?string
    {
        return self::getValue('openrouter_api_key');
    }
}

