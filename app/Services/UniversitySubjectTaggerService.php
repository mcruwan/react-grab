<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\Subject;
use App\Models\SubjectCategory;
use App\Models\University;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UniversitySubjectTaggerService
{
    /**
     * Known valid OpenRouter model patterns for fallback.
     */
    private const VALID_MODEL_PATTERNS = [
        'anthropic/claude',
        'openai/gpt-4',
        'openai/gpt-3.5',
        'openai/o1',
        'google/gemini',
        'meta-llama/llama',
        'mistralai/',
        'deepseek/',
        'perplexity/',
    ];

    /**
     * Store the last used prompt for debugging/viewing purposes.
     */
    protected ?string $lastPrompt = null;
    protected ?string $lastModelId = null;

    /**
     * Suggest subjects for a university using AI.
     *
     * @param University $university The university to analyze
     * @param string|null $modelId Specific AI model to use
     * @return array Array of suggested subjects with confidence scores
     */
    public function suggestSubjects(University $university, ?string $modelId = null): array
    {
        // Check if API key is configured
        $apiKey = AppSetting::getValue('openrouter_api_key');
        
        if (!$apiKey) {
            throw new \Exception('OpenRouter API key not configured. Please go to Settings → API Settings and add your OpenRouter API key.');
        }

        // Use specific model if provided and valid, otherwise auto-select
        $enabledModelIds = AppSetting::getEnabledModelIds();
        
        if ($modelId && in_array($modelId, $enabledModelIds)) {
            $selectedModel = $modelId;
        } else {
            $selectedModel = $this->selectValidModel($enabledModelIds);
        }
        
        if (!$selectedModel) {
            throw new \Exception('No valid AI models enabled. Please go to Settings → API Settings and enable an AI model.');
        }

        // Build the prompt
        $prompt = $this->buildPrompt($university);
        
        // Store for later retrieval
        $this->lastPrompt = $prompt;
        $this->lastModelId = $selectedModel;

        Log::info('University Subject Tagging - Starting AI suggestion', [
            'university_id' => $university->id,
            'university_name' => $university->name,
            'model' => $selectedModel,
        ]);

        // Call OpenRouter API
        $response = $this->callOpenRouter($apiKey, $selectedModel, $prompt);

        // Parse and validate the response
        $suggestions = $this->parseResponse($response);

        Log::info('University Subject Tagging - AI suggestions received', [
            'university_id' => $university->id,
            'suggestion_count' => count($suggestions),
        ]);

        return $suggestions;
    }

    /**
     * Tag a university with specified subjects.
     *
     * @param University $university
     * @param array $subjectData Array of ['subject_id' => id, 'strength' => 'strong'|'moderate'|'weak', 'confidence' => float]
     * @param string $source Source of the tagging (ai_suggested, manual, parsed, qs_import)
     * @return int Number of tags added
     */
    public function tagUniversity(University $university, array $subjectData, string $source = 'manual'): int
    {
        $tagsAdded = 0;

        DB::transaction(function () use ($university, $subjectData, $source, &$tagsAdded) {
            foreach ($subjectData as $data) {
                $subjectId = $data['subject_id'] ?? $data['id'] ?? null;
                if (!$subjectId) {
                    continue;
                }

                $strength = $data['strength'] ?? 'strong';
                $confidence = $data['confidence'] ?? null;

                // Use updateOrCreate to handle duplicates gracefully
                $university->subjects()->syncWithoutDetaching([
                    $subjectId => [
                        'strength' => $strength,
                        'source' => $source,
                        'confidence' => $confidence,
                        'updated_at' => now(),
                    ]
                ]);

                $tagsAdded++;
            }
        });

        Log::info('University Subject Tagging - Tags applied', [
            'university_id' => $university->id,
            'tags_added' => $tagsAdded,
            'source' => $source,
        ]);

        return $tagsAdded;
    }

    /**
     * Batch tag multiple universities using AI.
     *
     * @param Collection $universities Collection of University models
     * @param string|null $modelId Specific AI model to use
     * @param callable|null $progressCallback Callback for progress updates
     * @return array Results with success/error counts
     */
    public function batchTagUniversities(Collection $universities, ?string $modelId = null, ?callable $progressCallback = null): array
    {
        $results = [
            'total' => $universities->count(),
            'success' => 0,
            'failed' => 0,
            'skipped' => 0,
            'errors' => [],
        ];

        foreach ($universities as $index => $university) {
            try {
                // Skip if already tagged (optional - could be configurable)
                if ($university->subjects()->count() > 0) {
                    $results['skipped']++;
                    if ($progressCallback) {
                        $progressCallback($index + 1, $results['total'], $university->name, 'skipped');
                    }
                    continue;
                }

                // Get AI suggestions
                $suggestions = $this->suggestSubjects($university, $modelId);

                if (!empty($suggestions)) {
                    // Apply the suggestions
                    $this->tagUniversity($university, $suggestions, 'ai_suggested');
                    $results['success']++;
                } else {
                    $results['failed']++;
                    $results['errors'][] = [
                        'university_id' => $university->id,
                        'name' => $university->name,
                        'error' => 'No subjects suggested by AI',
                    ];
                }

                if ($progressCallback) {
                    $progressCallback($index + 1, $results['total'], $university->name, 'success');
                }

                // Small delay to avoid rate limiting
                usleep(500000); // 0.5 seconds

            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = [
                    'university_id' => $university->id,
                    'name' => $university->name,
                    'error' => $e->getMessage(),
                ];

                Log::error('University Subject Tagging - Batch tag error', [
                    'university_id' => $university->id,
                    'error' => $e->getMessage(),
                ]);

                if ($progressCallback) {
                    $progressCallback($index + 1, $results['total'], $university->name, 'error');
                }
            }
        }

        return $results;
    }

    /**
     * Parse existing subject_strengths text field and suggest matching subjects.
     *
     * @param University $university
     * @return array Array of matched subjects with confidence
     */
    public function parseExistingStrengths(University $university): array
    {
        if (empty($university->subject_strengths)) {
            return [];
        }

        $strengthsText = strtolower($university->subject_strengths);
        $matches = [];

        // Get all active subjects
        $subjects = Subject::where('is_active', true)->get();

        foreach ($subjects as $subject) {
            $subjectName = strtolower($subject->name);
            $subjectSlug = strtolower($subject->slug);

            // Check if subject name or slug appears in the strengths text
            if (
                str_contains($strengthsText, $subjectName) ||
                str_contains($strengthsText, str_replace('_', ' ', $subjectSlug))
            ) {
                $matches[] = [
                    'subject_id' => $subject->id,
                    'slug' => $subject->slug,
                    'name' => $subject->name,
                    'strength' => 'strong',
                    'confidence' => 0.8, // Lower confidence since it's text parsing
                ];
            }
        }

        Log::info('University Subject Tagging - Parsed existing strengths', [
            'university_id' => $university->id,
            'original_text' => $university->subject_strengths,
            'matches_found' => count($matches),
        ]);

        return $matches;
    }

    /**
     * Get the last prompt used for debugging.
     */
    public function getLastPrompt(): ?string
    {
        return $this->lastPrompt;
    }

    /**
     * Get the last model ID used.
     */
    public function getLastModelId(): ?string
    {
        return $this->lastModelId;
    }

    /**
     * Build the AI prompt for subject suggestion.
     */
    protected function buildPrompt(University $university): string
    {
        // Get all valid subject slugs for validation
        $subjectsByCategory = SubjectCategory::where('is_active', true)
            ->with(['subjects' => function ($q) {
                $q->where('is_active', true)->orderBy('name');
            }])
            ->orderBy('name')
            ->get();

        $subjectListJson = [];
        foreach ($subjectsByCategory as $category) {
            $subjectListJson[$category->name] = $category->subjects->pluck('name', 'slug')->toArray();
        }
        $subjectListFormatted = json_encode($subjectListJson, JSON_PRETTY_PRINT);

        // Build university context
        $context = [
            'Name' => $university->name,
            'Country' => $university->country ?? 'Unknown',
            'City' => $university->city ?? 'Unknown',
            'Type' => $university->type ?? 'Unknown',
            'Research Output' => $university->research_output ?? 'Unknown',
            'Existing Subject Strengths' => $university->subject_strengths ?? 'Not specified',
            'Description' => $university->description ?? 'Not available',
            'Total Students' => $university->total_students ?? 'Unknown',
            'Total Faculty' => $university->total_faculty ?? 'Unknown',
        ];

        // Get latest ranking if available
        $latestRanking = $university->getLatestRanking('qs');
        if ($latestRanking) {
            $context['QS World Ranking'] = $latestRanking->world_ranking ?? 'Unranked';
        }

        $contextFormatted = '';
        foreach ($context as $key => $value) {
            $contextFormatted .= "- **{$key}**: {$value}\n";
        }

        $prompt = <<<PROMPT
You are an expert in higher education and university rankings. Your task is to analyze a university and suggest which academic subjects/disciplines this university is likely strong in.

## University Information

{$contextFormatted}

## Available Subjects (organized by category)

{$subjectListFormatted}

## Instructions

Based on the university's name, location, type, research output, and any existing subject strengths information, suggest which subjects from the list above this university is likely to be strong in.

Consider:
1. The university's name often indicates specializations (e.g., "Technical University" suggests engineering/technology)
2. The country/region may indicate certain academic traditions
3. Research output level suggests the breadth of strong programs
4. Any existing subject_strengths text provides direct hints
5. Well-known universities have widely documented strengths

## Output Format

Return ONLY a valid JSON array with suggested subjects. Each entry should have:
- "slug": The exact subject slug from the list above
- "name": The subject name
- "strength": "strong", "moderate", or "weak"
- "confidence": A number from 0.0 to 1.0 indicating your confidence

Example output:
```json
[
    {"slug": "computer_science", "name": "Computer Science", "strength": "strong", "confidence": 0.95},
    {"slug": "electrical_engineering", "name": "Electrical Engineering", "strength": "strong", "confidence": 0.85},
    {"slug": "mathematics", "name": "Mathematics", "strength": "moderate", "confidence": 0.70}
]
```

IMPORTANT:
- Only suggest subjects you are reasonably confident about (confidence >= 0.6)
- Use ONLY slugs that appear in the subjects list above
- Suggest 3-10 subjects typically
- Return ONLY the JSON array, no other text or markdown formatting
- If you cannot determine any subjects with confidence, return an empty array: []

Analyze the university and provide your suggestions:
PROMPT;

        return $prompt;
    }

    /**
     * Parse the AI response and validate against known subjects.
     */
    protected function parseResponse(string $response): array
    {
        // Clean up the response - remove markdown code blocks if present
        $cleaned = $response;
        $cleaned = preg_replace('/^```json\s*/i', '', $cleaned);
        $cleaned = preg_replace('/^```\s*/i', '', $cleaned);
        $cleaned = preg_replace('/\s*```$/i', '', $cleaned);
        $cleaned = trim($cleaned);

        // Try to parse JSON
        $data = json_decode($cleaned, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('University Subject Tagging - Failed to parse AI response', [
                'error' => json_last_error_msg(),
                'response' => substr($response, 0, 500),
            ]);
            throw new \Exception('Failed to parse AI response. Please try again.');
        }

        if (!is_array($data)) {
            return [];
        }

        // Get valid subject slugs
        $validSlugs = Subject::where('is_active', true)->pluck('id', 'slug')->toArray();

        // Validate and enrich suggestions
        $validSuggestions = [];
        foreach ($data as $suggestion) {
            $slug = $suggestion['slug'] ?? null;
            
            if (!$slug || !isset($validSlugs[$slug])) {
                Log::warning('University Subject Tagging - Invalid subject slug in AI response', [
                    'slug' => $slug,
                ]);
                continue;
            }

            // Skip low confidence suggestions
            $confidence = (float) ($suggestion['confidence'] ?? 0.5);
            if ($confidence < 0.5) {
                continue;
            }

            $validSuggestions[] = [
                'subject_id' => $validSlugs[$slug],
                'slug' => $slug,
                'name' => $suggestion['name'] ?? $slug,
                'strength' => in_array($suggestion['strength'] ?? 'strong', ['strong', 'moderate', 'weak']) 
                    ? $suggestion['strength'] 
                    : 'strong',
                'confidence' => min(1.0, max(0.0, $confidence)),
            ];
        }

        return $validSuggestions;
    }

    /**
     * Call OpenRouter API with the prompt.
     */
    protected function callOpenRouter(string $apiKey, string $modelId, string $prompt): string
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'HTTP-Referer' => config('app.url'),
            'X-Title' => 'SS Data - University Subject Tagger',
            'Content-Type' => 'application/json',
        ])->timeout(60)->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => $modelId,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an expert in higher education and university academic programs. You analyze universities and suggest their likely subject strengths. Always respond with valid JSON only, no markdown formatting or explanations.',
                ],
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
            'temperature' => 0.3, // Lower temperature for more consistent results
            'max_tokens' => 1500,
        ]);

        if (!$response->successful()) {
            $error = $response->json('error.message') ?? 'Unknown API error';
            Log::error('University Subject Tagging - OpenRouter API Error', [
                'status' => $response->status(),
                'error' => $error,
                'model' => $modelId,
            ]);
            throw new \Exception('AI service error: ' . $error);
        }

        $content = $response->json('choices.0.message.content');
        
        if (!$content) {
            Log::error('University Subject Tagging - Empty API Response', [
                'model' => $modelId,
                'response_body' => $response->body(),
            ]);
            throw new \Exception('Empty response from AI service.');
        }

        return $content;
    }

    /**
     * Select a valid model from the enabled models list.
     */
    protected function selectValidModel(array $enabledModelIds): ?string
    {
        if (empty($enabledModelIds)) {
            return null;
        }

        // Model preferences (in order)
        $preferredModels = [
            'anthropic/claude-sonnet-4',
            'anthropic/claude-3.5-sonnet',
            'anthropic/claude-3-sonnet',
            'anthropic/claude-opus-4',
            'anthropic/claude-3-opus',
            'openai/gpt-4o',
            'openai/gpt-4-turbo',
            'google/gemini-1.5-pro',
            'google/gemini-pro',
            'meta-llama/llama-3.1-70b',
            'deepseek/deepseek-chat',
        ];

        // First, try to find a preferred model
        foreach ($preferredModels as $preferred) {
            foreach ($enabledModelIds as $modelId) {
                if (stripos($modelId, $preferred) !== false || $modelId === $preferred) {
                    return $modelId;
                }
            }
        }

        // Second, check if any enabled model matches valid patterns
        foreach ($enabledModelIds as $modelId) {
            foreach (self::VALID_MODEL_PATTERNS as $pattern) {
                if (stripos($modelId, $pattern) !== false) {
                    return $modelId;
                }
            }
        }

        return null;
    }

    /**
     * Get tagging statistics.
     */
    public function getStatistics(): array
    {
        $totalUniversities = University::count();
        $taggedUniversities = University::has('subjects')->count();
        $untaggedUniversities = $totalUniversities - $taggedUniversities;

        $tagsBySource = DB::table('university_subjects')
            ->select('source', DB::raw('count(*) as count'))
            ->groupBy('source')
            ->pluck('count', 'source')
            ->toArray();

        $tagsByStrength = DB::table('university_subjects')
            ->select('strength', DB::raw('count(*) as count'))
            ->groupBy('strength')
            ->pluck('count', 'strength')
            ->toArray();

        $topSubjects = DB::table('university_subjects')
            ->join('subjects', 'university_subjects.subject_id', '=', 'subjects.id')
            ->select('subjects.name', DB::raw('count(*) as count'))
            ->groupBy('subjects.id', 'subjects.name')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return [
            'total_universities' => $totalUniversities,
            'tagged_universities' => $taggedUniversities,
            'untagged_universities' => $untaggedUniversities,
            'tagging_percentage' => $totalUniversities > 0 
                ? round(($taggedUniversities / $totalUniversities) * 100, 1) 
                : 0,
            'tags_by_source' => $tagsBySource,
            'tags_by_strength' => $tagsByStrength,
            'top_subjects' => $topSubjects,
        ];
    }
}
