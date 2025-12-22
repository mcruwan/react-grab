# AI Prompt Integration Guide

**For AI Agents: How to Add New AI-Powered Features**

---

## Critical Rule for AI Agents

⚠️ **NEVER hardcode AI prompts in controllers or views.**

When implementing ANY new AI-powered feature:
1. **First** → Create the prompt in the AI Prompt Management System
2. **Then** → Integrate it into the target location using `AiPromptService`

This ensures:
- ✅ Centralized prompt management
- ✅ Version control and history
- ✅ Non-technical users can edit prompts without code changes
- ✅ Consistency across the application
- ✅ Proper variable validation and replacement

---

## Architecture Overview

### Components

```
┌─────────────────────────────────────────────────────────────────┐
│ AI Prompt Management System                                      │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Database Tables:                                                │
│  ├─ ai_prompt_categories (categorization)                        │
│  ├─ ai_prompts (current prompts + config)                        │
│  └─ ai_prompt_versions (history + rollback)                      │
│                                                                   │
│  Models:                                                          │
│  ├─ AiPromptCategory                                             │
│  ├─ AiPrompt (with caching, validation, rendering)               │
│  └─ AiPromptVersion                                              │
│                                                                   │
│  Service Layer:                                                   │
│  └─ AiPromptService (business logic, caching, versioning)        │
│                                                                   │
│  UI:                                                              │
│  ├─ /settings/ai-prompts (dashboard)                             │
│  ├─ /settings/ai-prompts/{id} (view prompt)                      │
│  └─ /settings/ai-prompts/{id}/edit (edit prompt)                 │
│                                                                   │
│  API:                                                             │
│  └─ /api/ai-prompts/{key} (fetch prompt for frontend)            │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

### Key Concepts

1. **Prompt Key**: Unique identifier (e.g., `university_lookup`, `subject_suggest`)
2. **Categories**: Organize prompts by feature area (e.g., "University Management", "Survey Tools")
3. **Variables**: Placeholders in prompts (e.g., `{university_name}`, `{country_context}`)
4. **Versioning**: Automatic history tracking with rollback capability
5. **Default Model**: Each prompt can specify a preferred AI model
6. **Caching**: Prompts are cached for performance (auto-invalidation on update)

---

## Step-by-Step Integration Process

### Step 1: Create the Prompt in Database

**Option A: Using the UI (Recommended for non-technical users)**

1. Navigate to **Settings → AI Prompts**
2. Find the appropriate category (or note that a new one may be needed)
3. Click **Add New Prompt** (feature to be added)
4. Fill in the form:
   - **Key**: Unique identifier (snake_case, e.g., `university_country_suggest`)
   - **Name**: Human-readable name (e.g., "University Country Suggestion")
   - **Category**: Select appropriate category
   - **Usage Location**: Where it's used (e.g., "University Import Tool")
   - **Default Model**: Select preferred AI model (optional)
   - **System Message**: Instructions for the AI's role/behavior
   - **User Prompt**: The actual prompt template with variables
   - **Variables**: Define all `{placeholders}` used in prompts

**Option B: Using a Seeder (Recommended for AI agents)**

Create or update a seeder file:

```php
// database/seeders/AiPromptSeeder.php

use App\Models\AiPromptCategory;
use App\Models\AiPrompt;
use App\Models\AiPromptVersion;

// 1. Find or create the category
$category = AiPromptCategory::firstOrCreate(
    ['slug' => 'university-management'],
    [
        'name' => 'University Management',
        'description' => 'AI prompts for university-related features',
        'sort_order' => 1,
        'is_active' => true,
    ]
);

// 2. Create the prompt
$prompt = AiPrompt::create([
    'category_id' => $category->id,
    'key' => 'university_country_suggest', // UNIQUE identifier
    'name' => 'University Country Suggestion',
    'description' => 'Suggests the country for a university based on its name',
    'usage_location' => 'University Import Tool',
    'default_model_id' => 'anthropic/claude-3.5-sonnet', // Optional
    'system_message' => 'You are a helpful assistant specializing in higher education geography. Your task is to identify the country where a university is located based on its name.',
    'user_prompt' => 'University name: {university_name}

Please identify the country where this university is located. Respond with ONLY the country name, nothing else.',
    'variables' => [
        [
            'name' => 'university_name',
            'description' => 'The name of the university to look up',
            'required' => true,
        ],
    ],
    'is_active' => true,
]);

