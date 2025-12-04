<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\University;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AcademicGeneratorService
{
    /**
     * Generate a realistic academic profile based on university context.
     */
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

    public function generate(University $university, ?string $subjectArea = null, ?string $seniority = null, ?string $specificModel = null): array
    {
        // Check if API key is configured first
        $apiKey = AppSetting::getValue('openrouter_api_key');
        
        if (!$apiKey) {
            throw new \Exception('OpenRouter API key not configured. Please go to Settings → API Settings and add your OpenRouter API key.');
        }

        // Use specific model if provided and valid, otherwise auto-select
        $enabledModelIds = AppSetting::getEnabledModelIds();
        
        if ($specificModel && in_array($specificModel, $enabledModelIds)) {
            // User selected a specific model that is enabled
            $modelId = $specificModel;
            Log::info('AI Generation - Using user-selected model', [
                'selected_model' => $modelId,
            ]);
        } else {
            // Auto-select the best available model
            $modelId = $this->selectValidModel($enabledModelIds);
            
            Log::info('AI Generation - Auto-selected model', [
                'enabled_model_ids' => $enabledModelIds,
                'selected_model' => $modelId,
                'user_requested' => $specificModel,
            ]);
        }
        
        if (!$modelId) {
            throw new \Exception('No valid AI models enabled. Please go to Settings → API Settings and enable a real model like "anthropic/claude-3.5-sonnet" or "openai/gpt-4o". Current models: ' . json_encode($enabledModelIds));
        }

        // Build the prompt with full context
        $prompt = $this->buildPrompt($university, $subjectArea, $seniority);
        
        // Store for later retrieval
        $this->lastPrompt = $prompt;
        $this->lastModelId = $modelId;

        // Call OpenRouter API
        $response = $this->callOpenRouter($apiKey, $modelId, $prompt);

        // Parse and validate the response
        return $this->parseResponse($response);
    }

    /**
     * Get the last prompt used for generation.
     */
    public function getLastPrompt(): ?string
    {
        return $this->lastPrompt;
    }

    /**
     * Get the last model ID used for generation.
     */
    public function getLastModelId(): ?string
    {
        return $this->lastModelId;
    }

    /**
     * Select a valid model from the enabled models list.
     * Prioritizes models that match known valid patterns.
     */
    protected function selectValidModel(array $enabledModelIds): ?string
    {
        if (empty($enabledModelIds)) {
            return null;
        }

        // Model preferences for academic generation (in order of preference)
        $preferredModels = [
            'anthropic/claude-sonnet-4',  // Latest Claude Sonnet 4.x
            'anthropic/claude-3.5-sonnet',
            'anthropic/claude-3-sonnet', 
            'anthropic/claude-opus-4',    // Latest Claude Opus 4.x
            'anthropic/claude-3-opus',
            'openai/gpt-4o',
            'openai/gpt-4-turbo',
            'google/gemini-1.5-pro',
            'google/gemini-pro',
            'meta-llama/llama-3.1-70b',
            'deepseek/deepseek-chat',
            'perplexity/sonar',           // Perplexity models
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

        // Log warning about invalid models
        Log::warning('No valid models found among enabled models', [
            'enabled_models' => $enabledModelIds,
            'valid_patterns' => self::VALID_MODEL_PATTERNS,
        ]);

        return null;
    }

    /**
     * Build a comprehensive prompt with university context and generation rules.
     */
    protected function buildPrompt(University $university, ?string $subjectArea, ?string $seniority): string
    {
        $options = config('academic_options');
        
        // Determine seniority parameters
        $seniorityParams = $this->getSeniorityParameters($seniority);
        
        // Get region based on university country code
        $countryCode = $university->country ?? 'SG';
        $regionData = $this->getRegionFromCountry($countryCode);
        
        // Build subject context
        $subjectContext = $subjectArea 
            ? "The academic should specialize in the '{$subjectArea}' broad subject category."
            : "Choose an appropriate subject area based on the university's strengths and typical academic profiles.";

        // Get valid options as strings for the prompt (pre-encode for HEREDOC)
        $jobClassificationsJson = json_encode(array_keys($options['job_classifications'] ?? []));
        $broadSubjectsJson = json_encode(array_keys($options['broad_subject_categories'] ?? []));
        $specificSubjectsByCategoryJson = json_encode($options['specific_subjects_by_category'] ?? []);
        $subSpecializationsJson = json_encode($options['subject_sub_specializations'] ?? []);
        $gendersJson = json_encode(array_keys($options['genders'] ?? []));
        $titlesJson = json_encode(array_keys($options['titles'] ?? []));

        // Helper function to convert potential arrays/JSON to string
        $arrayToString = function($value, $default = '') {
            if (is_null($value) || $value === '') {
                return $default;
            }
            if (is_array($value)) {
                return implode(', ', $value);
            }
            if (is_string($value)) {
                if (str_starts_with(trim($value), '[') || str_starts_with(trim($value), '{')) {
                    $decoded = json_decode($value, true);
                    if (is_array($decoded)) {
                        return implode(', ', $decoded);
                    }
                }
                return $value;
            }
            return (string) $value;
        };

        // Handle fields that might be arrays or JSON strings
        $subjectStrengths = $arrayToString($university->subject_strengths, 'General academic programs');

        // Safely get values, converting nulls to appropriate defaults
        $universityName = $university->name ?? 'Unknown University';
        $universityCountryCode = $university->country ?? 'SG';  // Country code like 'SG', 'US', etc.
        $universityCountryName = config('academic_options.countries')[$universityCountryCode] ?? $universityCountryCode;
        $universityCity = $university->city ?? 'Unknown';
        $qsRanking = $university->qs_world_ranking ?? 'Unranked';
        $academicRepScore = $university->academic_reputation_score ?? 'N/A';
        $researchOutput = $university->research_output ?? 'medium';
        $totalFaculty = $university->total_faculty ?? 'Unknown';
        
        // Get country codes list for the prompt
        $countryCodes = config('academic_options.countries') ?? [];
        $countryCodesJson = json_encode($countryCodes);

        $prompt = <<<PROMPT
You are an expert at generating realistic academic profiles for university faculty members. Generate a SINGLE realistic academic profile for a faculty member at the following university.

## University Context
- **University Name**: {$universityName}
- **Country**: {$universityCountryName} (Code: {$universityCountryCode})
- **City**: {$universityCity}
- **QS World Ranking**: {$qsRanking}
- **Academic Reputation Score**: {$academicRepScore}
- **Research Output Level**: {$researchOutput}
- **Total Faculty**: {$totalFaculty}
- **Subject Strengths**: {$subjectStrengths}

## Generation Requirements

{$subjectContext}

### Seniority Level: {$seniorityParams['level']}
- Years in Academia: {$seniorityParams['years_min']}-{$seniorityParams['years_max']} years
- Publications Count: {$seniorityParams['publications_min']}-{$seniorityParams['publications_max']}
- H-Index: {$seniorityParams['h_index_min']}-{$seniorityParams['h_index_max']}
- Job Classifications appropriate: {$seniorityParams['job_classifications']}

### Regional Knowledge
Based on the university location ({$universityCountryName}):
- regional_knowledge_main: "{$regionData['main']}"
- regional_knowledge_sub: "{$regionData['sub']}"

## CRITICAL Rules for Realism

1. **Name**: Generate a culturally appropriate name for someone from {$universityCountryName}. The name should sound authentic and natural for this country/culture.

2. **Title**: Must match gender and seniority:
   - Junior academics: "mr", "ms", "mrs", "dr"
   - Senior academics: "dr", "prof"

3. **Subject Consistency**: 
   - broad_subject_categories must be an array with 1-2 items
   - specific_subject_1 MUST be from the selected broad category
   - specific_subject_2 (if provided) must also align with selected categories
   - subject_sub_specializations must match the specific subjects

4. **Department**: Must logically match the subject area (e.g., Computer Science → "School of Computing" or "Department of Computer Science")

5. **Job Title**: Should be a realistic title matching job_classification (e.g., "Associate Professor of Economics", "Senior Lecturer in Mathematics")

6. **Research Metrics**: Higher-ranked universities (top 100) should have academics with higher metrics. Universities ranked 500+ should have more modest metrics.

## Valid Options (USE ONLY THESE EXACT VALUES)

**job_classifications**: {$jobClassificationsJson}

**broad_subject_categories**: {$broadSubjectsJson}

**specific_subjects_by_category**: {$specificSubjectsByCategoryJson}

**subject_sub_specializations** (only for certain subjects): {$subSpecializationsJson}

**genders**: {$gendersJson}

**titles**: {$titlesJson}

## Output Format

Return ONLY a valid JSON object with these exact fields (no markdown, no explanation):

{
  "given_name": "string",
  "family_name": "string", 
  "title": "string (MUST be one of: mr, ms, mrs, dr, prof)",
  "gender": "string (MUST be one of: male, female, other, prefer_not_to_say)",
  "country": "{$universityCountryCode}",
  "job_classification": "string (from job_classifications list)",
  "academic_rank": "string (MUST be one of: assistant_professor, associate_professor, full_professor, lecturer, senior_lecturer, researcher, postdoc, other)",
  "job_title": "string (descriptive title like 'Associate Professor of Computer Science')",
  "department": "string (realistic department name like 'Department of Computer Science')",
  "years_in_academia": number,
  "regional_knowledge_main": "{$regionData['main']}",
  "regional_knowledge_sub": "{$regionData['sub']}",
  "broad_subject_categories": ["string (1-2 items from broad_subject_categories list)"],
  "specific_subject_1": "string (from specific_subjects)",
  "specific_subject_2": "string or null",
  "subject_sub_specializations": {} or {"subject_key": ["specialization1", "specialization2"]},
  "specialized_in": "string (specific research focus, 1-2 sentences)",
  "research": boolean,
  "teaching": boolean,
  "administration": boolean,
  "publications_count": number,
  "h_index": number,
  "preferred_language": "English"
}

CRITICAL: 
- country MUST be the 2-letter code "{$universityCountryCode}" not the full country name
- title, gender, academic_rank MUST be exact lowercase keys from the lists above
- broad_subject_categories items MUST be exact keys like "engineering_technology", "arts_humanities", etc.

Generate the profile now:
PROMPT;

        return $prompt;
    }

    /**
     * Get seniority parameters based on level.
     */
    protected function getSeniorityParameters(?string $seniority): array
    {
        $params = [
            'junior' => [
                'level' => 'Junior (Early Career)',
                'years_min' => 3,
                'years_max' => 8,
                'publications_min' => 5,
                'publications_max' => 30,
                'h_index_min' => 3,
                'h_index_max' => 12,
                'job_classifications' => 'assistant_professor, lecturer, research_assistant, teaching_assistant, postdoctoral_researcher',
            ],
            'mid' => [
                'level' => 'Mid-Career',
                'years_min' => 8,
                'years_max' => 18,
                'publications_min' => 30,
                'publications_max' => 80,
                'h_index_min' => 12,
                'h_index_max' => 25,
                'job_classifications' => 'associate_professor, senior_lecturer, head_of_department, research_specialist',
            ],
            'senior' => [
                'level' => 'Senior (Established)',
                'years_min' => 18,
                'years_max' => 35,
                'publications_min' => 80,
                'publications_max' => 250,
                'h_index_min' => 25,
                'h_index_max' => 60,
                'job_classifications' => 'professor_associate_professor, president_vice_chancellor, vice_president_deputy_vc, senior_administrator, emeritus_professor',
            ],
        ];

        // If no seniority specified, return mid-career as default with wider ranges
        if (!$seniority || !isset($params[$seniority])) {
            return [
                'level' => 'Any (AI will choose appropriate level)',
                'years_min' => 3,
                'years_max' => 35,
                'publications_min' => 5,
                'publications_max' => 200,
                'h_index_min' => 3,
                'h_index_max' => 50,
                'job_classifications' => 'Any appropriate classification',
            ];
        }

        return $params[$seniority];
    }

    /**
     * Map country code to regional knowledge values.
     */
    protected function getRegionFromCountry(string $countryCode): array
    {
        $regionMap = [
            // Americas
            'US' => ['main' => 'americas', 'sub' => 'usa_east_coast_mid_states'],
            'CA' => ['main' => 'americas', 'sub' => 'canada'],
            'MX' => ['main' => 'americas', 'sub' => 'latin_central_america'],
            'BR' => ['main' => 'americas', 'sub' => 'latin_central_america'],
            'AR' => ['main' => 'americas', 'sub' => 'latin_central_america'],
            'CL' => ['main' => 'americas', 'sub' => 'latin_central_america'],
            
            // Europe
            'GB' => ['main' => 'europe_middle_east_africa', 'sub' => 'uk_ireland'],
            'IE' => ['main' => 'europe_middle_east_africa', 'sub' => 'uk_ireland'],
            'FR' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'DE' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'IT' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'ES' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'NL' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'BE' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'SE' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'NO' => ['main' => 'europe_middle_east_africa', 'sub' => 'other_europe'],
            'DK' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'FI' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'CH' => ['main' => 'europe_middle_east_africa', 'sub' => 'other_europe'],
            'AT' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'PL' => ['main' => 'europe_middle_east_africa', 'sub' => 'eu_excluding_uk_ireland'],
            'RU' => ['main' => 'europe_middle_east_africa', 'sub' => 'other_europe'],
            'TR' => ['main' => 'europe_middle_east_africa', 'sub' => 'other_europe'],
            
            // Middle East & Africa
            'AE' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            'SA' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            'IL' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            'EG' => ['main' => 'europe_middle_east_africa', 'sub' => 'africa'],
            'ZA' => ['main' => 'europe_middle_east_africa', 'sub' => 'africa'],
            'QA' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            'KW' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            'BH' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            'OM' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            'JO' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            'LB' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            'IR' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            'IQ' => ['main' => 'europe_middle_east_africa', 'sub' => 'middle_east'],
            
            // Asia Pacific
            'CN' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'JP' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'KR' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'SG' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'HK' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'TW' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'MY' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'TH' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'ID' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'PH' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'VN' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'IN' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'PK' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'BD' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'LK' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            'NP' => ['main' => 'asia_australia_new_zealand', 'sub' => 'asia'],
            
            // Australia & New Zealand
            'AU' => ['main' => 'asia_australia_new_zealand', 'sub' => 'australia_new_zealand'],
            'NZ' => ['main' => 'asia_australia_new_zealand', 'sub' => 'australia_new_zealand'],
        ];

        return $regionMap[$countryCode] ?? ['main' => 'all_regions', 'sub' => ''];
    }

    /**
     * Call OpenRouter API with the prompt.
     */
    protected function callOpenRouter(string $apiKey, string $modelId, string $prompt): string
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'HTTP-Referer' => config('app.url'),
            'X-Title' => 'SS Data - Academic Generator',
            'Content-Type' => 'application/json',
        ])->timeout(60)->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => $modelId,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an expert academic profile generator. You generate realistic faculty profiles for universities. Always respond with valid JSON only, no markdown formatting or explanations.',
                ],
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
            'temperature' => 0.8, // Some creativity for variety
            'max_tokens' => 1500,
        ]);

        if (!$response->successful()) {
            $error = $response->json('error.message') ?? 'Unknown API error';
            Log::error('OpenRouter API Error', [
                'status' => $response->status(),
                'error' => $error,
                'model' => $modelId,
            ]);
            throw new \Exception('AI service error: ' . $error);
        }

        $content = $response->json('choices.0.message.content');
        
        if (!$content) {
            // Log the full response for debugging
            Log::error('OpenRouter Empty Response', [
                'model' => $modelId,
                'response_body' => $response->body(),
                'response_json' => $response->json(),
            ]);
            throw new \Exception('Empty response from AI service. Check if the model "' . $modelId . '" is valid and your API key has access to it.');
        }

        return $content;
    }

    /**
     * Parse and validate the AI response.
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
            Log::error('Failed to parse AI response', [
                'error' => json_last_error_msg(),
                'response' => substr($response, 0, 500),
            ]);
            throw new \Exception('Failed to parse AI response. Please try again.');
        }

        // Validate required fields
        $requiredFields = [
            'given_name', 'family_name', 'title', 'gender', 'country',
            'job_classification', 'job_title', 'department', 'years_in_academia',
            'broad_subject_categories', 'specific_subject_1',
        ];

        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || (is_string($data[$field]) && empty(trim($data[$field])))) {
                Log::warning('Missing required field in AI response', ['field' => $field]);
                throw new \Exception("AI response missing required field: {$field}. Please try again.");
            }
        }

        // Ensure broad_subject_categories is an array
        if (!is_array($data['broad_subject_categories'])) {
            $data['broad_subject_categories'] = [$data['broad_subject_categories']];
        }

        // Ensure subject_sub_specializations is an array/object
        if (!isset($data['subject_sub_specializations']) || !is_array($data['subject_sub_specializations'])) {
            $data['subject_sub_specializations'] = [];
        }

        // Set defaults for optional fields
        $data['specific_subject_2'] = $data['specific_subject_2'] ?? null;
        $data['research'] = $data['research'] ?? true;
        $data['teaching'] = $data['teaching'] ?? true;
        $data['administration'] = $data['administration'] ?? false;
        $data['publications_count'] = (int) ($data['publications_count'] ?? 20);
        $data['h_index'] = (int) ($data['h_index'] ?? 10);
        $data['years_in_academia'] = (int) ($data['years_in_academia'] ?? 10);
        $data['specialized_in'] = $data['specialized_in'] ?? '';
        $data['academic_rank'] = $data['academic_rank'] ?? 'associate_professor';
        $data['preferred_language'] = $data['preferred_language'] ?? 'English';
        $data['regional_knowledge_main'] = $data['regional_knowledge_main'] ?? 'all_regions';
        $data['regional_knowledge_sub'] = $data['regional_knowledge_sub'] ?? '';

        // Log the generated data for debugging
        Log::info('AI Generated Profile Data', [
            'given_name' => $data['given_name'],
            'title' => $data['title'],
            'gender' => $data['gender'],
            'country' => $data['country'],
            'job_classification' => $data['job_classification'],
            'academic_rank' => $data['academic_rank'],
            'regional_knowledge_main' => $data['regional_knowledge_main'],
            'broad_subject_categories' => $data['broad_subject_categories'],
        ]);

        return $data;
    }
}

