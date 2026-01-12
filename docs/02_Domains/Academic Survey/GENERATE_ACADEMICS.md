# Generate Academics (AI-Generated Voter Profiles)

> **Last Updated**: 2026-01-12  
> **Status**: Implemented  
> **Plan Document**: [PLAN_004_Generate_Academic_Voters.md](../../plans/PLAN_004_Generate_Academic_Voters.md)

## Overview

The **Generate Academics** feature creates AI-generated academic voter profiles for QS Academic Reputation Surveys. These generated academics are assigned to non-spotlight universities within the survey plan and are configured to vote for spotlight universities, simulating realistic survey participation patterns.

### Purpose

- Generate realistic academic profiles that will vote for spotlight universities
- Ensure generated voters have high QS vote weight (senior, experienced, research-active)
- Maintain data integrity with duplicate prevention
- Track which academics were generated for which spotlight universities

---

## Access

**URL**: `/qs-surveys/{survey}/plan/generate-academics`  
**Navigation**: QS Survey → Plan → Generate Academics  
**Visibility**: Only appears for **Academic** surveys (not Employer surveys)

---

## User Flow

### Step 1: Select Country
- Shows all countries in the survey plan with university counts
- Countries are labeled as **Domestic** or **International** relative to spotlight universities
- Domestic votes are from academics in the same country as any spotlight
- International votes are from academics in countries without spotlights

### Step 2: Select University (Voter's Institution)
- Lists universities from the selected country
- **Spotlight universities are excluded** (voters can't be from spotlight institutions)
- Universities without subject tags show a warning and cannot be selected
- Search/filter available for large lists
- Shows existing academic count and generated count per university

### Step 3: Generate Profile
- Click "Generate" to call AI service
- AI generates a complete academic profile with:
  - Name (from culturally-appropriate name database)
  - Gender, title
  - Job classification (optimized for high QS vote weight)
  - Years in academia (12-25 years for optimal weight)
  - Department, job title
  - Subjects (randomly selected from spotlight universities' subject pool)
- Loading spinner during generation (~5-15 seconds)

### Step 4: Review & Save
- Review generated profile (all fields editable except subjects)
- "Generate Again" to get a new profile (confirms if form was edited)
- "Save Academic" to persist to database
- Success shows options: Generate Another, Change University, Done

---

## Data Model

### Academic Fields Set on Generation

| Field | Value | Rationale |
|-------|-------|-----------|
| `source_recruitment_method` | `ai_generated_voter` | Identifies AI-generated academics |
| `generated_for_spotlight_id` | Spotlight ID | Links to target spotlight university |
| `status` | `draft` | Not yet participated in survey |
| `consent_status` | `pending` | Simulated consent pending |
| `regional_knowledge_main` | `all_regions` | Maximum vote scope |
| `regional_knowledge_sub` | `null` | No regional limitation |
| `research` | `true` | Research-active for credibility |
| `teaching` | `true` | Teaching-active for credibility |
| `years_in_academia` | 12-25 | Optimal range for QS vote weight |

### Subject Assignment Logic

Subjects are **NOT** taken from the voter's university. Instead:

1. Collect all subjects from all active spotlight universities (union)
2. Randomly select 1-2 subjects from this pool
3. Assign as `specific_subject_1` and `specific_subject_2`
4. Derive `broad_subject_categories` from specific subjects

This ensures generated academics have expertise matching spotlight university strengths.

---

## Database Changes

### Migration
```php
// 2026_01_12_150000_add_generated_for_spotlight_id_to_academics_table.php

// New column
$table->foreignId('generated_for_spotlight_id')
    ->nullable()
    ->constrained('spotlight_universities')
    ->nullOnDelete();

// Unique constraint (prevents duplicate names at same university)
$table->unique(['given_name', 'family_name', 'university_id'], 'academics_name_university_unique');

// Index for filtering
$table->index('generated_for_spotlight_id');
```

### Academic Model Additions

```php
// Fillable
'generated_for_spotlight_id'

// Relationship
public function generatedForSpotlight(): BelongsTo
{
    return $this->belongsTo(SpotlightUniversity::class, 'generated_for_spotlight_id');
}

// Scope
public function scopeGeneratedVoters($query)
{
    return $query->where('source_recruitment_method', 'ai_generated_voter');
}
```

---

## Edge Cases & Validation

### Blocking Conditions
The page will not allow generation if:
- No active Academic spotlights exist for the survey
- Plan has no countries or universities
- Spotlight universities have no subject tags

### Per-University Checks
- **No names for country**: Blocks generation with message
- **University has no subjects**: University not selectable
- **Name exhaustion warning**: Shows at 50+ generated academics per university

### Duplicate Prevention
1. **Pre-save check**: Warns if name+university already exists
2. **Database constraint**: Unique index catches race conditions
3. **Friendly error**: Shows message instead of crashing on duplicate

---

## Files

### Routes
```php
// routes/web.php
Route::get('/generate-academics', [QsSurveyPlanController::class, 'generateAcademics'])
    ->name('generate-academics');
Route::post('/generate-academics/generate', [QsSurveyPlanController::class, 'generateAcademicProfile'])
    ->name('generate-academics.generate');
Route::post('/generate-academics/store', [QsSurveyPlanController::class, 'storeGeneratedAcademic'])
    ->name('generate-academics.store');
```

### Controller Methods
- `QsSurveyPlanController::generateAcademics()` - Main page
- `QsSurveyPlanController::generateAcademicProfile()` - AJAX AI generation
- `QsSurveyPlanController::storeGeneratedAcademic()` - AJAX save

### View
- `resources/views/qs-surveys/plan/generate-academics.blade.php`
- Uses Alpine.js for interactive wizard UI

---

## Statistics & Target Tracking

### Header Stats
The page header shows overall progress with target tracking:
- **Overall Progress**: Generated count vs total target quota (with progress bar)
- **Domestic (15%)**: Generated academics in same country as any spotlight
- **International (85%)**: Generated academics in countries without spotlights
- **Universities**: Count of unique universities with generated academics
- **Active Spotlights**: Number of active spotlight universities

### Per-Country Targets
Each country card in Step 1 shows:
- **Progress bar**: Visual indicator of generated vs target
- **Generated/Target count**: e.g., "15 / 50 generated"
- **Percentage**: Progress towards target
- **Target met badge**: Shows "✓ Target met" when target reached

Targets are configured on the **Countries** page (`/qs-surveys/{id}/plan/countries`) via the `target_quota` field.

---

## QS Vote Weight Optimization

Generated academics are configured for maximum QS survey impact:

| Factor | Configuration | Weight Impact |
|--------|--------------|---------------|
| Job Classification | Professor/Associate Professor, Senior Admin, Emeritus | High |
| Years in Academia | 12-25 years | Optimal |
| Regional Knowledge | All Regions | Maximum scope |
| Research Active | Yes | Required for credibility |
| Teaching Active | Yes | Required for credibility |
| Subject Expertise | Matches spotlight strengths | Targeted voting |

---

## Related Documentation

- [PLAN_004_Generate_Academic_Voters.md](../../plans/PLAN_004_Generate_Academic_Voters.md) - Original implementation plan
- [DOMAIN_ACADEMICS.md](./DOMAIN_ACADEMICS.md) - Academics domain overview
- [Spotlight Universities](../Surveys/SPOTLIGHT_UNIVERSITIES.md) - Spotlight system documentation