// 3. Create the initial version (for history tracking)
AiPromptVersion::create([
    'ai_prompt_id' => $prompt->id,
    'version_number' => 1,
    'default_model_id' => $prompt->default_model_id,
    'system_message' => $prompt->system_message,
    'user_prompt' => $prompt->user_prompt,
    'variables' => $prompt->variables,
    'changed_by' => 'System',
    'change_notes' => 'Initial prompt creation',
]);
```

**Run the seeder:**

```bash
php artisan db:seed --class=AiPromptSeeder
```

### Step 2: Integrate in Controller

**Pattern: Use `AiPromptService` in controllers**

```php
// app/Http/Controllers/YourController.php

namespace App\Http\Controllers;

use App\Services\AiPromptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class YourController extends Controller
{
    // Inject the service via constructor
    public function __construct(
        protected AiPromptService $aiPromptService
    ) {}

    public function aiFeature(Request $request)
    {
        // Validate the input
        $validated = $request->validate([
            'university_name' => 'required|string|max:255',
            'ai_model' => 'nullable|string',
            // ... other fields
        ]);

        // Prepare variables for the prompt
        $variables = [
            'university_name' => $validated['university_name'],
            // Add all required variables
        ];

        // Render the prompt (validates variables automatically)
        $prompt = $this->aiPromptService->render('university_country_suggest', $variables);

        // Get the default model (if user didn't select one)
        $modelId = $validated['ai_model'] 
            ?? $this->aiPromptService->getDefaultModelId('university_country_suggest') 
            ?? 'anthropic/claude-3.5-sonnet'; // Fallback

        // Call the AI API
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.openrouter.api_key'),
            'HTTP-Referer' => config('app.url'),
            'X-Title' => config('app.name'),
        ])
        ->timeout(30)
        ->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => $modelId,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $prompt['system_message'],
                ],
                [
                    'role' => 'user',
                    'content' => $prompt['user_prompt'],
                ],
            ],
            'temperature' => 0.7,
            'max_tokens' => 500,
        ]);

        // Handle the response
        if ($response->successful()) {
            $aiResult = $response->json('choices.0.message.content');
            
            return response()->json([
                'success' => true,
                'result' => $aiResult,
            ]);
        }

        // Handle errors
        return response()->json([
            'success' => false,
            'error' => 'AI request failed: ' . $response->body(),
        ], $response->status());
    }
}
```

### Step 3: Integrate in Frontend (Blade + Alpine.js)

**Pattern: Fetch prompt dynamically for display and default model**

```blade
<!-- resources/views/your-feature/form.blade.php -->

