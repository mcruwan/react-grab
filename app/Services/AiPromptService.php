<?php

namespace App\Services;

use App\Models\AiPrompt;
use App\Models\AiPromptVersion;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class AiPromptService
{
    /**
     * Get a prompt by its key (cached).
     */
    public function get(string $key): ?AiPrompt
    {
        $cacheKey = "ai_prompt_{$key}";

        return Cache::remember($cacheKey, AiPrompt::CACHE_DURATION, function () use ($key) {
            return AiPrompt::where('key', $key)
                ->where('is_active', true)
                ->with('category')
                ->first();
        });
    }

    /**
     * Render a prompt with variables replaced.
     * 
     * @param string $key The prompt key
     * @param array $variables Associative array of variable values
     * @return array ['system' => string, 'user' => string]
     * @throws \Exception if prompt not found or validation fails
     */
    public function render(string $key, array $variables): array
    {
        $prompt = $this->get($key);

        if (!$prompt) {
            throw new \Exception("Prompt with key '{$key}' not found or is inactive.");
        }

        // Validate required variables
        $validation = $prompt->validateVariables($variables);
        if (!$validation['valid']) {
            throw new \Exception($validation['message']);
        }

        return $prompt->render($variables);
    }

    /**
     * Get the default model ID for a prompt.
     */
    public function getDefaultModelId(string $key): ?string
    {
        $prompt = $this->get($key);
        return $prompt ? $prompt->default_model_id : null;
    }

    /**
     * Create a new version of a prompt.
     */
    public function createVersion(AiPrompt $prompt, ?string $notes = null, ?int $userId = null): AiPromptVersion
    {
        // Get the next version number
        $latestVersion = $prompt->versions()->first();
        $versionNumber = $latestVersion ? $latestVersion->version_number + 1 : 1;

        // Get the user name
        $changedBy = null;
        if ($userId) {
            $user = \App\Models\User::find($userId);
            $changedBy = $user ? $user->name : null;
        } elseif (Auth::check()) {
            $changedBy = Auth::user()->name;
        }

        // Create the version
        return AiPromptVersion::create([
            'ai_prompt_id' => $prompt->id,
            'version_number' => $versionNumber,
            'default_model_id' => $prompt->default_model_id,
            'system_message' => $prompt->system_message,
            'user_prompt' => $prompt->user_prompt,
            'variables' => $prompt->variables,
            'changed_by' => $changedBy,
            'change_notes' => $notes,
        ]);
    }

    /**
     * Rollback a prompt to a previous version.
     */
    public function rollback(AiPrompt $prompt, int $versionId): void
    {
        $version = AiPromptVersion::where('id', $versionId)
            ->where('ai_prompt_id', $prompt->id)
            ->firstOrFail();

        // Create a version of the current state before rollback
        $this->createVersion($prompt, "Rollback to version {$version->version_number}");

        // Update the prompt with the version data
        $prompt->update([
            'default_model_id' => $version->default_model_id,
            'system_message' => $version->system_message,
            'user_prompt' => $version->user_prompt,
            'variables' => $version->variables,
        ]);

        // Cache is automatically cleared by the model's boot method
    }

    /**
     * Validate variables in prompt text.
     * Returns array of issues found.
     */
    public function validateVariables(string $promptText, array $definedVars): array
    {
        $issues = [];

        // Extract variables used in the prompt
        $usedVars = AiPrompt::extractVariablesFromText($promptText);
        $definedVarNames = array_map(fn($var) => $var['name'] ?? '', $definedVars);

        // Check for undefined variables (used but not defined)
        $undefinedVars = array_diff($usedVars, $definedVarNames);
        if (!empty($undefinedVars)) {
            $issues['undefined'] = $undefinedVars;
        }

        // Check for unused variables (defined but not used)
        $unusedVars = array_diff($definedVarNames, $usedVars);
        if (!empty($unusedVars)) {
            $issues['unused'] = $unusedVars;
        }

        return $issues;
    }

    /**
     * Clear cache for a prompt.
     */
    public function clearCache(string $key): void
    {
        Cache::forget("ai_prompt_{$key}");
    }

    /**
     * Clear all prompt caches.
     */
    public function clearAllCaches(): void
    {
        $prompts = AiPrompt::all();
        foreach ($prompts as $prompt) {
            $prompt->clearCache();
        }
    }

    /**
     * Get prompt metadata for API.
     */
    public function getPromptInfo(string $key): ?array
    {
        $prompt = $this->get($key);

        if (!$prompt) {
            return null;
        }

        return [
            'key' => $prompt->key,
            'name' => $prompt->name,
            'description' => $prompt->description,
            'default_model_id' => $prompt->default_model_id,
            'system_message' => $prompt->system_message,
            'user_prompt' => $prompt->user_prompt,
            'variables' => $prompt->variables,
            'usage_location' => $prompt->usage_location,
        ];
    }
}
