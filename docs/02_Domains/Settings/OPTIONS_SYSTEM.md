# Options System

> Database-driven dropdown values with caching and centralized access.

---

## Overview

The Options System replaces hardcoded dropdown values with database-driven, cached options. All dropdown data (countries, subjects, job classifications, etc.) is stored in dedicated tables and retrieved via `OptionsService`.

**Benefits:**
- Admins can add/edit/disable options without code changes
- Consistent data across all forms
- Centralized caching for performance
- Shared trait for common behavior

---

## Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                      OPTIONS SYSTEM                              │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  RETRIEVAL LAYER                                                 │
│  ┌─────────────────┐     ┌─────────────────┐                    │
│  │ academic_options│────►│  OptionsService │                    │
│  │    (helper)     │     │   (caching)     │                    │
│  └─────────────────┘     └────────┬────────┘                    │
│                                   │                              │
│  MODEL LAYER                      ▼                              │
│  ┌─────────────────┐     ┌─────────────────┐                    │
│  │  OptionModel    │◄────│  Option Models  │                    │
│  │    (trait)      │     │  (25+ models)   │                    │
│  └─────────────────┘     └────────┬────────┘                    │
│                                   │                              │
│  DATABASE LAYER                   ▼                              │
│  ┌─────────────────────────────────────────────────────────┐    │
│  │  countries | regions | subjects | job_classifications   │    │
│  │  academic_ranks | industries | ... (25+ tables)         │    │
│  └─────────────────────────────────────────────────────────┘    │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## OptionModel Trait

All option models share the `OptionModel` trait for consistent behavior.

**File**: `app/Traits/OptionModel.php`

```php
trait OptionModel
{
    // Only active options
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // Order by sort_order, then name
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Get as key-value array for dropdowns
    public static function getOptions(): array
    {
        return static::active()
            ->ordered()
            ->pluck('name', static::hasSlug() ? 'slug' : 'code')
            ->toArray();
    }
}
```

---

## Standard Option Table Structure

All option tables share this structure:

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `slug` or `code` | string | Unique identifier for forms |
| `name` | string | Display name |
| `sort_order` | integer | Display order |
| `is_active` | boolean | Show in dropdowns |
| `created_at` | timestamp | Creation time |
| `updated_at` | timestamp | Last update |

Some tables have additional columns (e.g., `parent_id` for hierarchical data).

---

## Option Models List

### Academic Options

| Model | Table | Key Field |
|-------|-------|-----------|
| `AcademicRank` | `academic_ranks` | slug |
| `AcademicStatus` | `academic_statuses` | slug |
| `JobClassification` | `job_classifications` | slug |
| `ConsentStatus` | `consent_statuses` | slug |
| `EmailStatus` | `email_statuses` | slug |

### Geographic Options

| Model | Table | Key Field |
|-------|-------|-----------|
| `Country` | `countries` | code |
| `Region` | `regions` | slug |
| `Language` | `languages` | code |

### Subject Options

| Model | Table | Key Field |
|-------|-------|-----------|
| `SubjectCategory` | `subject_categories` | slug |
| `Subject` | `subjects` | slug |
| `SubjectSubSpecialization` | `subject_sub_specializations` | slug |

### University Options

| Model | Table | Key Field |
|-------|-------|-----------|
| `UniversityType` | `university_types` | slug |
| `UniversityStatus` | `university_statuses` | slug |
| `UniversityDataSource` | `university_data_sources` | slug |
| `ResearchOutputLevel` | `research_output_levels` | slug |

### Employer Options

| Model | Table | Key Field |
|-------|-------|-----------|
| `Industry` | `industries` | slug |
| `OrganizationSize` | `organization_sizes` | slug |
| `HiringDecisionLevel` | `hiring_decision_levels` | slug |
| `RecruitmentRegion` | `recruitment_regions` | slug |
| `GraduateBusinessProgram` | `graduate_business_programs` | slug |
| `HiringFunction` | `hiring_functions` | slug |
| `EducationLevel` | `education_levels` | slug |
| `OccupationalCategory` | `occupational_categories` | slug |
| `EmployerContactStatus` | `employer_contact_statuses` | slug |
| `EmployerConsentStatus` | `employer_consent_statuses` | slug |

### Other Options

| Model | Table | Key Field |
|-------|-------|-----------|
| `Title` | `titles` | slug |
| `Gender` | `genders` | slug |
| `SocialEngagementOption` | `social_engagement_options` | slug |

---

## OptionsService

Centralized service for retrieving all option data with caching.

**File**: `app/Services/OptionsService.php`

### Key Methods

| Method | Returns | Cache Key |
|--------|---------|-----------|
| `getAllOptions()` | All options as array | `all_options` |
| `getCountries()` | Countries array | `options.countries` |
| `getMainRegions()` | Main regions | `options.main_regions` |
| `getSubRegions()` | Hierarchical sub-regions | `options.sub_regions` |
| `getSubjectCategories()` | Broad categories | `options.subject_categories` |
| `getAllSubjects()` | All subjects | `options.all_subjects` |
| `getSubjectsByCategory()` | Subjects grouped | `options.subjects_by_category` |
| `getJobClassifications()` | Job classifications | `options.job_classifications` |
| `getAcademicRanks()` | Academic ranks | `options.academic_ranks` |
| `getIndustries()` | Industries | `options.industries` |
| `getOrganizationSizes()` | Organization sizes | `options.organization_sizes` |