<div x-data="{
    modelId: '',
    models: [],
    showPromptViewer: false,
    promptData: null,
    promptLoading: false,

    async loadModels() {
        try {
            const response = await fetch('/api/ai-models');
            this.models = await response.json();

            // Fetch default model from prompt
            try {
                const promptResponse = await fetch('/api/ai-prompts/university_country_suggest');
                const promptData = await promptResponse.json();
                
                if (promptData.default_model_id) {
                    const defaultModel = this.models.find(m => m.id === promptData.default_model_id);
                    if (defaultModel) {
                        this.modelId = defaultModel.id;
                        return;
                    }
                }
            } catch (e) {
                console.error('Could not fetch prompt defaults:', e);
            }

            // Fallback: select first model
            if (this.models.length > 0) {
                this.modelId = this.models[0].id;
            }
        } catch (error) {
            console.error('Failed to load AI models:', error);
        }
    },

    async loadPrompt() {
        this.promptLoading = true;
        try {
            const response = await fetch('/api/ai-prompts/university_country_suggest');
            this.promptData = await response.json();
        } catch (error) {
            console.error('Failed to load prompt:', error);
        } finally {
            this.promptLoading = false;
        }
    },
    
    async performAiLookup() {
        // ... your AI lookup logic
    }
}" x-init="loadModels()">

    <!-- AI Model Selector -->
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            AI Model
        </label>
        <select x-model="modelId" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700">
            <template x-for="model in models" :key="model.id">
                <option :value="model.id" x-text="model.name"></option>
            </template>
        </select>
    </div>

    <!-- View Prompt Button -->
    <button 
        type="button"
        @click="showPromptViewer = true; loadPrompt();"
        class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        </svg>
        View Prompt
    </button>

    <!-- Prompt Viewer Modal -->
    <div x-show="showPromptViewer" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         @keydown.escape.window="showPromptViewer = false">
        
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 @click="showPromptViewer = false"></div>

            <!-- Modal -->
            <div class="relative inline-block w-full max-w-3xl bg-white dark:bg-gray-800 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8">
                
                <!-- Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        AI Prompt
                    </h3>
                    <button 
                        type="button"
                        @click="showPromptViewer = false"
                        class="text-gray-400 hover:text-gray-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Content -->
                <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
                    <template x-if="promptLoading">
                        <div class="text-center py-8 text-gray-500">Loading prompt...</div>
                    </template>

                    <template x-if="!promptLoading && promptData">
                        <div class="space-y-6">
                            <!-- System Message -->
                            <div>
                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    System Message
                                </h4>
                                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-sm text-gray-700 dark:text-gray-300 font-mono whitespace-pre-wrap"
                                     x-text="promptData.system_message"></div>
                            </div>

                            <!-- User Prompt -->
                            <div>
                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    User Prompt Template
                                </h4>
                                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-sm text-gray-700 dark:text-gray-300 font-mono whitespace-pre-wrap"
                                     x-text="promptData.user_prompt"></div>
                            </div>

                            <!-- Variables -->
                            <div x-show="promptData.variables && promptData.variables.length > 0">
                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Variables
                                </h4>
                                <ul class="space-y-2">
                                    <template x-for="variable in promptData.variables" :key="variable.name">
                                        <li class="bg-gray-50 dark:bg-gray-900 rounded-lg p-3">
                                            <code class="text-sm font-mono text-blue-600 dark:text-blue-400"
                                                  x-text="'{' + variable.name + '}'"></code>
                                            <span class="text-xs text-red-500 ml-1" x-show="variable.required">*required</span>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1"
                                               x-text="variable.description"></p>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Footer -->
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                    <button 
                        type="button"
                        @click="showPromptViewer = false"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
```

---

## Complete Integration Example

### Example: Adding "Subject Area Suggestion" Feature

**User Request**: *"Add an AI feature that suggests relevant subject areas for a university based on its name and country."*

#### Step 1: Create Prompt via Seeder

```php
// database/seeders/AiPromptSeeder.php

$category = AiPromptCategory::where('slug', 'university-management')->first();

$prompt = AiPrompt::create([
    'category_id' => $category->id,
    'key' => 'university_subject_suggest',
    'name' => 'University Subject Area Suggestion',
    'description' => 'Suggests relevant academic subject areas based on university profile',
    'usage_location' => 'University Editor - Subject Tagging Section',
    'default_model_id' => 'anthropic/claude-3.5-sonnet',
    'system_message' => 'You are an expert in higher education and academic categorization. Your task is to suggest relevant academic subject areas that a university likely offers based on its name and country. Consider the university\'s likely specialization, regional characteristics, and common degree programs.',
    'user_prompt' => 'University: {university_name}
Country: {country}

Based on this information, suggest 5-10 relevant academic subject areas this university likely offers. Format your response as a simple list, one subject per line.',
    'variables' => [
        [
            'name' => 'university_name',
            'description' => 'The name of the university',
            'required' => true,
        ],
        [
            'name' => 'country',
            'description' => 'The country where the university is located',
            'required' => true,
        ],
    ],
    'is_active' => true,
]);

