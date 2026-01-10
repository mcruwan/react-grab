# Services Reference

> All service classes with methods and usage.

---

## OptionsService

**File**: `app/Services/OptionsService.php`  
**Size**: 14KB

Centralized, cached interface for all dropdown option data.

### Methods

| Method | Returns | Cache Key |
|--------|---------|-----------|
| `getAllOptions()` | Array of all options | `all_options` |
| `getTitles()` | Titles array | `options.titles` |
| `getGenders()` | Genders array | `options.genders` |
| `getAcademicRanks()` | Academic ranks | `options.academic_ranks` |
| `getMainRegions()` | Main regions | `options.main_regions` |
| `getSubRegions()` | Hierarchical sub-regions | `options.sub_regions` |
| `getCountries()` | Countries array | `options.countries` |
| `getSubjectCategories()` | Broad categories | `options.subject_categories` |
| `getAllSubjects()` | All subjects | `options.all_subjects` |
| `getSubjectsByCategory()` | Grouped subjects | `options.subjects_by_category` |
| `getJobClassifications()` | Job classifications | `options.job_classifications` |
| `getUniversityTypes()` | University types | `options.university_types` |
| `getIndustries()` | Industries | `options.industries` |
| `getOrganizationSizes()` | Organization sizes | `options.organization_sizes` |
| `clearCache()` | void | Clears all option caches |

### Usage

```php
// Inject via constructor
public function __construct(protected OptionsService $optionsService) {}

// Use methods
$countries = $this->optionsService->getCountries();

// Or use helper
$countries = academic_options('countries');
```

### Configuration

```php
protected int $cacheTTL = 86400; // 24 hours
```

---

## AiPromptService

**File**: `app/Services/AiPromptService.php`  
**Size**: 5KB

Manages AI prompt retrieval, rendering, and versioning.

### Methods

| Method | Parameters | Returns |
|--------|------------|---------|
| `get($key)` | Prompt key | `?AiPrompt` |
| `render($key, $variables)` | Key, vars array | `['system' => ..., 'user' => ...]` |
| `getDefaultModelId($key)` | Prompt key | `?string` |
| `createVersion($prompt, $notes, $userId)` | Prompt, notes, user | `AiPromptVersion` |
| `rollback($prompt, $versionId)` | Prompt, version ID | void |
| `validateVariables($text, $vars)` | Prompt text, defined vars | Array of issues |
| `clearCache($key)` | Prompt key | void |
| `clearAllCaches()` | - | void |
| `getPromptInfo($key)` | Prompt key | `?array` |

### Usage

```php
$service = app(AiPromptService::class);

// Render a prompt with variables
$rendered = $service->render('academic_generator', [
    'university_name' => 'Harvard',
    'subject' => 'Engineering',
]);

// Get default model
$modelId = $service->getDefaultModelId('academic_generator');
```

---

## AcademicGeneratorService

**File**: `app/Services/AcademicGeneratorService.php`  
**Size**: 72KB

Generates realistic, QS-optimized academic profiles using AI.

### Key Methods

| Method | Purpose |
|--------|---------|
| `generate($params)` | Generate single academic profile |
| `generateBatch($params, $count)` | Generate multiple profiles |
| `buildPrompt($university, $subject, $options)` | Build AI prompt |
| `parseResponse($response)` | Parse AI JSON response |
| `validateProfile($profile)` | Validate generated profile |

### Parameters

```php
$result = $service->generate([
    'university_id' => 1,
    'subject' => 'engineering',
    'optimize_for_qs' => true,
    'use_names_db' => true,
    'country' => 'US',
]);
```

### QS Optimization

When `optimize_for_qs` is true:
- Senior job titles (Professor, Department Head)
- Years in academia: 10-25+
- Active research: true
- Regional knowledge: All regions

---

## NameGeneratorService

**File**: `app/Services/NameGeneratorService.php`  
**Size**: 25KB

Generates culturally accurate names for specific countries.

### Key Methods

| Method | Purpose |
|--------|---------|
| `generate($country, $gender, $count)` | Generate names via AI |
| `getFromDatabase($country, $gender)` | Get existing names |
| `validateNames($names)` | Validate name format |
| `saveNames($names)` | Save to database |

### Usage

```php
$names = $service->generate('JP', 'female', 20);
// Returns array of Japanese female names
```

---

## SpotlightService

**File**: `app/Services/SpotlightService.php`  
**Size**: 14KB

Manages spotlight university logic for surveys.

### Key Methods

