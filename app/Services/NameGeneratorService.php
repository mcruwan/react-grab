<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\PersonName;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NameGeneratorService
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
     * Generate names for review (without saving to database).
     *
     * @param string $countryCode ISO 3166-1 alpha-2 country code
     * @param string $gender male, female, or unisex
     * @param int|string $count Number of names to generate or 'auto' for unlimited
     * @param string|null $specificModel Specific AI model to use
     * @param bool $useSearch Whether to search online for real names (for models with search capability)
     * @param string $givenNameStyle mixed, mostly_single, mostly_two, all_single, all_two
     * @param string $familyNameStyle mixed, mostly_single, mostly_two, all_single, all_two
     * @return array Generated names for review
     */
    public function generateForReview(string $countryCode, string $gender, int|string $count = 20, ?string $specificModel = null, bool $useSearch = false, string $givenNameStyle = 'mixed', string $familyNameStyle = 'mixed'): array
    {
        // Check if API key is configured
        $apiKey = AppSetting::getValue('openrouter_api_key');
        
        if (!$apiKey) {
            throw new \Exception('OpenRouter API key not configured. Please go to Settings → API Settings and add your OpenRouter API key.');
        }

        // Select model
        $enabledModelIds = AppSetting::getEnabledModelIds();
        
        if ($specificModel && in_array($specificModel, $enabledModelIds)) {
            $modelId = $specificModel;
        } else {
            $modelId = $this->selectValidModel($enabledModelIds);
        }
        
        if (!$modelId) {
            throw new \Exception('No valid AI models enabled. Please go to Settings → API Settings and enable a model.');
        }

        // Get country name for the prompt
        $countryName = academic_options('countries')[$countryCode] ?? $countryCode;

        // Build the prompt (different for search vs generate mode)
        $prompt = $useSearch 
            ? $this->buildSearchPrompt($countryName, $countryCode, $gender, $count, $givenNameStyle, $familyNameStyle)
            : $this->buildPrompt($countryName, $countryCode, $gender, $count, $givenNameStyle, $familyNameStyle);

        // Call OpenRouter API
        $response = $this->callOpenRouter($apiKey, $modelId, $prompt);

        // Parse the response (without saving)
        return $this->parseNamesFromResponse($response);
    }

    /**
     * Get the default search prompt template.
     * NOTE: This is ONLY used for initial database setup. 
     * After initialization, prompts are always loaded from database.
     */
    public function getDefaultSearchPrompt(): string
    {
        return <<<PROMPT
SEARCH ONLINE and find {count} REAL, authentic {gender} names that are commonly used by people in {countryName} ({countryCode}).

IMPORTANT - SEARCH REQUIREMENTS:
1. Actually SEARCH the internet for real names used in {countryName}
2. Look for census data, baby name databases, or name popularity lists for {countryName}
3. Find names from government statistics, naming websites, or cultural sources
4. Include both common names and some less common but authentic names
5. Names must be currently in use by real people in {countryName}

DO NOT just generate names from your training data - actually search for real names.

CRITICAL - NAME STRUCTURE REQUIREMENTS:
{nameStyle}

Apply these requirements while following cultural norms for {countryName}.
Examples of name combinations:
- Single-single: {"given_name":"Maria","family_name":"Silva"}
- Single-double: {"given_name":"Ahmed","family_name":"Al-Rashid"}
- Double-single: {"given_name":"Ana Paula","family_name":"Santos"}
- Double-double: {"given_name":"Juan Carlos","family_name":"García López"}

CRITICAL - OUTPUT FORMAT:
Respond with ONLY a JSON array. No explanations, no markdown, no citations, no source links.
Start with [ and end with ]

Format:
- "given_name": One or two given names as one string (e.g., "Juan Carlos" or "Maria")
- "family_name": One or two surnames as one string (e.g., "García López" or "Silva")

Search and return {count} real {gender} names from {countryName} with natural variation:
PROMPT;
    }

    /**
     * Get the default generate prompt template.
     * NOTE: This is ONLY used for initial database setup. 
     * After initialization, prompts are always loaded from database.
     */
    public function getDefaultGeneratePrompt(): string
    {
        return <<<PROMPT
Generate {count} authentic, culturally-appropriate {gender} names for people from {countryName} ({countryCode}).

REQUIREMENTS:
1. Names must be authentic to {countryName}'s culture and naming conventions
2. Include a mix of common and less common names (70% common, 30% unique but authentic)
3. Each name must have a given name and a family name
4. Names should reflect the dominant ethnic/cultural groups in {countryName}
5. For multicultural countries, include names from major ethnic groups proportionally
6. Avoid using celebrity names or obviously fictional names
7. Names should be appropriate for adults (not baby names or nicknames)

CRITICAL - NAME STRUCTURE REQUIREMENTS:
{nameStyle}

Apply these requirements while following cultural norms for {countryName}.
Cultural examples:
- **Hispanic/Spanish**: Mix of "Maria Silva" AND "Juan Carlos García López"
- **Portuguese/Brazilian**: Mix of "Pedro Santos" AND "Ana Carolina da Silva Costa"
- **French**: Mix of "Claire Dubois" AND "Jean-Pierre Martin"
- **Arabic**: Mix of "Ahmed Hassan" AND "Mohammed bin Abdullah Al-Rashid"
- **Indian**: Mix of "Priya Sharma" AND "Ravi Kumar Patel"
- **English/American**: Mostly single parts like "John Smith", occasionally "Mary Jane Wilson"
- **Chinese/Japanese/Korean**: Usually single-part names like "Wei Chen", "Yuki Tanaka"
- **Dutch/German**: Mix of "Hans Mueller" AND "Jan van der Berg"

For {countryName}, create natural variation with a mix of single and multiple name parts.

CRITICAL - OUTPUT FORMAT:
Respond with ONLY a JSON array. No text before or after. No markdown. No explanations.

Format:
- "given_name": One or two given names as one string (e.g., "Juan Carlos" or "Maria")
- "family_name": One or two surnames as one string (e.g., "García López" or "Silva")

Start with [ and end with ]

Examples with variation:
[{"given_name":"Maria","family_name":"Silva"},{"given_name":"Juan Carlos","family_name":"García López"},{"given_name":"Ana","family_name":"Santos"},{"given_name":"José Luis","family_name":"Rodríguez"}]

Generate {count} unique {gender} names for {countryName} with natural variation:
PROMPT;
    }

    /**
     * Get name style instructions based on user selection.
     */
    protected function getNameStyleInstructions(string $givenNameStyle, string $familyNameStyle): string
    {
        $givenNameInstructions = match($givenNameStyle) {
            'mixed' => '60-70% should have a SINGLE given name, 30-40% should have TWO given names',
            'mostly_single' => '90% should have a SINGLE given name, 10% can have TWO given names',
            'mostly_two' => '20% should have a SINGLE given name, 80% should have TWO given names',
            'all_single' => 'ALL names must have a SINGLE given name ONLY (no compound/two-part given names)',
            'all_two' => 'ALL names must have TWO-PART compound given names (e.g., "Juan Carlos", "María José")',
            default => '60-70% should have a SINGLE given name, 30-40% should have TWO given names',
        };

        $familyNameInstructions = match($familyNameStyle) {
            'mixed' => '70-80% should have a SINGLE surname, 20-30% should have TWO surnames',
            'mostly_single' => '95% should have a SINGLE surname, 5% can have TWO surnames',
            'mostly_two' => '30% should have a SINGLE surname, 70% should have TWO surnames',
            'all_single' => 'ALL names must have a SINGLE surname ONLY (no compound/two-part surnames)',
            'all_two' => 'ALL names must have TWO-PART surnames (e.g., "García López", "da Silva Santos")',
            default => '70-80% should have a SINGLE surname, 20-30% should have TWO surnames',
        };

        return "**GIVEN NAMES:** {$givenNameInstructions}\n**SURNAMES:** {$familyNameInstructions}";
    }

    /**
     * Build a prompt that instructs the AI to search online for real names.
     * Loads prompt ONLY from database (never uses hardcoded fallback).
     */
    protected function buildSearchPrompt(string $countryName, string $countryCode, string $gender, int|string $count, string $givenNameStyle = 'mixed', string $familyNameStyle = 'mixed'): string
    {
        $genderDescription = match($gender) {
            'male' => 'male',
            'female' => 'female',
            'unisex' => 'unisex/gender-neutral',
        };

        // Load prompt template from database ONLY
        $template = AppSetting::getValue('name_generator_search_prompt');
        
        // If not in database, initialize it first
        if (empty($template)) {
            Log::info('Initializing search prompt in database (first-time setup)');
            $template = $this->getDefaultSearchPrompt();
            AppSetting::setValue('name_generator_search_prompt', $template);
        }

        Log::debug('Using search prompt from DATABASE', [
            'prompt_length' => strlen($template),
            'has_count_placeholder' => str_contains($template, '{count}'),
        ]);

        // Handle 'auto' count - replace with instruction to find as many as possible
        if ($count === 'auto') {
            $countText = 'as many as you can find (aim for 50-100+)';
        } else {
            $countText = $count;
        }

        // Get name style instructions
        $nameStyleInstructions = $this->getNameStyleInstructions($givenNameStyle, $familyNameStyle);

        // Replace placeholders in the DATABASE template
        $prompt = str_replace(
            ['{count}', '{countryName}', '{countryCode}', '{gender}', '{nameStyle}'],
            [$countText, $countryName, $countryCode, $genderDescription, $nameStyleInstructions],
            $template
        );

        return $prompt;
    }

    /**
     * Build the prompt for name generation.
     * Loads prompt ONLY from database (never uses hardcoded fallback).
     */
    protected function buildPrompt(string $countryName, string $countryCode, string $gender, int|string $count, string $givenNameStyle = 'mixed', string $familyNameStyle = 'mixed'): string
    {
        $genderDescription = match($gender) {
            'male' => 'male (masculine)',
            'female' => 'female (feminine)',
            'unisex' => 'unisex/gender-neutral',
        };

        // Load prompt template from database ONLY
        $template = AppSetting::getValue('name_generator_prompt');
        
        // If not in database, initialize it first
        if (empty($template)) {
            Log::info('Initializing generate prompt in database (first-time setup)');
            $template = $this->getDefaultGeneratePrompt();
            AppSetting::setValue('name_generator_prompt', $template);
        }

        Log::debug('Using generate prompt from DATABASE', [
            'prompt_length' => strlen($template),
            'has_count_placeholder' => str_contains($template, '{count}'),
        ]);

        // Handle 'auto' count - for generate mode, use a range
        if ($count === 'auto') {
            $countText = 'between 50 and 100';
        } else {
            $countText = 'exactly ' . $count;
        }

        // Get name style instructions
        $nameStyleInstructions = $this->getNameStyleInstructions($givenNameStyle, $familyNameStyle);

        // Replace placeholders in the DATABASE template
        $prompt = str_replace(
            ['{count}', '{countryName}', '{countryCode}', '{gender}', '{nameStyle}'],
            [$countText, $countryName, $countryCode, $genderDescription, $nameStyleInstructions],
            $template
        );

        return $prompt;
    }

    /**
     * Parse names from AI response without saving.
     */
    protected function parseNamesFromResponse(string $response): array
    {
        // Clean up the response - handle various AI response formats
        $cleaned = $response;
        
        // Remove markdown code blocks (various formats)
        $cleaned = preg_replace('/^```(?:json)?\s*\n?/i', '', $cleaned);
        $cleaned = preg_replace('/\n?```\s*$/i', '', $cleaned);
        
        // Try to extract JSON array from the response if it contains other text
        if (preg_match('/\[\s*\{.*\}\s*\]/s', $cleaned, $matches)) {
            $cleaned = $matches[0];
        }
        
        $cleaned = trim($cleaned);

        // Log the cleaned response for debugging
        Log::info('Attempting to parse AI response for names', [
            'cleaned_response_preview' => substr($cleaned, 0, 500),
        ]);

        // Try to parse JSON
        $names = json_decode($cleaned, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            // Try one more approach - find JSON array in response
            if (preg_match('/\[[\s\S]*\]/', $response, $matches)) {
                $names = json_decode($matches[0], true);
            }
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Failed to parse AI response for names', [
                    'error' => json_last_error_msg(),
                    'response' => substr($response, 0, 1000),
                    'cleaned' => substr($cleaned, 0, 1000),
                ]);
                throw new \Exception('Failed to parse AI response. The AI returned invalid JSON. Please try again or select a different model.');
            }
        }

        if (!is_array($names) || empty($names)) {
            Log::error('AI returned empty or invalid names array', [
                'response' => substr($response, 0, 500),
            ]);
            throw new \Exception('AI returned no names. Please try again.');
        }

        // Filter and validate names
        $validNames = [];
        foreach ($names as $nameData) {
            // Handle different response formats
            $givenName = null;
            $familyName = null;
            
            // Standard format
            if (isset($nameData['given_name'])) {
                $givenName = trim($nameData['given_name']);
            } elseif (isset($nameData['givenName'])) {
                $givenName = trim($nameData['givenName']);
            } elseif (isset($nameData['first_name'])) {
                $givenName = trim($nameData['first_name']);
            } elseif (isset($nameData['firstName'])) {
                $givenName = trim($nameData['firstName']);
            }
            
            if (isset($nameData['family_name'])) {
                $familyName = trim($nameData['family_name']);
            } elseif (isset($nameData['familyName'])) {
                $familyName = trim($nameData['familyName']);
            } elseif (isset($nameData['last_name'])) {
                $familyName = trim($nameData['last_name']);
            } elseif (isset($nameData['lastName'])) {
                $familyName = trim($nameData['lastName']);
            } elseif (isset($nameData['surname'])) {
                $familyName = trim($nameData['surname']);
            }

            if (empty($givenName) || empty($familyName)) {
                continue;
            }

            $validNames[] = [
                'given_name' => $givenName,
                'family_name' => $familyName,
            ];
        }

        if (empty($validNames)) {
            Log::error('No valid names found in AI response', [
                'parsed_count' => count($names),
                'sample' => array_slice($names, 0, 3),
            ]);
            throw new \Exception('AI returned names in an unexpected format. Please try again.');
        }

        Log::info('Successfully parsed names from AI response', [
            'total_received' => count($names),
            'valid_names' => count($validNames),
        ]);

        return $validNames;
    }

    /**
     * Generate multiple culturally-appropriate names for a country.
     *
     * @param string $countryCode ISO 3166-1 alpha-2 country code
     * @param string $gender male, female, or unisex
     * @param int $count Number of names to generate
     * @param string|null $specificModel Specific AI model to use
     * @return array Generated names with statistics
     */
    public function generateBulk(string $countryCode, string $gender, int $count = 20, ?string $specificModel = null): array
    {
        // Check if API key is configured
        $apiKey = AppSetting::getValue('openrouter_api_key');
        
        if (!$apiKey) {
            throw new \Exception('OpenRouter API key not configured. Please go to Settings → API Settings and add your OpenRouter API key.');
        }

        // Select model
        $enabledModelIds = AppSetting::getEnabledModelIds();
        
        if ($specificModel && in_array($specificModel, $enabledModelIds)) {
            $modelId = $specificModel;
        } else {
            $modelId = $this->selectValidModel($enabledModelIds);
        }
        
        if (!$modelId) {
            throw new \Exception('No valid AI models enabled. Please go to Settings → API Settings and enable a model.');
        }

        // Get country name for the prompt
        $countryName = academic_options('countries')[$countryCode] ?? $countryCode;

        // Build the prompt
        $prompt = $this->buildPrompt($countryName, $countryCode, $gender, $count);

        // Call OpenRouter API
        $response = $this->callOpenRouter($apiKey, $modelId, $prompt);

        // Parse and store the names
        return $this->parseAndStoreNames($response, $countryCode, $gender);
    }

    /**
     * Select a valid model from enabled models.
     */
    protected function selectValidModel(array $enabledModelIds): ?string
    {
        if (empty($enabledModelIds)) {
            return null;
        }

        // Model preferences
        $preferredModels = [
            'anthropic/claude-sonnet-4',
            'anthropic/claude-3.5-sonnet',
            'anthropic/claude-3-sonnet',
            'openai/gpt-4o',
            'openai/gpt-4-turbo',
            'google/gemini-1.5-pro',
            'deepseek/deepseek-chat',
        ];

        foreach ($preferredModels as $preferred) {
            foreach ($enabledModelIds as $modelId) {
                if (stripos($modelId, $preferred) !== false || $modelId === $preferred) {
                    return $modelId;
                }
            }
        }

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
     * Call OpenRouter API.
     */
    protected function callOpenRouter(string $apiKey, string $modelId, string $prompt): string
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'HTTP-Referer' => config('app.url'),
            'X-Title' => 'SS Data - Name Generator',
            'Content-Type' => 'application/json',
        ])->timeout(120)->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => $modelId,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an expert in cultural naming conventions. You ONLY respond with valid JSON arrays. Never include markdown, code blocks, or explanations. Your response must start with [ and end with ]. Each name object must have "given_name" and "family_name" keys.',
                ],
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
            'temperature' => 0.9, // Higher creativity for variety
            'max_tokens' => 4000,
        ]);

        if (!$response->successful()) {
            $error = $response->json('error.message') ?? 'Unknown API error';
            Log::error('OpenRouter API Error (Name Generation)', [
                'status' => $response->status(),
                'error' => $error,
                'model' => $modelId,
            ]);
            throw new \Exception('AI service error: ' . $error);
        }

        $content = $response->json('choices.0.message.content');
        
        if (!$content) {
            throw new \Exception('Empty response from AI service.');
        }

        return $content;
    }

    /**
     * Parse the AI response and store names in the database.
     */
    protected function parseAndStoreNames(string $response, string $countryCode, string $gender): array
    {
        // Clean up the response
        $cleaned = $response;
        $cleaned = preg_replace('/^```json\s*/i', '', $cleaned);
        $cleaned = preg_replace('/^```\s*/i', '', $cleaned);
        $cleaned = preg_replace('/\s*```$/i', '', $cleaned);
        $cleaned = trim($cleaned);

        // Try to parse JSON
        $names = json_decode($cleaned, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Failed to parse AI response for names', [
                'error' => json_last_error_msg(),
                'response' => substr($response, 0, 500),
            ]);
            throw new \Exception('Failed to parse AI response. Please try again.');
        }

        if (!is_array($names) || empty($names)) {
            throw new \Exception('AI returned no names. Please try again.');
        }

        $created = 0;
        $duplicates = 0;
        $errors = 0;

        foreach ($names as $nameData) {
            if (!isset($nameData['given_name']) || !isset($nameData['family_name'])) {
                $errors++;
                continue;
            }

            $givenName = trim($nameData['given_name']);
            $familyName = trim($nameData['family_name']);

            if (empty($givenName) || empty($familyName)) {
                $errors++;
                continue;
            }

            // Check for duplicates
            $exists = PersonName::where('given_name', $givenName)
                ->where('family_name', $familyName)
                ->where('country_code', $countryCode)
                ->where('gender', $gender)
                ->exists();

            if ($exists) {
                $duplicates++;
                continue;
            }

            try {
                PersonName::create([
                    'given_name' => $givenName,
                    'family_name' => $familyName,
                    'country_code' => $countryCode,
                    'gender' => $gender,
                    'source' => 'ai_generated',
                    'is_active' => true,
                ]);
                $created++;
            } catch (\Exception $e) {
                Log::warning('Failed to create person name', [
                    'given_name' => $givenName,
                    'family_name' => $familyName,
                    'error' => $e->getMessage(),
                ]);
                $errors++;
            }
        }

        Log::info('Name generation completed', [
            'country_code' => $countryCode,
            'gender' => $gender,
            'total_received' => count($names),
            'created' => $created,
            'duplicates' => $duplicates,
            'errors' => $errors,
        ]);

        return [
            'total_received' => count($names),
            'created' => $created,
            'duplicates' => $duplicates,
            'errors' => $errors,
        ];
    }

    /**
     * Get a random name from the database for a country and gender.
     * Falls back to AI generation if not enough names exist.
     *
     * @param string $countryCode
     * @param string|null $gender
     * @param bool $fallbackToAi
     * @return array|null
     */
    public function getRandomName(string $countryCode, ?string $gender = null, bool $fallbackToAi = false): ?array
    {
        $name = PersonName::getRandomName($countryCode, $gender);

        if ($name) {
            return [
                'given_name' => $name->given_name,
                'family_name' => $name->family_name,
                'source' => 'database',
            ];
        }

        if ($fallbackToAi) {
            // Could implement single name generation here
            return null;
        }

        return null;
    }
}