AiPromptVersion::create([
    'ai_prompt_id' => $prompt->id,
    'version_number' => 1,
    'default_model_id' => $prompt->default_model_id,
    'system_message' => $prompt->system_message,
    'user_prompt' => $prompt->user_prompt,
    'variables' => $prompt->variables,
    'changed_by' => 'System',
    'change_notes' => 'Initial creation for subject area suggestion feature',
]);
```

Run: `php artisan db:seed --class=AiPromptSeeder`

#### Step 2: Add Controller Method

```php
// app/Http/Controllers/UniversityController.php

public function suggestSubjects(Request $request)
{
    $validated = $request->validate([
        'university_name' => 'required|string|max:255',
        'country' => 'required|string|max:100',
        'ai_model' => 'nullable|string',
    ]);

    // Render the prompt
    $prompt = $this->aiPromptService->render('university_subject_suggest', [
        'university_name' => $validated['university_name'],
        'country' => $validated['country'],
    ]);

    // Get model ID
    $modelId = $validated['ai_model'] 
        ?? $this->aiPromptService->getDefaultModelId('university_subject_suggest')
        ?? 'anthropic/claude-3.5-sonnet';

    // Call AI
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . config('services.openrouter.api_key'),
        'HTTP-Referer' => config('app.url'),
        'X-Title' => config('app.name'),
    ])
    ->timeout(30)
    ->post('https://openrouter.ai/api/v1/chat/completions', [
        'model' => $modelId,
        'messages' => [
            ['role' => 'system', 'content' => $prompt['system_message']],
            ['role' => 'user', 'content' => $prompt['user_prompt']],
        ],
        'temperature' => 0.7,
        'max_tokens' => 1000,
    ]);

    if ($response->successful()) {
        $suggestions = $response->json('choices.0.message.content');
        
        // Parse the line-separated response
        $subjectList = array_filter(
            array_map('trim', explode("\n", $suggestions))
        );

        return response()->json([
            'success' => true,
            'subjects' => $subjectList,
        ]);
    }

    return response()->json([
        'success' => false,
        'error' => 'Failed to generate suggestions',
    ], 500);
}
```

#### Step 3: Add Route

```php
// routes/web.php

Route::middleware(['auth', 'super_admin'])->group(function () {
    // ... existing routes
    
    Route::post('/universities/suggest-subjects', [UniversityController::class, 'suggestSubjects'])
        ->name('universities.suggest-subjects');
});
```

#### Step 4: Add Frontend UI

```blade
<!-- In your university edit form -->