| Method | Purpose |
|--------|---------|
| `getEligibleSpotlightsForAcademic($survey, $academic)` | Get eligible spotlights |
| `getSpotlightUniversitiesForAcademic($survey, $academic)` | Get classified as domestic/intl |
| `logSpotlightExposuresForAcademic($spotlights, $academic)` | Log exposures |
| `logExposure($spotlight, $participant, $shownAs)` | Log single exposure |
| `isDomesticForAcademic($university, $academic)` | Check if domestic |
| `getDashboardStats($surveyId)` | Get analytics |

### Usage

```php
$service = app(SpotlightService::class);

// Get spotlights for voting page
$data = $service->getSpotlightUniversitiesForAcademic($survey, $academic);

// $data contains:
// - domestic: Collection of universities
// - international: Collection of universities
// - spotlight_ids: Array of IDs
// - spotlights: Collection of SpotlightUniversity models

// Log exposures on page submission
$service->logSpotlightExposuresForAcademic($data['spotlights'], $academic);
```

---

## SurveyResponseLogger

**File**: `app/Services/SurveyResponseLogger.php`  
**Size**: 18KB

Logs survey responses to relational tables.

### Key Methods

| Method | Purpose |
|--------|---------|
| `logVotingResponse($participation, $pageData)` | Log voting page data |
| `logSocialResponse($participation, $responses)` | Log social engagement |
| `createSnapshot($participation, $page)` | Create response snapshot |
| `logDisplayedUniversities($participation, $universities)` | Log what was shown |

### Usage

```php
$logger = app(SurveyResponseLogger::class);

// After voting page submission
$logger->logVotingResponse($participation, [
    'domestic_votes' => [1, 5, 23],
    'international_votes' => [45, 67, 89],
]);

// Create snapshot
$logger->createSnapshot($participation, 4);
```

---

## SurveyActivityLogger

**File**: `app/Services/SurveyActivityLogger.php`  
**Size**: 16KB

Centralized logging for survey events.

### Key Methods

| Method | Purpose |
|--------|---------|
| `logEvent($participation, $eventType, $data)` | Log generic event |
| `logPageView($participation, $page)` | Log page view |
| `logPageSubmit($participation, $page, $data)` | Log page submit |
| `logStart($participation)` | Log survey start |
| `logComplete($participation)` | Log survey completion |

### Event Types

| Type | Description |
|------|-------------|
| `survey_started` | Survey was started |
| `page_viewed` | Page was viewed |
| `page_submitted` | Page was submitted |
| `survey_completed` | Survey was completed |
| `url_accessed` | Survey URL was accessed |

---

## RankingAnalyticsService

**File**: `app/Services/RankingAnalyticsService.php`  
**Size**: 149KB

Analytics and reporting for university rankings.

### Key Methods

| Method | Purpose |
|--------|---------|
| `getProviderComparison($universityId)` | Compare across providers |
| `getHistoricalTrend($universityId, $providerId)` | Get ranking trend |
| `getRegionalAnalysis($region)` | Regional breakdown |
| `getSubjectAnalysis($subject)` | Subject breakdown |

---

## UniversitySubjectTaggerService

**File**: `app/Services/UniversitySubjectTaggerService.php`  
**Size**: 20KB

AI-assisted subject tagging for universities.

### Key Methods

| Method | Purpose |
|--------|---------|
| `suggestSubjects($university)` | Get AI subject suggestions |
| `applyTags($university, $subjects)` | Apply tags to university |
| `removeTags($university, $subjects)` | Remove tags |
| `syncTags($university, $subjects)` | Sync all tags |

---

## Service Registration

Services are typically resolved via Laravel's service container:

```php
// Via dependency injection (preferred)
public function __construct(
    protected OptionsService $optionsService,
    protected SpotlightService $spotlightService,
) {}

// Via app() helper
$service = app(OptionsService::class);

// Via facade (if registered)
OptionsService::getCountries();
```

---

## Service Patterns

### Constructor Injection

```php
class MyController extends Controller
{
    public function __construct(
        protected OptionsService $optionsService,
        protected AiPromptService $aiPromptService,
    ) {}
}
```

### Caching Pattern

```php
public function getData(): array
{
    return Cache::remember('cache_key', $this->cacheTTL, function() {
        return Model::query()->get()->toArray();
    });
}
```

### Transaction Pattern

```php
public function process(): void
{
    DB::transaction(function () {
        // Multiple database operations
        Model::create([...]);
        OtherModel::update([...]);
    });
}
```
