<?php

namespace App\Http\Controllers;

use App\Models\AiPrompt;
use App\Models\AiPromptCategory;
use App\Models\AppSetting;
use App\Services\AiPromptService;
use Illuminate\Http\Request;

class AiPromptController extends Controller
{
    protected $aiPromptService;

    public function __construct(AiPromptService $aiPromptService)
    {
        $this->aiPromptService = $aiPromptService;
    }

    /**
     * Display a listing of all prompts grouped by category.
     */
    public function index()
    {
        $categories = AiPromptCategory::with(['prompts' => function ($query) {
            $query->orderBy('name');
        }])
            ->ordered()
            ->get();

        $stats = [
            'total' => AiPrompt::count(),
            'active' => AiPrompt::where('is_active', true)->count(),
            'inactive' => AiPrompt::where('is_active', false)->count(),
        ];

        return view('settings.ai-prompts.index', compact('categories', 'stats'));
    }

    /**
     * Display the specified prompt.
     */
    public function show(AiPrompt $prompt)
    {
        $prompt->load('category', 'versions');

        return view('settings.ai-prompts.show', compact('prompt'));
    }

    /**
     * Show the form for editing the specified prompt.
     */
    public function edit(AiPrompt $prompt)
    {
        $prompt->load('category', 'versions');

        // Get enabled models from settings
        $enabledModels = AppSetting::getEnabledModels();

        return view('settings.ai-prompts.edit', compact('prompt', 'enabledModels'));
    }

    /**
     * Update the specified prompt.
     */
    public function update(Request $request, AiPrompt $prompt)
    {
        $validated = $request->validate([
            'default_model_id' => 'nullable|string',
            'system_message' => 'required|string',
            'user_prompt' => 'required|string',
            'variables' => 'nullable|array',
            'variables.*.name' => 'required|string',
            'variables.*.description' => 'nullable|string',
            'variables.*.required' => 'boolean',
            'change_notes' => 'nullable|string|max:1000',
        ]);

        // Create a version before updating
        $this->aiPromptService->createVersion($prompt, $validated['change_notes'] ?? 'Updated prompt');

        // Update the prompt
        $prompt->update([
            'default_model_id' => $validated['default_model_id'],
            'system_message' => $validated['system_message'],
            'user_prompt' => $validated['user_prompt'],
            'variables' => $validated['variables'] ?? [],
        ]);

        return redirect()
            ->route('settings.ai-prompts.show', $prompt)
            ->with('success', 'Prompt updated successfully!');
    }

    /**
     * Show version history for a prompt.
     */
    public function versions(AiPrompt $prompt)
    {
        $prompt->load('category', 'versions');

        return view('settings.ai-prompts.versions', compact('prompt'));
    }

    /**
     * Rollback a prompt to a previous version.
     */
    public function rollback(AiPrompt $prompt, $versionId)
    {
        try {
            $this->aiPromptService->rollback($prompt, $versionId);

            return redirect()
                ->route('settings.ai-prompts.show', $prompt)
                ->with('success', 'Prompt successfully rolled back to the selected version!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to rollback: ' . $e->getMessage());
        }
    }

    /**
     * Preview a prompt with sample variables (AJAX).
     */
    public function preview(Request $request)
    {
        $validated = $request->validate([
            'system_message' => 'required|string',
            'user_prompt' => 'required|string',
            'variables' => 'nullable|array',
        ]);

        $systemMessage = $validated['system_message'];
        $userPrompt = $validated['user_prompt'];
        $variables = $validated['variables'] ?? [];

        // Replace variables with sample values
        foreach ($variables as $var) {
            $name = $var['name'] ?? '';
            $sampleValue = '[' . $name . ']';
            $placeholder = '{' . $name . '}';

            $systemMessage = str_replace($placeholder, $sampleValue, $systemMessage);
            $userPrompt = str_replace($placeholder, $sampleValue, $userPrompt);
        }

        return response()->json([
            'success' => true,
            'system' => $systemMessage,
            'user' => $userPrompt,
        ]);
    }

    /**
     * Get prompt information for API (used by frontend).
     */
    public function info($key)
    {
        $promptInfo = $this->aiPromptService->getPromptInfo($key);

        if (!$promptInfo) {
            return response()->json([
                'success' => false,
                'message' => 'Prompt not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $promptInfo,
        ]);
    }
}
