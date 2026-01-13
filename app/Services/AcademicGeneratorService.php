<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\PersonName;
use App\Models\University;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AcademicGeneratorService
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
     * QS Survey optimization constants.
     * Based on QS methodology research - these factors affect vote weighting.
     */
    private const QS_OPTIMIZATION = [
        // Job classifications with highest vote weight in QS surveys
        'high_weight_jobs' => [
            'professor_associate_professor',
            'president_vice_chancellor', 
            'vice_president_deputy_vc',
            'senior_administrator',
            'emeritus_professor',
        ],
        // Minimum years for maximum QS vote weight
        'optimal_years_min' => 10,
        'optimal_years_max' => 35,
        // Research metrics thresholds for credibility
        'min_h_index' => 15,
        'min_publications' => 40,
    ];

    /**
     * Store the last used prompt for debugging/viewing purposes.
     */
    protected ?string $lastPrompt = null;
    protected ?string $lastModelId = null;

    /**
     * AI Prompt Service for database-managed prompts.
     */
    protected AiPromptService $aiPromptService;

    public function __construct(AiPromptService $aiPromptService)
    {
        $this->aiPromptService = $aiPromptService;
    }

    /**
     * Generate a realistic academic profile based on university context.
     * Optimized for QS survey vote weight maximization.
     * 
     * @param University $university The university to generate an academic for
     * @param string|null $subjectArea Broad subject category filter (deprecated, use $subjects instead)
     * @param string|null $seniority Seniority level (junior, mid, senior, qs_optimized)
     * @param string|null $specificModel Specific AI model to use
     * @param bool $useNameDatabase Whether to use names from the database instead of AI-generated
     * @param array $subjects Pre-determined subjects [subject_1, subject_2] - these are INPUT to AI, not generated
     * @return array Generated academic profile data
     */
    public function generate(University $university, ?string $subjectArea = null, ?string $seniority = null, ?string $specificModel = null, bool $useNameDatabase = false, array $subjects = []): array
    {
        // Check if API key is configured first
        $apiKey = AppSetting::getValue('openrouter_api_key');
        
        if (!$apiKey) {
            throw new \Exception('OpenRouter API key not configured. Please go to Settings → API Settings and add your OpenRouter API key.');
        }

        // Use specific model if provided and valid, otherwise get default from prompt or auto-select
        $enabledModelIds = AppSetting::getEnabledModelIds();
        
        if ($specificModel && in_array($specificModel, $enabledModelIds)) {
            // User selected a specific model that is enabled
            $modelId = $specificModel;
            Log::info('AI Generation - Using user-selected model', [
                'selected_model' => $modelId,
            ]);
        } else {
            // Try to get default model from prompt first
            $defaultModelId = $this->aiPromptService->getDefaultModelId('academic_profile_generate');
            
            if ($defaultModelId && in_array($defaultModelId, $enabledModelIds)) {
                $modelId = $defaultModelId;
                Log::info('AI Generation - Using prompt default model', [
                    'default_model' => $modelId,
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
        }
        
        if (!$modelId) {
            throw new \Exception('No valid AI models enabled. Please go to Settings → API Settings and enable a real model like "anthropic/claude-3.5-sonnet" or "openai/gpt-4o". Current models: ' . json_encode($enabledModelIds));
        }

        // Build variables for the prompt (now includes subjects as INPUT)
        $variables = $this->buildPromptVariables($university, $subjectArea, $seniority, $subjects);
        
        // Render the prompt using AiPromptService
        $renderedPrompt = $this->aiPromptService->render('academic_profile_generate', $variables);
        
        // Store for later retrieval (combine system + user for display)
        $systemMessage = $renderedPrompt['system_message'] ?? $renderedPrompt['system'] ?? '';
        $userPrompt = $renderedPrompt['user_prompt'] ?? $renderedPrompt['user'] ?? '';
        $this->lastPrompt = $systemMessage . "\n\n" . $userPrompt;
        $this->lastModelId = $modelId;

        // Call OpenRouter API
        $response = $this->callOpenRouter($apiKey, $modelId, $systemMessage, $userPrompt);

        // Parse and validate the response
        $data = $this->parseResponse($response);

        // Replace name with one from database if requested
        if ($useNameDatabase) {
            $data = $this->applyDatabaseName($data, $university->country);
        }

        return $data;
    }

    /**
     * Analyze profile completeness and identify missing fields.
     * 
     * @param \App\Models\Academic $academic The academic to analyze
     * @return array Analysis results with existing, missing, and all_fields
     */
    public function analyzeProfileCompleteness($academic): array
    {
        // Define all fillable fields by category
        $fieldCategories = [
            'Personal Information' => [
                'given_name' => 'Given Name',
                'family_name' => 'Family Name',
                'gender' => 'Gender',
                'country' => 'Country',
            ],
            'Professional Information' => [
                'department' => 'Department',
                'job_title' => 'Job Title',
                'job_classification' => 'Job Classification',
                'years_in_academia' => 'Years in Academia',
            ],
            'Regional Expertise' => [
                'regional_knowledge_main' => 'Main Regional Knowledge',
                'regional_knowledge_sub' => 'Sub-Regional Knowledge',
                'state_province' => 'State/Province (US/CN only)',
            ],
            'Subject Expertise' => [
                'education_level_focus' => 'Education Level Focus',
                'broad_subject_categories' => 'Broad Subject Categories',
                'specific_subject_1' => 'Specific Subject 1',
                'specific_subject_2' => 'Specific Subject 2',
                'subject_sub_specializations' => 'Subject Sub-Specializations',
            ],
            'Research & Teaching' => [
                'research' => 'Involved in Research',
                'teaching' => 'Involved in Teaching',
            ],
            'Social Engagement' => [
                'social_climate_impact' => 'Climate Change Impact',
                'social_disability_support' => 'Disability Support',
                'social_lgbt_equality' => 'LGBTQ+ Equality',
                'social_gender_equality' => 'Gender Equality',
                'social_ethical_conduct' => 'Ethical Research Conduct',
                'social_positive_impact' => 'Positive Social Impact',
            ],
            'Contact Preferences' => [
                'contact_pref_insights' => 'Receive QS Insights',
                'contact_pref_research' => 'Participate in Research',
                'contact_pref_future_surveys' => 'Future Survey Invitations',
            ],
            'Optional Survey Sections' => [
                'optional_section_online_learning' => 'Online Learning Section',
                'optional_section_student_flow' => 'Student Flow Section',
                'optional_section_student_experience' => 'Student Experience Section',
            ],
            'Academic Identity' => [
                'orcid_id' => 'ORCID iD',
            ],
            'Status & Metadata' => [
                'status' => 'Status',
                'source_recruitment_method' => 'Recruitment Source',
                'consent_status' => 'Consent Status',
                'notes' => 'Notes',
            ],
        ];

        $existing = [];
        $missing = [];
        $allFields = [];

        foreach ($fieldCategories as $category => $fields) {
            $allFields[$category] = [];
            $existing[$category] = [];
            $missing[$category] = [];

            foreach ($fields as $fieldKey => $fieldLabel) {
                $allFields[$category][$fieldKey] = $fieldLabel;
                
                // Check if field has value
                $value = $academic->$fieldKey;
                $hasValue = $this->fieldHasValue($value, $fieldKey);

                if ($hasValue) {
                    try {
                        $formattedValue = $this->formatFieldValue($value, $fieldKey);
                    } catch (\Exception $e) {
                        Log::warning('Error formatting field value', [
                            'field' => $fieldKey,
                            'value_type' => gettype($value),
                            'error' => $e->getMessage(),
                        ]);
                        $formattedValue = '[Unable to display]';
                    }
                    
                    $existing[$category][$fieldKey] = [
                        'label' => $fieldLabel,
                        'value' => $formattedValue,
                    ];
                } else {
                    $missing[$category][$fieldKey] = $fieldLabel;
                }
            }

            // Remove empty categories
            if (empty($existing[$category])) {
                unset($existing[$category]);
            }
            if (empty($missing[$category])) {
                unset($missing[$category]);
            }
        }

        return [
            'existing' => $existing,
            'missing' => $missing,
            'all_fields' => $allFields,
            'academic_name' => $academic->full_name,
            'university_name' => optional($academic->university)->name ?? 'No university assigned',
            'country' => $academic->country,
        ];
    }

    /**
     * Complete an existing academic profile by generating missing/selected fields.
     * 
     * @param \App\Models\Academic $academic The academic to complete
     * @param array $fieldsToGenerate Array of field names to generate
     * @param string|null $specificModel Specific AI model to use
     * @return array Generated field values
     */
    public function completeProfile($academic, array $fieldsToGenerate, ?string $specificModel = null): array
    {
        // Check if API key is configured first
        $apiKey = AppSetting::getValue('openrouter_api_key');
        
        if (!$apiKey) {
            throw new \Exception('OpenRouter API key not configured. Please go to Settings → API Settings and add your OpenRouter API key.');
        }

        // Use specific model if provided and valid, otherwise auto-select
        $enabledModelIds = AppSetting::getEnabledModelIds();
        
        if ($specificModel && in_array($specificModel, $enabledModelIds)) {
            $modelId = $specificModel;
            Log::info('AI Profile Completion - Using user-selected model', [
                'selected_model' => $modelId,
            ]);
        } else {
            $modelId = $this->selectValidModel($enabledModelIds);
            
            Log::info('AI Profile Completion - Auto-selected model', [
                'enabled_model_ids' => $enabledModelIds,
                'selected_model' => $modelId,
                'user_requested' => $specificModel,
            ]);
        }
        
        if (!$modelId) {
            throw new \Exception('No valid AI models enabled. Please go to Settings → API Settings and enable a model.');
        }

        // Build context-aware prompt using the database-stored prompt
        $promptData = $this->buildCompletionPromptFromDatabase($academic, $fieldsToGenerate);
        
        // Handle both array (from database render) and string (from fallback) formats
        if (is_array($promptData)) {
            $systemMessage = $promptData['system_message'] ?? $promptData['system'] ?? '';
            $userPrompt = $promptData['user_prompt'] ?? $promptData['user'] ?? '';
            $this->lastPrompt = $systemMessage . "\n\n" . $userPrompt;
        } else {
            // Legacy string format - use empty system message
            $systemMessage = '';
            $userPrompt = $promptData;
            $this->lastPrompt = $promptData;
        }
        
        $this->lastModelId = $modelId;

        // Call OpenRouter API
        $response = $this->callOpenRouter($apiKey, $modelId, $systemMessage, $userPrompt);

        // Parse and validate the response
        $data = $this->parseCompletionResponse($response, $fieldsToGenerate);

        return $data;
    }

    /**
     * Check if a field has a meaningful value.
     */
    protected function fieldHasValue($value, string $fieldKey): bool
    {
        if (is_null($value)) {
            return false;
        }

        if (is_string($value) && trim($value) === '') {
            return false;
        }

        if (is_array($value) && empty($value)) {
            return false;
        }

        // Special handling for boolean fields
        if (in_array($fieldKey, ['research', 'teaching', 'administration', 'other'])) {
            return true; // Boolean fields always have a value (true/false)
        }

        // Special handling for numeric fields - 0 is still a value
        // Social engagement fields use Likert scale (1-5), so 0 is not a valid value
        $numericFields = ['years_in_academia'];
        $likertFields = ['social_climate_impact', 'social_disability_support', 'social_lgbt_equality', 
                        'social_gender_equality', 'social_ethical_conduct', 'social_positive_impact'];
        
        if (in_array($fieldKey, $numericFields)) {
            return is_numeric($value);
        }
        
        if (in_array($fieldKey, $likertFields)) {
            return is_numeric($value) && $value > 0;
        }

        // For objects, check if they're not empty
        if (is_object($value)) {
            return !empty((array) $value);
        }

        return true;
    }

    /**
     * Format field value for display.
     */
    protected function formatFieldValue($value, string $fieldKey): string
    {
        if (is_null($value)) {
            return '';
        }

        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }

        // Handle arrays (including nested arrays/objects)
        if (is_array($value)) {
            // Flatten nested arrays recursively
            $flatValues = [];
            array_walk_recursive($value, function($item) use (&$flatValues) {
                if (!is_array($item) && !is_object($item)) {
                    $flatValues[] = $item;
                }
            });
            return implode(', ', array_filter($flatValues));
        }

        // Handle objects
        if (is_object($value)) {
            if (method_exists($value, '__toString')) {
                return (string) $value;
            }
            return json_encode($value) ?: '';
        }

        // Try to get human-readable label from options
        $options = academic_options();
        
        // Map field keys to their option keys
        $optionMap = [
            'gender' => 'genders',
            'country' => 'countries',
            'job_classification' => 'job_classifications',
            'regional_knowledge_main' => 'regional_knowledge_main',
            'regional_knowledge_sub' => 'regional_knowledge_sub',
            'education_level_focus' => 'education_levels',
            'status' => 'statuses',
            'consent_status' => 'consent_statuses',
        ];

        // Convert value to string before using as array key
        $stringValue = (string) $value;
        
        if (isset($optionMap[$fieldKey]) && isset($options[$optionMap[$fieldKey]][$stringValue])) {
            return $options[$optionMap[$fieldKey]][$stringValue];
        }

        return $stringValue;
    }

    /**
     * Build completion prompt using database-stored prompt template.
     * @return array|string Array from database template or string from fallback
     */
    protected function buildCompletionPromptFromDatabase($academic, array $fieldsToGenerate)
    {
        $options = academic_options();

        // Get existing data
        $existingData = [
            'Name' => $academic->full_name,
            'Given Name' => $academic->given_name,
            'Family Name' => $academic->family_name,
            'University' => optional($academic->university)->name ?? 'Not specified',
            'Country' => $academic->country ?? 'Not specified',
            'Gender' => $academic->gender ? $this->formatFieldValue($academic->gender, 'gender') : 'Not specified',
            'Department' => $academic->department ?? 'Not specified',
            'Job Title' => $academic->job_title ?? 'Not specified',
            'Job Classification' => $academic->job_classification ? $this->formatFieldValue($academic->job_classification, 'job_classification') : 'Not specified',
            'Years in Academia' => $academic->years_in_academia ?? 'Not specified',
        ];

        // Build existing data string
        $existingDataStr = '';
        foreach ($existingData as $label => $value) {
            $existingDataStr .= "- **{$label}**: {$value}\n";
        }

        // Add detailed university context if university is attached
        $universityContext = '';
        if ($academic->university && $academic->university_id) {
            $university = $academic->university;

            // Helper function to convert arrays/JSON to string
            $arrayToString = function($value, $default = 'Not specified') {
                if (is_null($value) || $value === '') return $default;
                if (is_array($value)) return implode(', ', $value);
                if (is_string($value)) {
                    if (str_starts_with(trim($value), '[') || str_starts_with(trim($value), '{')) {
                        $decoded = json_decode($value, true);
                        if (is_array($decoded)) return implode(', ', $decoded);
                    }
                    return $value;
                }
                return (string) $value;
            };

            $universityContext = "\n\n## UNIVERSITY CONTEXT (IMPORTANT FOR GENERATING RELEVANT FIELDS)\n\n";
            $universityContext .= "- **University Name**: {$university->name}\n";
            $universityContext .= "- **City**: " . ($university->city ?? 'Not specified') . "\n";
            $universityContext .= "- **Country**: " . ($university->country ?? $academic->country ?? 'Not specified') . "\n";
            $universityContext .= "- **QS World Ranking**: " . ($university->qs_world_ranking ?? 'Unranked') . "\n";
            $universityContext .= "- **Academic Reputation Score**: " . ($university->academic_reputation_score ?? 'N/A') . "\n";
            $universityContext .= "- **Research Output Level**: " . ($university->research_output ?? 'Not specified') . "\n";
            $universityContext .= "- **Total Faculty**: " . ($university->total_faculty ?? 'Not specified') . "\n";
            $universityContext .= "- **Subject Strengths**: " . $arrayToString($university->subject_strengths, 'Not specified') . "\n";
            $universityContext .= "\nWhen generating subjects, specializations, or research focus, align them with this university's context and strengths.\n";
        }

        // Prepare variables for the prompt template
        $variables = [
            'existing_data' => $existingDataStr,
            'university_context' => $universityContext,
            'fields_to_generate' => implode(', ', $fieldsToGenerate),
            'country_code' => $academic->country ?? 'SG',
            'job_classifications_json' => json_encode(array_keys($options['job_classifications'] ?? [])),
            'broad_subjects_json' => json_encode(array_keys($options['broad_subject_categories'] ?? [])),
            'specific_subjects_by_category_json' => json_encode($options['specific_subjects_by_category'] ?? []),
            'subject_sub_specializations_json' => json_encode($options['subject_sub_specializations'] ?? []),
            'genders_json' => json_encode(array_keys($options['genders'] ?? [])),
            'titles_json' => json_encode(array_keys($options['titles'] ?? [])),
            'academic_ranks_json' => json_encode(array_keys($options['academic_ranks'] ?? [])),
            'regional_knowledge_json' => json_encode(array_keys($options['regional_knowledge_main'] ?? [])),
            'social_engagement_json' => json_encode(array_keys($options['social_engagement'] ?? [])),
        ];

        // Render the prompt using the AiPromptService
        try {
            $rendered = $this->aiPromptService->render('academic_profile_complete', $variables);
            return $rendered;
        } catch (\Exception $e) {
            Log::error('Failed to render academic_profile_complete prompt, falling back to hardcoded prompt', [
                'error' => $e->getMessage(),
            ]);
            
            // Fallback to the old hardcoded method if prompt not found
            return $this->buildCompletionPrompt($academic, $fieldsToGenerate);
        }
    }

    /**
     * Build a context-aware prompt for profile completion (legacy hardcoded version - kept as fallback).
     */
    protected function buildCompletionPrompt($academic, array $fieldsToGenerate): string
    {
        $options = academic_options();
        
        // Get existing data
        $existingData = [
            'Name' => $academic->full_name,
            'Given Name' => $academic->given_name,
            'Family Name' => $academic->family_name,
            'University' => optional($academic->university)->name ?? 'Not specified',
            'Country' => $academic->country ?? 'Not specified',
            'Gender' => $academic->gender ? $this->formatFieldValue($academic->gender, 'gender') : 'Not specified',
            'Department' => $academic->department ?? 'Not specified',
            'Job Title' => $academic->job_title ?? 'Not specified',
            'Job Classification' => $academic->job_classification ? $this->formatFieldValue($academic->job_classification, 'job_classification') : 'Not specified',
            'Years in Academia' => $academic->years_in_academia ?? 'Not specified',
        ];

        // Add detailed university context if university is attached
        $universityContext = '';
        if ($academic->university && $academic->university_id) {
            $university = $academic->university;
            
            // Helper function to convert arrays/JSON to string
            $arrayToString = function($value, $default = 'Not specified') {
                if (is_null($value) || $value === '') return $default;
                if (is_array($value)) return implode(', ', $value);
                if (is_string($value)) {
                    if (str_starts_with(trim($value), '[') || str_starts_with(trim($value), '{')) {
                        $decoded = json_decode($value, true);
                        if (is_array($decoded)) return implode(', ', $decoded);
                    }
                    return $value;
                }
                return (string) $value;
            };
            
            $universityContext = "\n\n## UNIVERSITY CONTEXT (IMPORTANT FOR GENERATING RELEVANT FIELDS)\n\n";
            $universityContext .= "- **University Name**: {$university->name}\n";
            $universityContext .= "- **City**: " . ($university->city ?? 'Not specified') . "\n";
            $universityContext .= "- **Country**: " . ($university->country ?? $academic->country ?? 'Not specified') . "\n";
            $universityContext .= "- **QS World Ranking**: " . ($university->qs_world_ranking ?? 'Unranked') . "\n";
            $universityContext .= "- **Academic Reputation Score**: " . ($university->academic_reputation_score ?? 'N/A') . "\n";
            $universityContext .= "- **Research Output Level**: " . ($university->research_output ?? 'Not specified') . "\n";
            $universityContext .= "- **Total Faculty**: " . ($university->total_faculty ?? 'Not specified') . "\n";
            $universityContext .= "- **Subject Strengths**: " . $arrayToString($university->subject_strengths, 'Not specified') . "\n";
            $universityContext .= "\nWhen generating subjects, specializations, or research focus, align them with this university's context and strengths.\n";
        }

        // Build existing data string
        $existingDataStr = '';
        foreach ($existingData as $label => $value) {
            $existingDataStr .= "- **{$label}**: {$value}\n";
        }

        // Build fields to generate list
        $fieldsToGenerateStr = implode(', ', $fieldsToGenerate);

        // Get valid options as JSON
        $jobClassificationsJson = json_encode(array_keys($options['job_classifications'] ?? []));
        $broadSubjectsJson = json_encode(array_keys($options['broad_subject_categories'] ?? []));
        $specificSubjectsByCategoryJson = json_encode($options['specific_subjects_by_category'] ?? []);
        $gendersJson = json_encode(array_keys($options['genders'] ?? []));
        $titlesJson = json_encode(array_keys($options['titles'] ?? []));
        $socialEngagementJson = json_encode(array_keys($options['social_engagement'] ?? []));
        $regionalKnowledgeJson = json_encode(array_keys($options['regional_knowledge_main'] ?? [])); // Now just 'regional_knowledge'
        $academicRanksJson = json_encode(array_keys($options['academic_ranks'] ?? []));

        $countryCode = $academic->country ?? 'SG';

        $prompt = <<<PROMPT
You are completing a partially filled academic profile. The profile already has some information, and you need to generate ONLY the missing/requested fields.

## EXISTING PROFILE DATA (USE AS CONSTRAINTS)

{$existingDataStr}{$universityContext}

## FIELDS TO GENERATE

Generate ONLY these fields: {$fieldsToGenerateStr}

## IMPORTANT CONSTRAINTS

1. The generated fields MUST be consistent with the existing profile data
2. If university is specified, align the generated fields with that university's context, ranking, and subject strengths
3. For subjects/specializations: Match the university's subject strengths and research focus areas
4. For research metrics: Align with university's ranking (higher-ranked universities = higher metrics)
5. If department/job title exists, ensure subjects and specializations match
6. For country: Use UPPERCASE 2-letter ISO codes only (e.g., PK=Pakistan, US=USA, GB=UK, SG=Singapore, IN=India, CN=China, etc.)
7. If generating country, use the existing country code "{$countryCode}" unless there's a strong reason to change it
8. Maintain consistency in seniority level based on existing years_in_academia or job_classification

## VALID OPTIONS (USE ONLY THESE EXACT VALUES)

**job_classifications**: {$jobClassificationsJson}

**broad_subject_categories**: {$broadSubjectsJson}

**specific_subjects_by_category**: {$specificSubjectsByCategoryJson}

**genders**: {$gendersJson}

**regional_knowledge_main**: {$regionalKnowledgeJson}

## OUTPUT FORMAT

Return ONLY a valid JSON object containing ONLY the requested fields (no markdown, no explanation).

Example if generating gender and years_in_academia:
{
  "gender": "male",
  "years_in_academia": 15
}

CRITICAL RULES:
- Only include the fields that were requested in the "FIELDS TO GENERATE" list above
- Use exact lowercase keys from the valid options lists
- For "country" field: Use UPPERCASE 2-letter ISO codes ONLY (e.g., "PK" not "Pakistan", "US" not "USA", "GB" not "United Kingdom")
- NEVER use full country names in these fields - ONLY 2-letter codes!
- For broad_subject_categories, return an ARRAY of strings like ["engineering_technology", "natural_sciences"]
- For specific_subject_1 and specific_subject_2, ensure they align with the selected broad_subject_categories
- For subject_sub_specializations, return a JSON object mapping subject codes to arrays of specializations
- For regional_knowledge_main, use ONLY these values: "all_regions", "americas", "asia", "australia_new_zealand", "europe", or "middle_east_africa" (NOT country names!)
- For regional_knowledge_sub, use appropriate sub-region codes based on the main region
- For state_province, ONLY generate if country is "US" or "CN" (leave empty otherwise)
- For boolean fields (research, teaching, contact_pref_*, optional_section_*), use true/false
- For numeric fields (years_in_academia), use numbers not strings
- For social engagement fields (social_climate_impact, social_disability_support, social_lgbt_equality, social_gender_equality, social_ethical_conduct, social_positive_impact), use integers 1-5 (Likert scale: 1=Strongly Disagree, 5=Strongly Agree)
- For education_level_focus, use valid education level codes

Generate the requested fields now:
PROMPT;

        return $prompt;
    }

    /**
     * Parse completion response and validate fields.
     */
    protected function parseCompletionResponse(string $response, array $requestedFields): array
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
            Log::error('Failed to parse AI completion response', [
                'error' => json_last_error_msg(),
                'response' => substr($response, 0, 500),
            ]);
            throw new \Exception('Failed to parse AI response. Please try again.');
        }

        // Validate that we got the requested fields
        $missingFields = [];
        foreach ($requestedFields as $field) {
            if (!isset($data[$field])) {
                $missingFields[] = $field;
            }
        }

        if (!empty($missingFields)) {
            Log::warning('AI response missing some requested fields', [
                'missing' => $missingFields,
                'requested' => $requestedFields,
                'received' => array_keys($data),
            ]);
            // Continue anyway - we'll use what we got
        }

        // Ensure proper types for specific fields
        // broad_subject_category should be a string, but if AI returns an array, convert to string
        if (isset($data['broad_subject_category'])) {
            if (is_array($data['broad_subject_category'])) {
                $data['broad_subject_category'] = !empty($data['broad_subject_category']) 
                    ? $data['broad_subject_category'][0] 
                    : null;
            }
        }

        // Handle backward compatibility: if AI returns old field names, convert them
        if (isset($data['regional_knowledge_main']) && !isset($data['regional_knowledge'])) {
            $data['regional_knowledge'] = $data['regional_knowledge_main'];
            unset($data['regional_knowledge_main']);
        }
        if (isset($data['regional_knowledge_sub'])) {
            unset($data['regional_knowledge_sub']); // No longer used
        }
        if (isset($data['broad_subject_categories']) && !isset($data['broad_subject_category'])) {
            // Convert array to single value
            $data['broad_subject_category'] = is_array($data['broad_subject_categories']) 
                ? (!empty($data['broad_subject_categories']) ? $data['broad_subject_categories'][0] : null)
                : $data['broad_subject_categories'];
            unset($data['broad_subject_categories']);
        }
        // Handle subject_sub_specializations - ensure it's properly formatted JSON
        if (isset($data['subject_sub_specializations'])) {
            if (is_string($data['subject_sub_specializations'])) {
                // If it's a JSON string, decode it
                $decoded = json_decode($data['subject_sub_specializations'], true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $data['subject_sub_specializations'] = $decoded;
                }
            }
            // Ensure it's an object/array, not an empty string
            if (empty($data['subject_sub_specializations'])) {
                $data['subject_sub_specializations'] = [];
            }
        }

        // Type casting for numeric fields
        if (isset($data['years_in_academia'])) {
            $data['years_in_academia'] = (int) $data['years_in_academia'];
        }
        if (isset($data['publications_count'])) {
            $data['publications_count'] = (int) $data['publications_count'];
        }
        if (isset($data['h_index'])) {
            $data['h_index'] = (int) $data['h_index'];
        }

        // Boolean fields
        foreach (['research', 'teaching', 'administration', 'other'] as $boolField) {
            if (isset($data[$boolField])) {
                $data[$boolField] = (bool) $data[$boolField];
            }
        }

        Log::info('AI Profile Completion Successful', [
            'requested_fields' => $requestedFields,
            'generated_fields' => array_keys($data),
        ]);

        return $data;
    }

    /**
     * Apply a name from the database to the generated profile.
     * 
     * @param array $data Generated profile data
     * @param string $countryCode Country code for the name
     * @return array Updated profile data with database name
     */
    protected function applyDatabaseName(array $data, string $countryCode): array
    {
        $gender = $data['gender'] ?? null;
        
        // Try to get a random name from the database
        $name = PersonName::getRandomName($countryCode, $gender);
        
        if ($name) {
            $data['given_name'] = $name->given_name;
            $data['family_name'] = $name->family_name;
            $data['name_source'] = 'database';
            
            Log::info('Applied database name to generated profile', [
                'given_name' => $name->given_name,
                'family_name' => $name->family_name,
                'country' => $countryCode,
                'gender' => $gender,
            ]);
        } else {
            // No name found in database, keep AI-generated name
            $data['name_source'] = 'ai_generated';
            
            Log::info('No database name available, using AI-generated name', [
                'country' => $countryCode,
                'gender' => $gender,
            ]);
        }
        
        return $data;
    }

    /**
     * Check if database has names available for a country.
     * 
     * @param string $countryCode Country code
     * @param int $minCount Minimum count to be considered "available"
     * @return array Stats about available names
     */
    public static function getNameDatabaseStats(string $countryCode): array
    {
        $total = PersonName::active()->byCountry($countryCode)->count();
        $byGender = PersonName::getCountByCountryAndGender($countryCode);
        
        return [
            'total' => $total,
            'has_names' => $total > 0,
            'has_enough' => $total >= 10,
            'by_gender' => $byGender,
        ];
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
     * 
     * ENHANCED: Includes QS Survey optimization guidance to generate profiles
     * that maximize Academic Reputation vote weight.
     * 
     * @deprecated Use buildPromptVariables() with AiPromptService instead
     */
    protected function buildPrompt(University $university, ?string $subjectArea, ?string $seniority): string
    {
        // This method is deprecated but kept for backward compatibility
        // It now uses the new buildPromptVariables method and reconstructs a full prompt
        $variables = $this->buildPromptVariables($university, $subjectArea, $seniority);
        
        // Get the prompt template (for backward compatibility)
        try {
            $rendered = $this->aiPromptService->render('academic_profile_generate', $variables);
            $systemMessage = $rendered['system_message'] ?? $rendered['system'] ?? '';
            $userPrompt = $rendered['user_prompt'] ?? $rendered['user'] ?? '';
            return $systemMessage . "\n\n" . $userPrompt;
        } catch (\Exception $e) {
            // Fallback to old hardcoded prompt if database prompt not available
            Log::warning('Failed to load academic_profile_generate prompt from database, using fallback', [
                'error' => $e->getMessage()
            ]);
            return $this->buildLegacyPrompt($university, $subjectArea, $seniority);
        }
    }

    /**
     * Build variables for the academic profile generation prompt.
     * 
     * @param University $university
     * @param string|null $subjectArea
     * @param string|null $seniority
     * @param array $subjects Pre-determined subjects [subject_1, subject_2] as INPUT to AI
     * @return array Variables for prompt rendering
     */
    protected function buildPromptVariables(University $university, ?string $subjectArea, ?string $seniority, array $subjects = []): array
    {
        $options = academic_options();

        // Determine seniority parameters
        $seniorityParams = $this->getSeniorityParameters($seniority);

        // Build subject context - now uses pre-determined subjects as INPUT
        $subject1 = $subjects[0] ?? null;
        $subject2 = $subjects[1] ?? null;
        
        // Get human-readable subject names
        $specificSubjects = $options['specific_subjects_by_category'] ?? [];
        $subject1Name = $this->getSubjectDisplayName($subject1, $specificSubjects);
        $subject2Name = $subject2 ? $this->getSubjectDisplayName($subject2, $specificSubjects) : null;
        
        // Build subject context with pre-determined subjects
        if ($subject1) {
            $subjectContext = "The academic MUST specialize in these pre-determined subjects:\n";
            $subjectContext .= "- **Primary Subject**: {$subject1Name} (code: {$subject1})\n";
            if ($subject2) {
                $subjectContext .= "- **Secondary Subject**: {$subject2Name} (code: {$subject2})\n";
            }
            $subjectContext .= "\nThe department and job_title MUST be consistent with these subjects.";
        } elseif ($subjectArea) {
            $subjectContext = "The academic should specialize in the '{$subjectArea}' broad subject category.";
        } else {
            $subjectContext = "Choose an appropriate subject area based on the university's strengths and typical academic profiles.";
        }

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
        $universityCountryName = academic_options('countries')[$universityCountryCode] ?? $universityCountryCode;
        $universityCity = $university->city ?? 'Unknown';
        $qsRanking = $university->qs_world_ranking ?? 'Unranked';
        $academicRepScore = $university->academic_reputation_score ?? 'N/A';
        $researchOutput = $university->research_output ?? 'medium';
        $totalFaculty = $university->total_faculty ?? 'Unknown';

        // Build university context
        $universityContext = <<<CONTEXT
- **University Name**: {$universityName}
- **Country**: {$universityCountryName} (Code: {$universityCountryCode})
- **City**: {$universityCity}
- **QS World Ranking**: {$qsRanking}
- **Academic Reputation Score**: {$academicRepScore}
- **Research Output Level**: {$researchOutput}
- **Total Faculty**: {$totalFaculty}
- **Subject Strengths**: {$subjectStrengths}
CONTEXT;

        // Build seniority details
        $seniorityDetails = <<<DETAILS
- Years in Academia: {$seniorityParams['years_min']}-{$seniorityParams['years_max']} years
- Publications Count: {$seniorityParams['publications_min']}-{$seniorityParams['publications_max']}
- H-Index: {$seniorityParams['h_index_min']}-{$seniorityParams['h_index_max']}
- Job Classifications appropriate: {$seniorityParams['job_classifications']}
- QS Vote Weight: {$seniorityParams['qs_vote_weight']}
DETAILS;

        // Build QS optimization guidance if applicable
        $isQsOptimized = ($seniority === 'qs_optimized' || $seniority === null);
        $qsOptimizationGuidance = '';
        
        if ($isQsOptimized) {
            $qsOptimizationGuidance = <<<QS_OPT

## QS SURVEY OPTIMIZATION (IMPORTANT)

This profile should be optimized for MAXIMUM VOTE WEIGHT in the QS Academic Reputation Survey.
Based on QS methodology research, the following factors increase vote weight:

### Priority 1: Job Classification (CRITICAL)
- STRONGLY PREFER these high-weight classifications: professor_associate_professor, president_vice_chancellor, vice_president_deputy_vc, head_of_department, senior_administrator
- Use "prof" or "dr" as title for these senior roles
- Avoid: assistant_professor, lecturer, research_assistant, postdoctoral_researcher (lower weight)

### Priority 2: Years in Academia (HIGH IMPACT)
- TARGET: 12-25 years (optimal range for credibility without being near retirement)
- MINIMUM: 10 years for meaningful vote weight
- Academics with more experience carry more weight in QS surveys

### Priority 3: Research Credentials (MEDIUM IMPACT)
- H-Index: Aim for 18-45 (established researcher range)
- Publications: 50-150 (shows sustained research output)
- Higher metrics = more credible academic = better vote weight

### Priority 4: Profile Completeness
- ALL fields should be filled with realistic data
- ORCID ID pattern: Generate a realistic 16-digit ORCID like "0000-0002-XXXX-XXXX"
- specialized_in: Include 2-3 specific research interests that align with subject area
QS_OPT;
        }

        // Build valid options JSON strings
        $validOptions = <<<OPTIONS
**job_classifications** (PREFER senior roles for QS optimization):
{$this->formatOptionsJson($options['job_classifications'] ?? [])}

**broad_subject_categories**:
{$this->formatOptionsJson($options['broad_subject_categories'] ?? [])}

**specific_subjects_by_category**:
{$this->formatOptionsJson($options['specific_subjects_by_category'] ?? [])}

**genders**:
{$this->formatOptionsJson($options['genders'] ?? [])}

**titles**:
{$this->formatOptionsJson($options['titles'] ?? [])}
OPTIONS;

        return [
            'university_context' => $universityContext,
            'subject_context' => $subjectContext,
            'seniority_level' => $seniorityParams['level'],
            'seniority_details' => $seniorityDetails,
            'qs_optimization_guidance' => $qsOptimizationGuidance,
            'country_name' => $universityCountryName,
            'country_code' => $universityCountryCode,
            'valid_options' => $validOptions,
        ];
    }

    /**
     * Format options array as JSON string for prompt.
     */
    protected function formatOptionsJson(array $options): string
    {
        return json_encode(array_keys($options));
    }

    /**
     * Get human-readable display name for a subject code.
     */
    protected function getSubjectDisplayName(?string $subjectCode, array $specificSubjectsByCategory): string
    {
        if (!$subjectCode) {
            return 'Unknown Subject';
        }
        
        // Search through all categories to find the subject
        foreach ($specificSubjectsByCategory as $category => $subjects) {
            if (isset($subjects[$subjectCode])) {
                return $subjects[$subjectCode];
            }
        }
        
        // Fallback: convert code to readable format
        return ucwords(str_replace('_', ' ', $subjectCode));
    }

    /**
     * Legacy hardcoded prompt builder (fallback only).
     */
    protected function buildLegacyPrompt(University $university, ?string $subjectArea, ?string $seniority): string
    {
        $options = academic_options();
        
        // Determine seniority parameters
        $seniorityParams = $this->getSeniorityParameters($seniority);
        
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
        $universityCountryName = academic_options('countries')[$universityCountryCode] ?? $universityCountryCode;
        $universityCity = $university->city ?? 'Unknown';
        $qsRanking = $university->qs_world_ranking ?? 'Unranked';
        $academicRepScore = $university->academic_reputation_score ?? 'N/A';
        $researchOutput = $university->research_output ?? 'medium';
        $totalFaculty = $university->total_faculty ?? 'Unknown';
        
        // QS Optimization context
        $qsVoteWeight = $seniorityParams['qs_vote_weight'] ?? 'Standard';
        $isQsOptimized = ($seniority === 'qs_optimized' || $seniority === null);
        
        // Build QS optimization guidance section
        $qsOptimizationGuidance = '';
        if ($isQsOptimized) {
            $qsOptimizationGuidance = <<<QS_OPT

## QS SURVEY OPTIMIZATION (IMPORTANT)

This profile should be optimized for MAXIMUM VOTE WEIGHT in the QS Academic Reputation Survey.
Based on QS methodology research, the following factors increase vote weight:

### Priority 1: Job Classification (CRITICAL)
- STRONGLY PREFER these high-weight classifications: professor_associate_professor, president_vice_chancellor, vice_president_deputy_vc, head_of_department, senior_administrator
- Use "prof" or "dr" as title for these senior roles
- Avoid: assistant_professor, lecturer, research_assistant, postdoctoral_researcher (lower weight)

### Priority 2: Years in Academia (HIGH IMPACT)
- TARGET: 12-25 years (optimal range for credibility without being near retirement)
- MINIMUM: 10 years for meaningful vote weight
- Academics with more experience carry more weight in QS surveys

### Priority 3: Research Credentials (MEDIUM IMPACT)  
- H-Index: Aim for 18-45 (established researcher range)
- Publications: 50-150 (shows sustained research output)
- Higher metrics = more credible academic = better vote weight

### Priority 4: Profile Completeness
- ALL fields should be filled with realistic data
- ORCID ID pattern: Generate a realistic 16-digit ORCID like "0000-0002-XXXX-XXXX"
- specialized_in: Include 2-3 specific research interests that align with subject area

QS_OPT;
        }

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
- QS Vote Weight: {$qsVoteWeight}
{$qsOptimizationGuidance}

### Regional Knowledge
- regional_knowledge_main: "all_regions" (allows voting on all regional rankings)
- regional_knowledge_sub: "" (leave empty for maximum coverage)

## CRITICAL Rules for Realism

1. **Name**: Generate a culturally appropriate name for someone from {$universityCountryName}. The name should sound authentic and natural for this country/culture.

2. **Title**: Must match gender and seniority:
   - Junior academics: "mr", "ms", "mrs", "dr"
   - Senior academics (PREFERRED): "dr", "prof"

3. **Subject Consistency**: 
   - broad_subject_categories must be an array with 1-2 items
   - specific_subject_1 MUST be from the selected broad category
   - specific_subject_2 (if provided) must also align with selected categories
   - subject_sub_specializations must match the specific subjects

4. **Department**: Must logically match the subject area (e.g., Computer Science → "School of Computing" or "Department of Computer Science")

5. **Job Title**: Should be a realistic title matching job_classification (e.g., "Professor of Economics", "Dean of Engineering", "Head of Department")

6. **Research Metrics**: Higher-ranked universities (top 100) should have academics with higher metrics. For QS-optimized profiles, err on the higher end of the specified ranges.

## Valid Options (USE ONLY THESE EXACT VALUES)

**job_classifications** (PREFER senior roles for QS optimization): {$jobClassificationsJson}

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
  "title": "string (MUST be one of: mr, ms, mrs, dr, prof - PREFER dr/prof for QS optimization)",
  "gender": "string (MUST be one of: male, female, other, prefer_not_to_say)",
  "country": "{$universityCountryCode}",
  "job_classification": "string (from job_classifications list - PREFER senior roles)",
  "academic_rank": "string (MUST be one of: assistant_professor, associate_professor, full_professor, lecturer, senior_lecturer, researcher, postdoc, other - PREFER full_professor/associate_professor)",
  "job_title": "string (descriptive title like 'Professor of Computer Science' or 'Dean of Engineering')",
  "department": "string (realistic department name like 'Department of Computer Science')",
  "years_in_academia": number (aim for 12-25 for QS optimization),
  "regional_knowledge_main": "all_regions",
  "regional_knowledge_sub": "",
  "broad_subject_categories": ["string (1-2 items from broad_subject_categories list)"],
  "specific_subject_1": "string (from specific_subjects)",
  "specific_subject_2": "string or null",
  "subject_sub_specializations": {} or {"subject_key": ["specialization1", "specialization2"]},
  "specialized_in": "string (specific research focus, 2-3 sentences with concrete research interests)",
  "research": true,
  "teaching": true,
  "administration": boolean (true for senior roles like Dean, Head of Department),
  "publications_count": number,
  "h_index": number,
  "orcid_id": "string (format: 0000-000X-XXXX-XXXX) or null",
  "preferred_language": "English"
}

CRITICAL: 
- country MUST be the 2-letter code "{$universityCountryCode}" not the full country name
- title, gender, academic_rank MUST be exact lowercase keys from the lists above
- broad_subject_categories items MUST be exact keys like "engineering_technology", "arts_humanities", etc.
- For QS optimization: PRIORITIZE senior job_classification, 10+ years experience, and higher research metrics

Generate the profile now:
PROMPT;

        return $prompt;
    }

    /**
     * Get seniority parameters based on level.
     * 
     * IMPORTANT: The 'qs_optimized' level is specifically designed to maximize
     * vote weight in QS Academic Reputation surveys based on methodology research:
     * - Senior job classifications carry more weight
     * - 10+ years experience is weighted higher
     * - Higher h-index and publications indicate established researchers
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
                'qs_vote_weight' => 'Lower - Junior academics have reduced influence in QS surveys',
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
                'qs_vote_weight' => 'Medium - Moderate influence in QS surveys',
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
                'qs_vote_weight' => 'High - Senior academics carry significant weight in QS surveys',
            ],
            // NEW: QS-Optimized level for maximum survey impact
            'qs_optimized' => [
                'level' => 'QS Survey Optimized (Maximum Vote Weight)',
                'years_min' => 12,  // Sweet spot: experienced but not retired
                'years_max' => 30,
                'publications_min' => 50,  // Credible research output
                'publications_max' => 200,
                'h_index_min' => 18,  // Established researcher threshold
                'h_index_max' => 50,
                'job_classifications' => 'professor_associate_professor, president_vice_chancellor, vice_president_deputy_vc, head_of_department, senior_administrator',
                'qs_vote_weight' => 'MAXIMUM - Optimized for highest QS survey vote weight',
                'optimization_notes' => 'This profile is designed to maximize QS Academic Reputation vote weight based on: senior job classification, 10+ years experience, strong research metrics',
            ],
        ];

        // If no seniority specified, default to QS-optimized for maximum impact
        if (!$seniority || !isset($params[$seniority])) {
            // Default to qs_optimized for better vote weight
            return $params['qs_optimized'];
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
    protected function callOpenRouter(string $apiKey, string $modelId, string $systemMessage, string $userPrompt): string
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
                    'content' => $systemMessage,
                ],
                [
                    'role' => 'user',
                    'content' => $userPrompt,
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
     *
     * ENHANCED: Now includes QS-specific fields like orcid_id,
     * and calculates a QS vote weight score for the generated profile.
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
                'cleaned' => substr($cleaned, 0, 500),
            ]);
            throw new \Exception('Failed to parse AI response: ' . json_last_error_msg() . '. Response: ' . substr($cleaned, 0, 200));
        }

        // Validate required fields (subjects are now INPUT, not output)
        $requiredFields = [
            'gender', 'job_classification', 'job_title', 'department', 'years_in_academia',
        ];

        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || (is_string($data[$field]) && empty(trim($data[$field])))) {
                Log::warning('Missing required field in AI response', ['field' => $field]);
                throw new \Exception("AI response missing required field: {$field}. Please try again.");
            }
        }

        // Set defaults for optional fields
        $data['years_in_academia'] = (int) ($data['years_in_academia'] ?? 15);
        $data['education_level_focus'] = !empty($data['education_level_focus']) ? $data['education_level_focus'] : 'masters';

        // Log the generated data for debugging
        Log::info('AI Generated Profile Data', [
            'gender' => $data['gender'],
            'job_classification' => $data['job_classification'],
            'job_title' => $data['job_title'],
            'department' => $data['department'],
            'years_in_academia' => $data['years_in_academia'],
            'education_level_focus' => $data['education_level_focus'],
        ]);

        return $data;
    }

    /**
     * Calculate estimated QS vote weight score for a profile.
     * 
     * Based on QS methodology research:
     * - Senior job classifications carry more weight
     * - More years of experience = higher weight  
     * - Higher h-index and publications = more credibility
     * 
     * @param array $data Profile data
     * @return int Score from 0-100
     */
    protected function calculateQsVoteWeightScore(array $data): int
    {
        $score = 0;

        // Job Classification Score (0-35 points)
        $highWeightJobs = self::QS_OPTIMIZATION['high_weight_jobs'];
        $jobClassification = $data['job_classification'] ?? '';
        
        if (in_array($jobClassification, $highWeightJobs)) {
            $score += 35;
        } elseif (in_array($jobClassification, ['associate_professor', 'senior_lecturer', 'head_of_department', 'research_specialist'])) {
            $score += 25;
        } elseif (in_array($jobClassification, ['assistant_professor', 'lecturer'])) {
            $score += 15;
        } else {
            $score += 5;
        }

        // Years in Academia Score (0-25 points)
        $years = (int) ($data['years_in_academia'] ?? 0);
        if ($years >= 20) {
            $score += 25;
        } elseif ($years >= 15) {
            $score += 22;
        } elseif ($years >= 10) {
            $score += 18;
        } elseif ($years >= 5) {
            $score += 10;
        } else {
            $score += 3;
        }

        // H-Index Score (0-20 points)
        $hIndex = (int) ($data['h_index'] ?? 0);
        if ($hIndex >= 30) {
            $score += 20;
        } elseif ($hIndex >= 20) {
            $score += 16;
        } elseif ($hIndex >= 15) {
            $score += 12;
        } elseif ($hIndex >= 10) {
            $score += 8;
        } else {
            $score += 3;
        }

        // Publications Score (0-15 points)
        $publications = (int) ($data['publications_count'] ?? 0);
        if ($publications >= 100) {
            $score += 15;
        } elseif ($publications >= 60) {
            $score += 12;
        } elseif ($publications >= 40) {
            $score += 9;
        } elseif ($publications >= 20) {
            $score += 5;
        } else {
            $score += 2;
        }

        // Title Score (0-5 points)
        $title = $data['title'] ?? '';
        if ($title === 'prof') {
            $score += 5;
        } elseif ($title === 'dr') {
            $score += 3;
        } else {
            $score += 1;
        }

        return min(100, $score);
    }
}