### Caching

- **TTL**: 24 hours (86400 seconds)
- **Clear**: `OptionsService::clearCache()` clears all option caches

```php
protected int $cacheTTL = 86400; // 24 hours

public function getCountries(): array
{
    return Cache::remember('options.countries', $this->cacheTTL, function() {
        return Country::getOptions();
    });
}
```

---

## Helper Function

Global helper for accessing options anywhere.

**File**: `app/helpers.php`

```php
function academic_options(?string $key = null, mixed $default = null): mixed
{
    $service = app(OptionsService::class);
    $options = $service->getAllOptions();

    if ($key === null) {
        return $options;
    }

    return data_get($options, $key, $default);
}
```

### Usage Examples

```php
// Get all options
$allOptions = academic_options();

// Get countries
$countries = academic_options('countries');
// Returns: ['us' => 'United States', 'gb' => 'United Kingdom', ...]

// Get specific country
$countryName = academic_options('countries.us');
// Returns: 'United States'

// Get with default
$value = academic_options('nonexistent.key', 'default');
// Returns: 'default'

// Get subjects by category
$subjects = academic_options('specific_subjects_by_category');
// Returns: ['engineering' => ['cs' => 'Computer Science', ...], ...]
```

---

## Dynamic CRUD Routes

Instead of separate controllers per option type, `SettingsController` uses dynamic routes.

### Route Pattern

```
/settings/options/{type}
/settings/options/{type}/{id}
```

### Type Mapping

Controller maps URL types to model classes:

```php
protected array $optionModels = [
    'countries' => Country::class,
    'regions' => Region::class,
    'academic-ranks' => AcademicRank::class,
    'job-classifications' => JobClassification::class,
    'subject-categories' => SubjectCategory::class,
    'subjects' => Subject::class,
    'university-types' => UniversityType::class,
    'industries' => Industry::class,
    // ... more mappings
];
```

### Routes

| Method | Route | Action |
|--------|-------|--------|
| GET | `/settings/options/countries` | List countries |
| POST | `/settings/options/countries` | Create country |
| PUT | `/settings/options/countries/5` | Update country |
| DELETE | `/settings/options/countries/5` | Delete country |

---

## Hierarchical Options

Some options have parent-child relationships.

### Regions (Main → Sub)

```php
// Region model
public function parent(): BelongsTo
{
    return $this->belongsTo(Region::class, 'parent_id');
}

public function children(): HasMany
{
    return $this->hasMany(Region::class, 'parent_id');
}

// Get hierarchical structure
Region::getHierarchicalOptions();
// Returns: ['asia' => ['east_asia' => 'East Asia', 'south_asia' => 'South Asia', ...]]
```

### Subjects (Category → Subject)

```php
// SubjectCategory model
public function subjects(): HasMany
{
    return $this->hasMany(Subject::class);
}

// Get grouped structure
SubjectCategory::getOptionsWithSubjects();
// Returns: ['engineering' => ['cs' => 'Computer Science', 'ee' => 'Electrical Engineering', ...]]
```

---

## Static Options (Config Fallback)

Some options are still stored in config files as fallback:

**File**: `config/academic_options.php`

```php
return [
    'us_states' => [
        'AL' => 'Alabama',
        'AK' => 'Alaska',
        // ...
    ],
    'chinese_provinces' => [
        'BJ' => 'Beijing',
        'SH' => 'Shanghai',
        // ...
    ],
    'education_level_focus' => [...],
    'social_engagement_likert' => [...],
];
```

Accessed via `OptionsService`:

```php
public function getUsStates(): array
{
    return Cache::remember('options.us_states', $this->cacheTTL, function() {
        return config('academic_options.us_states', []);
    });
}
```

---

## Cache Invalidation

When options are modified, cache must be cleared.

### Manual Clear

```php
OptionsService::clearCache();
```

### Automatic Clear (in Controller)

```php
// After any CRUD operation
OptionsService::clearCache();

return redirect()->back()->with('success', 'Option updated.');
```

### Clear Specific Cache

```php
Cache::forget('options.countries');
```

---

## Adding a New Option Type

### 1. Create Migration

```php
Schema::create('new_options', function (Blueprint $table) {
    $table->id();
    $table->string('slug')->unique();
    $table->string('name');
    $table->integer('sort_order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
});
```

### 2. Create Model

```php
class NewOption extends Model
{
    use OptionModel, SoftDeletes;

    protected $fillable = ['slug', 'name', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
```

### 3. Add to OptionsService

```php
public function getNewOptions(): array
{
    return Cache::remember('options.new_options', $this->cacheTTL, 
        fn() => NewOption::getOptions()
    );
}

// Add to getAllOptions()
'new_options' => $this->getNewOptions(),

// Add to clearCache()
Cache::forget('options.new_options');
```

### 4. Add to Controller Mapping

```php
protected array $optionModels = [
    // ...
    'new-options' => NewOption::class,
];
```

---

## Best Practices

1. **Always use `academic_options()`** for retrieving options in views/controllers
2. **Clear cache** after any option CRUD operation
3. **Use `slug`** as the key field (not `id`) for form values
4. **Keep `is_active`** - don't delete options that might be referenced
5. **Use `sort_order`** for custom ordering
6. **Add to seeder** for fresh installs