<div class="mb-6" x-data="{
    showSubjectSuggest: false,
    suggestLoading: false,
    suggestions: [],
    modelId: '',
    models: [],
    promptData: null,

    async loadModels() {
        const response = await fetch('/api/ai-models');
        this.models = await response.json();
        
        // Get default from prompt
        try {
            const promptResponse = await fetch('/api/ai-prompts/university_subject_suggest');
            this.promptData = await promptResponse.json();
            
            if (this.promptData.default_model_id) {
                const defaultModel = this.models.find(m => m.id === this.promptData.default_model_id);
                if (defaultModel) {
                    this.modelId = defaultModel.id;
                    return;
                }
            }
        } catch (e) {
            console.error('Could not fetch prompt:', e);
        }
        
        if (this.models.length > 0) {
            this.modelId = this.models[0].id;
        }
    },

    async suggestSubjects() {
        this.suggestLoading = true;
        try {
            const response = await fetch('/universities/suggest-subjects', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').content
                },
                body: JSON.stringify({
                    university_name: document.querySelector('[name=\"name\"]').value,
                    country: document.querySelector('[name=\"country\"]').value,
                    ai_model: this.modelId
                })
            });

            const data = await response.json();
            
            if (data.success) {
                this.suggestions = data.subjects;
            } else {
                alert('Failed to generate suggestions');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred');
        } finally {
            this.suggestLoading = false;
        }
    }
}" x-init="loadModels()">

    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        Subject Areas
    </label>

    <!-- AI Suggest Button -->
    <button 
        type="button"
        @click="showSubjectSuggest = !showSubjectSuggest"
        class="mb-3 inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg hover:from-purple-600 hover:to-pink-600 transition-all">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
        </svg>
        AI Suggest Subjects
    </button>

    <!-- AI Suggest Panel -->
    <div x-show="showSubjectSuggest" x-collapse class="mb-4 p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg border border-purple-200 dark:border-purple-800">
        <div class="flex items-center justify-between mb-3">
            <h4 class="font-semibold text-purple-900 dark:text-purple-100">AI-Powered Subject Suggestions</h4>
            <button type="button" @click="loadPrompt(); showPromptViewer = true" class="text-xs text-purple-600 hover:text-purple-700">
                View Prompt
            </button>
        </div>

        <select x-model="modelId" class="w-full mb-3 rounded-lg">
            <template x-for="model in models" :key="model.id">
                <option :value="model.id" x-text="model.name"></option>
            </template>
        </select>

        <button 
            type="button"
            @click="suggestSubjects()"
            :disabled="suggestLoading"
            class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 disabled:opacity-50">
            <span x-show="!suggestLoading">Generate Suggestions</span>
            <span x-show="suggestLoading">Generating...</span>
        </button>

        <div x-show="suggestions.length > 0" class="mt-4">
            <h5 class="text-sm font-semibold mb-2">Suggested Subjects:</h5>
            <ul class="space-y-1">
                <template x-for="subject in suggestions" :key="subject">
                    <li class="flex items-center justify-between p-2 bg-white dark:bg-gray-800 rounded">
                        <span class="text-sm" x-text="subject"></span>
                        <button type="button" class="text-xs text-blue-600 hover:text-blue-700">Add</button>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    <!-- Your existing subject management UI -->
    <!-- ... -->
</div>
```

---

## API Reference

### AiPromptService Methods

```php
// Get a prompt (cached)
$prompt = $aiPromptService->get('prompt_key');
// Returns: AiPrompt model or null

// Render a prompt with variables (validates automatically)
$rendered = $aiPromptService->render('prompt_key', [
    'variable_name' => 'value',
]);
// Returns: ['system_message' => '...', 'user_prompt' => '...']
// Throws: \InvalidArgumentException if validation fails

// Get default model ID
$modelId = $aiPromptService->getDefaultModelId('prompt_key');
// Returns: string|null

// Get prompt info for API
$info = $aiPromptService->getPromptInfo('prompt_key');
// Returns: array with key, name, description, system_message, user_prompt, variables, default_model_id

// Create a version (automatically done on update)
$version = $aiPromptService->createVersion($prompt, 'Admin', 'Updated for clarity');

// Rollback to a previous version
$aiPromptService->rollback($promptId, $versionNumber);

// Clear cache for a prompt
$aiPromptService->clearCache('prompt_key');

// Clear all prompt caches
$aiPromptService->clearAllCaches();
```

### API Endpoint

```
GET /api/ai-prompts/{key}
```

**Response:**
```json
{
  "key": "university_lookup",
  "name": "University Information Lookup",
  "description": "Fetches comprehensive university information",
  "system_message": "You are a helpful assistant...",
  "user_prompt": "University: {university_name}\nCountry: {country_context}...",
  "variables": [
    {
      "name": "university_name",
      "description": "The name of the university",
      "required": true
    }
  ],
  "default_model_id": "anthropic/claude-3.5-sonnet"
}
```

---

## Checklist for AI Agents

When adding a new AI-powered feature, verify:

- [ ] Created prompt in database (via seeder or UI)
- [ ] Defined all variables used in prompt
- [ ] **Verified prompt output fields match actual database schema**
- [ ] Set appropriate category and usage_location
- [ ] Chose a default_model_id (or left null for user choice)
- [ ] Created initial version entry
- [ ] Injected `AiPromptService` in controller constructor
- [ ] Used `render()` method with all required variables
- [ ] Used `getDefaultModelId()` for model fallback
- [ ] **Updated controller to save all generated fields with correct field names**
- [ ] Handled API errors gracefully
- [ ] Frontend fetches prompt via `/api/ai-prompts/{key}` for display
- [ ] Frontend pre-selects default model from prompt
- [ ] Added "View Prompt" button for transparency
- [ ] Tested variable validation (try missing/invalid variables)
- [ ] Verified caching works (check performance)
- [ ] Documented the new prompt in code comments

---

## Common Patterns

### Pattern 1: Simple AI Lookup (Single Input)

```php
// Controller
$prompt = $this->aiPromptService->render('entity_lookup', [
    'entity_name' => $request->input('name'),
]);

$modelId = $request->input('ai_model') 
    ?? $this->aiPromptService->getDefaultModelId('entity_lookup')
    ?? 'default-model';

// Call AI API...
```

### Pattern 2: Complex Multi-Variable Prompt

```php
// Controller
$prompt = $this->aiPromptService->render('complex_analysis', [
    'input_text' => $request->input('text'),
    'context' => $request->input('context'),
    'language' => $request->input('language') ?? 'English',
    'tone' => $request->input('tone') ?? 'professional',
    'max_length' => $request->input('max_length') ?? '500 words',
]);

// Variables can have defaults in the prompt definition
// Or be provided dynamically as shown above
```

### Pattern 3: Conditional Prompts Based on User Choice

```php
// Controller
$promptKey = match($request->input('analysis_type')) {
    'summary' => 'text_summary',
    'keywords' => 'keyword_extraction',
    'sentiment' => 'sentiment_analysis',
    default => 'general_analysis',
};

$prompt = $this->aiPromptService->render($promptKey, [
    'text' => $request->input('text'),
]);
```

### Pattern 4: Streaming Responses (Advanced)

```php
// Controller
$prompt = $this->aiPromptService->render('long_content_generation', $variables);

return response()->stream(function () use ($prompt, $modelId) {
    $client = new \GuzzleHttp\Client();
    $response = $client->post('https://openrouter.ai/api/v1/chat/completions', [
        'headers' => [
            'Authorization' => 'Bearer ' . config('services.openrouter.api_key'),
            'Accept' => 'text/event-stream',
        ],
        'json' => [
            'model' => $modelId,
            'messages' => [
                ['role' => 'system', 'content' => $prompt['system_message']],
                ['role' => 'user', 'content' => $prompt['user_prompt']],
            ],
            'stream' => true,
        ],
        'stream' => true,
    ]);

    $body = $response->getBody();
    while (!$body->eof()) {
        echo $body->read(1024);
        flush();
    }
}, 200, [
    'Content-Type' => 'text/event-stream',
    'Cache-Control' => 'no-cache',
    'X-Accel-Buffering' => 'no',
]);
```

---

## Troubleshooting

### Issue: Schema mismatch between prompt and database

**Problem**: Prompt generates fields that don't exist in database or uses wrong field names

**Solution**: 
1. Check the database migration to see actual field names and types
2. Compare with prompt output structure
3. Update prompt in seeder to match exact database field names (case-sensitive)
4. Update service's parseResponse() to handle correct field names
5. Update controller's Model::create() to use correct field names

**Example:**
```bash
# Check database schema
grep -A 50 "Schema::create('your_table'" database/migrations/*

# Compare with prompt fields
php artisan tinker --execute="\\App\\Models\\AiPrompt::where('key', 'your_prompt')->first()->user_prompt"
```

**Recent Fixes**: 

1. **`academic_profile_generate` prompt (Generate with AI)**: 
   - Changed `broad_subject_categories` (array) → `broad_subject_category` (string)
   - Changed `regional_knowledge_main` → `regional_knowledge`
   - Removed `regional_knowledge_sub` and `subject_sub_specializations` (no longer in schema)
   - See: `docs/99_Archive/ACADEMIC_PROMPT_SCHEMA_FIX_2025_12_22.md`

2. **"Complete Profile with AI" feature (hardcoded prompts)**: 
   - Updated `AcademicGeneratorService::buildCompletionPrompt()` to use correct field names
   - Same field changes as above (regional_knowledge, broad_subject_category)
   - Updated parsing and validation in controller
   - See: `docs/99_Archive/ACADEMIC_COMPLETE_PROFILE_SCHEMA_FIX_2025_12_22.md`

**Key Lesson**: Always check **both** stored prompts (in `AiPromptSeeder`) **and** hardcoded prompts (in service methods) when schema changes occur.

### Issue: Variable validation fails

**Error**: `InvalidArgumentException: Missing required variables: {variable_name}`

**Solution**: Ensure all required variables are provided in the `render()` call:

```php
// Check prompt definition for required variables
$prompt = AiPrompt::where('key', 'your_prompt_key')->first();
dd($prompt->variables); // See which are required: true

// Provide all required variables
$rendered = $this->aiPromptService->render('your_prompt_key', [
    'required_var_1' => 'value1',
    'required_var_2' => 'value2',
]);
```

### Issue: Prompt not found

**Error**: Prompt with key 'xyz' not found

**Solution**: 
1. Check if seeder was run: `php artisan db:seed --class=AiPromptSeeder`
2. Verify the key in database: `SELECT * FROM ai_prompts WHERE key = 'xyz';`
3. Check spelling/case sensitivity

### Issue: Cache not updating

**Problem**: Edited prompt in UI but code still uses old version

**Solution**: Cache is automatically cleared on update, but you can manually clear:

```php
// Clear specific prompt cache
$this->aiPromptService->clearCache('prompt_key');

// Or clear all prompt caches
$this->aiPromptService->clearAllCaches();
```

### Issue: Default model not pre-selecting

**Problem**: Frontend doesn't pre-select the default AI model

**Solution**: Ensure frontend is fetching prompt and checking `default_model_id`:

```javascript
const promptResponse = await fetch('/api/ai-prompts/your_prompt_key');
const promptData = await promptResponse.json();

if (promptData.default_model_id) {
    const defaultModel = this.models.find(m => m.id === promptData.default_model_id);
    if (defaultModel) {
        this.modelId = defaultModel.id; // Pre-select it
    }
}
```

---

## Best Practices

### 1. **Descriptive Prompt Keys**
- ✅ `university_country_suggest`
- ✅ `survey_response_summarize`
- ❌ `prompt1`, `ai_thing`, `temp_prompt`

### 2. **Meaningful Variable Names**
- ✅ `{university_name}`, `{survey_responses}`, `{target_language}`
- ❌ `{data}`, `{input}`, `{x}`

### 3. **Clear System Messages**
- Define the AI's role, expertise, and expected behavior
- Be specific about output format

### 4. **Well-Documented Variables**
- Every variable should have a description
- Mark required vs optional clearly

### 5. **Appropriate Default Models**
- Use Claude for reasoning/analysis
- Use GPT-4 for creative tasks
- Use Perplexity for real-time information
- Leave null if no preference

### 6. **Version History**
- Always provide meaningful `change_notes` when updating prompts
- Test prompts before deploying changes

### 7. **Error Handling**
- Always handle AI API failures gracefully
- Provide fallback behavior
- Log errors with context

### 8. **Frontend Transparency**
- Always provide "View Prompt" button
- Show which model is being used
- Display loading states

---

## Security Considerations

### 1. **Input Validation**
```php
// ALWAYS validate user inputs before passing to prompts
$validated = $request->validate([
    'user_input' => 'required|string|max:1000',
    'ai_model' => 'nullable|string|in:' . implode(',', $allowedModels),
]);
```

### 2. **API Key Protection**
```php
// NEVER expose API keys in frontend
// Always call AI from backend controllers
```

### 3. **Rate Limiting**
```php
// Add rate limiting to AI endpoints
Route::middleware(['throttle:ai'])->group(function () {
    Route::post('/ai-feature', [Controller::class, 'method']);
});

// config/routes.php
'throttle:ai' => \Illuminate\Routing\Middleware\ThrottleRequests::class.':10,1', // 10 requests per minute
```

### 4. **Authorization**
```php
// Verify user has permission to use AI features
if (!auth()->user()->can('use-ai-features')) {
    abort(403);
}
```

### 5. **Output Sanitization**
```blade
{{-- When displaying AI-generated content, escape it --}}
<div>{{ $aiResponse }}</div>  {{-- Blade auto-escapes --}}

{{-- If you need to render HTML (be very careful!) --}}
<div>{!! \Purifier::clean($aiResponse) !!}</div>
```

---

## Migration from Hardcoded Prompts

If you find existing hardcoded AI prompts in the codebase:

### Step 1: Identify the Prompt

```php
// OLD CODE - HARDCODED
$systemMessage = "You are a helpful assistant...";
$userPrompt = "Analyze this: " . $input;

$response = Http::post('https://openrouter.ai/api/v1/chat/completions', [
    'messages' => [
        ['role' => 'system', 'content' => $systemMessage],
        ['role' => 'user', 'content' => $userPrompt],
    ],
    // ...
]);
```

### Step 2: Create Database Entry

```php
// Add to AiPromptSeeder.php
$prompt = AiPrompt::create([
    'key' => 'descriptive_key_for_this_prompt',
    'name' => 'Human Readable Name',
    'category_id' => $appropriateCategory->id,
    'usage_location' => 'ControllerName@methodName',
    'system_message' => "You are a helpful assistant...",
    'user_prompt' => "Analyze this: {input}",
    'variables' => [
        ['name' => 'input', 'description' => 'The text to analyze', 'required' => true],
    ],
    'is_active' => true,
]);

// Create initial version
AiPromptVersion::create([
    'ai_prompt_id' => $prompt->id,
    'version_number' => 1,
    'system_message' => $prompt->system_message,
    'user_prompt' => $prompt->user_prompt,
    'variables' => $prompt->variables,
    'changed_by' => 'Migration',
    'change_notes' => 'Migrated from hardcoded prompt in ControllerName',
]);
```

### Step 3: Refactor Controller

```php
// NEW CODE - DATABASE-DRIVEN
public function __construct(
    protected AiPromptService $aiPromptService
) {}

public function method(Request $request)
{
    $prompt = $this->aiPromptService->render('descriptive_key_for_this_prompt', [
        'input' => $request->input('field'),
    ]);

    $response = Http::post('https://openrouter.ai/api/v1/chat/completions', [
        'messages' => [
            ['role' => 'system', 'content' => $prompt['system_message']],
            ['role' => 'user', 'content' => $prompt['user_prompt']],
        ],
        // ...
    ]);
    
    // ... rest of logic
}
```

---

## Summary

**For every new AI-powered feature:**

1. ✅ **Create prompt in database** (seeder or UI)
2. ✅ **Use `AiPromptService`** in controller
3. ✅ **Fetch via API** in frontend
4. ✅ **Provide transparency** (View Prompt button)
5. ✅ **Handle errors** gracefully
6. ✅ **Test thoroughly** with various inputs

**Never:**
- ❌ Hardcode prompts in controllers or views
- ❌ Skip variable validation
- ❌ Expose API keys in frontend
- ❌ Forget error handling

---

## Further Reading

- **Main Files:**
  - `app/Services/AiPromptService.php` - Core business logic
  - `app/Models/AiPrompt.php` - Model with validation, caching, rendering
  - `app/Http/Controllers/AiPromptController.php` - Management UI
  - `database/seeders/AiPromptSeeder.php` - Initial data

- **Related Documentation:**
  - `docs/01_System/ARCHITECTURE.md` - Overall system architecture
  - `docs/02_Domains/Settings/DOMAIN_SETTINGS.md` - Settings domain
  - Plan file: `ai_prompt_management_system_*.plan.md` (in `.cursor/plans/`)

---

**Questions or issues?** Check the prompt management UI at `/settings/ai-prompts` or review existing implementations in `UniversityController@aiLookup`.
