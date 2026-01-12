# PLAN 004: Generate Academic Voters for Spotlight Universities

**Created:** 2026-01-12  
**Updated:** 2026-01-12  
**Status:** Planning Complete (Revised)  
**Location:** QS Survey Plan Section → Generate Academics

---

## Overview

Implement a "Generate Academics" page under the QS Survey Plan section that generates voter academics who will vote FOR spotlight universities in the QS Academic Reputation Survey, following QS methodology rules for maximum vote weight optimization.

---

## Core Concept

Generate academic profiles (VOTERS) who will vote FOR spotlight universities in the QS survey. This is a simulation system to increase rankings.

**Critical Rules:**
- Voters must be from OTHER universities (QS rule: cannot vote for own institution)
- International voters are **5.67x more valuable** than domestic (85%/15% split)
- Specialists (1-2 subjects) weighted higher than generalists
- Senior academics (12-25 years) have maximum vote weight

```
┌─────────────────────────────────────────────────────────────────┐
│  SPOTLIGHT UNIVERSITY (e.g., NUS Singapore)                    │
│  = The university we want to BOOST in rankings                 │
│  = RECEIVES votes                                               │
└─────────────────────────────────────────────────────────────────┘
                              ▲
                              │ VOTES FOR
                              │
┌─────────────────────────────────────────────────────────────────┐
│  GENERATED ACADEMICS (Voters)                                   │
│  = Work at OTHER universities (NOT spotlight)                   │
│  = Cannot vote for own institution (QS rule)                    │
│  = Mix of:                                                      │
│    • Domestic (same country as spotlight) = 15% weight          │
│    • International (different country) = 85% weight (5.67x!)    │
└─────────────────────────────────────────────────────────────────┘
```

---

## QS Methodology Reference

### Academic Reputation (30% of total QS ranking)

**Domestic vs International Split:**

| Type | Weight | Implication |
|------|--------|-------------|
| Domestic (same country) | 15% | Need some, but less valuable |
| International (different country) | 85% | **5.67x more valuable!** |

**Nomination Limits per Academic:**
- Up to **10 domestic** universities (same country as academic)
- Up to **30 international** universities (different countries)
- Own institution: **BLOCKED** (cannot vote for own university)

**Vote Weight Multipliers:**

| Factor | Rule | Our Strategy |
|--------|------|--------------|
| Regional Familiarity | Higher weight if familiar with region | Set `regional_knowledge_main` = "all_regions" |
| Subject Expertise | **Specialists** weighted higher than generalists | Use 1-2 specific subjects, not broad |
| Seniority | Senior academics carry more weight | QS-optimized: 12-25 years |

**Year Weights (5-year rolling):**

| Year | Weight |
|------|--------|
| Year 1 (most recent) | 100% |
| Year 2 | 100% |
| Year 3 | 100% |
| Year 4 | 50% |
| Year 5 | 25% |

---

## Data Architecture

### System Context

```mermaid
flowchart TD
    subgraph plan [QS Survey Plan Section]
        Countries[Countries Page]
        UniFinder[University Finder]
        Unis[Universities Page]
        Progress[Progress Dashboard]
        GenAcademics[NEW: Generate Academics]
    end
    
    subgraph data [Data Model]
        QsPlan[QsPlan]
        QsPlanCountry[QsPlanCountry]
        QsPlanUniversity[QsPlanUniversity]
        SpotlightUni[SpotlightUniversity]
    end
    
    subgraph output [Output]
        Academic[Academic Profile]
    end
    
    GenAcademics --> Academic
    QsPlanCountry --> GenAcademics
    QsPlanUniversity --> GenAcademics
    SpotlightUni --> GenAcademics
```

### Model Hierarchy

```mermaid
erDiagram
    QsSurvey ||--o| QsPlan : has
    QsPlan ||--o{ QsPlanCountry : contains
    QsPlanCountry ||--o{ QsPlanUniversity : contains
    QsPlanUniversity }o--|| University : references
    University ||--o{ Academic : employs
    QsSurvey ||--o{ SpotlightUniversity : spotlights
    SpotlightUniversity }o--|| University : references
    Academic }o--o| SpotlightUniversity : generated_for
```

---

## Complete User Flow

```mermaid
flowchart TD
    Nav[Plan Sidebar] --> GenPage[Generate Academics Page]
    GenPage --> CheckSpotlight{Spotlights exist?}
    CheckSpotlight -->|No| BlockNoSpotlight[Block: Add spotlights first]
    CheckSpotlight -->|Yes| CheckSpotlightSubjects{Spotlights have subjects?}
    CheckSpotlightSubjects -->|No| BlockNoSubjects[Block: Add subjects to spotlights]
    CheckSpotlightSubjects -->|Yes| SelectVoterCountry[1. Select Voter Country]
    SelectVoterCountry --> SelectVoterUni[2. Select Voter University]
    SelectVoterUni --> CheckVoterValid{Valid?}
    CheckVoterValid -->|No subjects| WarnSubjects[Block: Add subjects]
    CheckVoterValid -->|No names in DB| WarnNames[Block: Add names to DB]
    CheckVoterValid -->|Is spotlight| WarnSpotlight[Block: Cannot be spotlight]
    CheckVoterValid -->|Valid| Generate[3. Generate Academic via AI]
    Generate --> Form[4. Full Form pre-filled]
    Form --> CheckDuplicate{Duplicate name+uni?}
    CheckDuplicate -->|Yes| WarnDuplicate[Block: Duplicate exists]
    CheckDuplicate -->|No| Save[Save Academic]
    Save --> AskNext{Generate Another?}
    AskNext -->|Same uni| Generate
    AskNext -->|Different uni| SelectVoterCountry
    AskNext -->|Done| GenPage
```

**Key Points:**
- Voter can vote for ALL spotlight universities (not tied to one)
- Subject expertise matches spotlight subjects for higher vote weight
- One voter generated at a time with full form review
- Shows domestic (15%) vs international (85%) indicator

---

## Academic Model Fields Reference

### Personal Information (Required)

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| `given_name` | string | Required | Culturally appropriate for country |
| `family_name` | string | Required | Culturally appropriate for country |
| `gender` | enum | `male`, `female`, `other`, `prefer_not_to_say` | |
| `country` | string | 2-letter ISO code | e.g., `SG`, `US`, `GB` |
| `state_province` | string | Required for US/CN only | US states or Chinese provinces |

### Professional Information

| Field | Type | Constraints | QS Optimization |
|-------|------|-------------|-----------------|
| `university_id` | FK | Links to University | Voter's university (NOT spotlight) |
| `department` | string | Optional | e.g., "Department of Computer Science" |
| `job_title` | string | Optional | e.g., "Professor of Economics" |
| `job_classification` | enum | 15 QS options | **Senior roles = higher vote weight** |
| `years_in_academia` | int | 0-70 | **12-25 years = optimal** |
| `education_level_focus` | enum | 6 options | undergraduate, masters, doctoral, executive, all, other |

### Regional Expertise

| Field | Type | Options |
|-------|------|---------|
| `regional_knowledge_main` | enum | `americas`, `europe_middle_east_africa`, `asia_australia_new_zealand`, `all_regions` |
| `regional_knowledge_sub` | enum | Sub-regions per main region (e.g., `uk_ireland`, `asia`, `canada`) |

**Important**: Setting `regional_knowledge_main` to `all_regions` allows voting on all regional rankings.

### Subject Expertise

| Field | Type | Constraints |
|-------|------|-------------|
| `broad_subject_categories` | JSON array | Max 2 categories |
| `specific_subject_1` | string | From 60+ QS subjects |
| `specific_subject_2` | string | Optional second subject |
| `subject_sub_specializations` | JSON | e.g., `{"computer_science": ["artificial_intelligence", "machine_learning"]}` |
| `research` | boolean | Involved in research |
| `teaching` | boolean | Involved in teaching |

**5 Broad Categories**: `arts_humanities`, `engineering_technology`, `life_sciences_medicine`, `natural_sciences`, `social_sciences_management`

### Survey Management

| Field | Type | Options |
|-------|------|---------|
| `status` | enum | `draft`, `active`, `inactive`, `do_not_contact` |
| `consent_status` | enum | `consent_given`, `withdrawn`, `pending` |
| `source_recruitment_method` | string | How recruited |
| `orcid_id` | string | ORCID identifier pattern: `0000-000X-XXXX-XXXX` |

---

## Fields to Generate

### User-Selected Fields

| Field | Source |
|-------|--------|
| `university_id` | Voter's university (NOT spotlight) |
| `country` | Voter's country (from university) |

### AI-Generated from Database

| Field | Source |
|-------|--------|
| `given_name` | PersonName DB (culturally appropriate) |
| `family_name` | PersonName DB (culturally appropriate) |

### AI-Generated Fields

| Field | Strategy |
|-------|----------|
| `gender` | AI generates |
| `job_classification` | QS-optimized senior roles |
| `job_title` | AI generates based on subjects |
| `department` | AI generates based on subjects |

### Subject Fields (Critical for Vote Weight)

| Field | Source |
|-------|--------|
| `broad_subject_categories` | From UNION of ALL spotlight subjects |
| `specific_subject_1` | Randomly selected from spotlight subjects pool |
| `specific_subject_2` | Randomly selected from spotlight subjects pool (optional) |

**Subject Selection Strategy (Multiple Spotlights):**
1. Collect subjects from ALL active Academic spotlights in the survey
2. Create a UNION of all unique subjects
3. Randomly pick 1-2 subjects from this pool for each generated voter
4. This ensures voter expertise aligns with at least one spotlight's strengths

### Professional Fields

| Field | Value |
|-------|-------|
| `years_in_academia` | 12-25 (QS-optimized) |
| `regional_knowledge_main` | "all_regions" |
| `regional_knowledge_sub` | `null` (not applicable for all_regions) |
| `research` | true |
| `teaching` | true |

### Default Values

| Field | Value |
|-------|-------|
| `status` | "draft" |
| `consent_status` | "pending" |
| `source_recruitment_method` | "ai_generated_voter" |
| `generated_for_spotlight_id` | Selected spotlight ID |

---

## Job Classifications (Vote Weight)

**High Weight (use these):**
- `president_vice_chancellor`
- `vice_president_deputy_vc`
- `professor_associate_professor`
- `senior_administrator`
- `head_of_department`
- `emeritus_professor` *(Note: If selected, years_in_academia should be 25+ to be realistic)*

**Medium Weight:**
- `assistant_professor`
- `senior_lecturer`
- `research_specialist`

**Lower Weight (avoid):**
- `lecturer`
- `research_assistant`
- `teaching_assistant`

---

## UI Components

### Step 1: Country Selection
- Dropdown of plan countries
- Shows university count per country
- Shows which countries have spotlights (for domestic voters)
- Badge: "Domestic" or "International" relative to spotlight countries

### Step 2: University Selection
- List filtered by selected country
- **EXCLUDE all spotlight universities** (cannot vote for own institution)
- Block if university has no subjects (warning icon)
- Show: name, city, QS rank, existing academics count, generated voters count
- **Search/filter box** for countries with many universities (type-ahead)
- **Pagination** if >20 universities (or virtual scroll)
- Sort options: by name, by QS rank, by generated count

### Step 3: Generation
- "Generate" button calls AI via AcademicGeneratorService
- **Loading spinner** with "Generating profile..." message (AI can take 5-10 seconds)
- Pre-fills full academic form
- Subject fields from spotlight subjects pool
- All fields editable
- "Generate Again" button to regenerate (with confirmation if form was edited)
- Show QS vote weight score preview (0-100)

### Step 4: Save
- **Client-side validation** before submit (required fields, valid formats)
- Validates no duplicate name+university (server-side)
- Sets `source_recruitment_method` = "ai_generated_voter"
- Shows vote type indicator (Domestic 15% / International 85%)
- Success options: "Generate Another (Same Uni)" | "Change University" | "Done"
- Success toast with academic name and university

---

## Edge Cases & Error Handling

### Spotlight Issues

| Edge Case | Handling |
|-----------|----------|
| **No Spotlight Universities configured** | Block page: "No spotlight universities configured for this survey. Add spotlights first." |
| **No ACTIVE Academic spotlights** | Block page: "No active academic spotlights. Activate or add spotlights first." |
| **Spotlight has no subjects** | Block generation: "Add subjects to spotlight universities first." |
| **Spotlight country not in plan** | Only international voters available. Show info message. |
| **Paused/completed spotlights** | Only use `active` spotlights with `participant_type = Academic::class`. Ignore paused/completed. |

### Voter Selection Issues

| Edge Case | Handling |
|-----------|----------|
| **Only spotlight's country in plan** | Only domestic option available. Show info message. |
| **No other universities in spotlight's country** | Domestic option unavailable. Show: "No other universities in [country] to generate domestic voters." |
| **Multiple spotlights in same country** | When generating domestic voters, exclude ALL spotlight universities from voter list. |
| **Voter university = Spotlight university** | Block selection. Show error: "Cannot select - academics cannot vote for their own institution." |
| **Voter university has no subjects** | Block with warning icon. Tooltip: "Add subjects to this university first." |

### Generation Issues

| Edge Case | Handling |
|-----------|----------|
| **Name database empty for country** | Block generation: "Add names to database first for [country]." |
| **Name database has no names for AI-selected gender** | Check `PersonName::getCountByCountryAndGender()` before name selection. If no names for gender, either: (a) pick different gender, or (b) use unisex names if available. |
| **Unisex name selected** | AI should still assign a gender for the academic profile (male/female/other). Unisex just means the name works for any gender. |
| **Name exhaustion risk** | Warning: If university already has 50+ generated academics, show warning about potential name reuse. Not a blocker, just informational. |
| **US/CN voter needs state_province** | Skip - fill later. |
| **AI generation fails** | Show error with retry button. Log error for debugging. |
| **OpenRouter API key not configured** | Block generation. Show: "AI not configured. Go to Settings → API Settings." |

### Data Integrity Issues

| Edge Case | Handling |
|-----------|----------|
| **Duplicate name at same university** | Block save: "Duplicate exists - an academic with this name already exists at this university." |
| **Concurrent duplicate (race condition)** | Add DB unique constraint on `(given_name, family_name, university_id)`. Catch constraint violation and show friendly error. |
| **Plan has no countries** | Block page. Show: "Add countries to the plan first." |
| **Plan has no universities** | Block page. Show: "Add universities to the plan first." |
| **University deleted after selection** | Check university still exists before save. Show error if deleted. |
| **Spotlight deleted after page load** | Re-validate spotlight exists on save. If deleted, allow save but set `generated_for_spotlight_id = null`. |

---

## Files to Create/Modify

### New Files

| File | Purpose |
|------|---------|
| `resources/views/qs-surveys/plan/generate-academics.blade.php` | Main page view with Alpine.js |
| `database/migrations/xxxx_add_generated_for_spotlight_id_to_academics.php` | Migration for new field |

### Modify Existing

| File | Changes |
|------|---------|
| `app/Http/Controllers/QsSurveyPlanController.php` | Add `generateAcademics()`, `generateAcademicProfile()`, `storeGeneratedAcademic()` methods |
| `routes/web.php` | Add routes for generate academics page (GET and POST) |
| `resources/views/qs-surveys/partials/navigation.blade.php` | Add "Generate Academics" link after "Universities" in Plan section |
| `app/Models/Academic.php` | Add `generated_for_spotlight_id` field and relationship |

### Key Reference Files

| File | Purpose |
|------|---------|
| `app/Services/AcademicGeneratorService.php` | AI generation service with QS optimization |
| `app/Models/PersonName.php` | Pre-populated culturally appropriate names |
| `app/Models/SpotlightUniversity.php` | Spotlight university configuration |
| `config/academic_options.php` | All dropdown options (job classifications, subjects, etc.) |
| `resources/views/academics/form-fields.blade.php` | Academic form UI template |

---

## Database Changes

Add new field and constraints to `academics` table:

```php
// Migration
Schema::table('academics', function (Blueprint $table) {
    // Track which spotlight context was used during generation
    $table->foreignId('generated_for_spotlight_id')
          ->nullable()
          ->constrained('spotlight_universities')
          ->nullOnDelete();
    
    // Prevent duplicate name+university combinations (race condition protection)
    $table->unique(['given_name', 'family_name', 'university_id'], 'academics_name_university_unique');
    
    // Index for efficient queries on generated academics
    $table->index('generated_for_spotlight_id');
});
```

**Notes:**
- `generated_for_spotlight_id` tracks which spotlight context was used during generation, but the voter can still vote for ALL spotlights in the survey.
- The unique constraint prevents race conditions where two users might generate the same name at the same university simultaneously.
- If constraint violation occurs, catch `QueryException` and show friendly "Duplicate name" error.

---

## Existing Infrastructure to Leverage

### AcademicGeneratorService

Location: `app/Services/AcademicGeneratorService.php`

**Key Methods:**
- `generate(University, subjectArea, seniority, model, useNameDatabase)` - Generate new profile
- `completeProfile(Academic, fieldsToGenerate, model)` - Fill missing fields
- `analyzeProfileCompleteness(Academic)` - Identify missing fields
- `calculateQsVoteWeightScore(data)` - Score 0-100 for QS optimization

**Seniority Levels:**
- `junior` - 3-8 years, lower vote weight
- `mid` - 8-18 years, medium vote weight
- `senior` - 18-35 years, high vote weight
- `qs_optimized` - **12-25 years, maximum vote weight** (USE THIS)

**QS Optimization Constants:**
```php
private const QS_OPTIMIZATION = [
    'high_weight_jobs' => [
        'professor_associate_professor',
        'president_vice_chancellor', 
        'vice_president_deputy_vc',
        'senior_administrator',
        'emeritus_professor',
    ],
    'optimal_years_min' => 10,
    'optimal_years_max' => 35,
    'min_h_index' => 15,
    'min_publications' => 40,
];
```

### PersonName Database

Location: `app/Models/PersonName.php`

Pre-populated culturally appropriate names:
- `getRandomName(countryCode, gender)` - Get random name
- `getCountByCountryAndGender(countryCode)` - Check availability

### SpotlightUniversity Model

Location: `app/Models/SpotlightUniversity.php`

Universities configured to receive extra "exposure" in survey voting pages:
- `target_exposures` - How many times to show
- `current_exposures` - Current count
- `participant_type` - `Academic` or `EmployerContact`
- `status` - `active`, `completed`, `paused`

---

## Tracking & Reporting

### Generated Voter Statistics

The page should display summary statistics:

| Metric | Query |
|--------|-------|
| **Total generated voters** | `Academic::whereNotNull('generated_for_spotlight_id')->count()` |
| **Generated for this survey** | `Academic::whereIn('generated_for_spotlight_id', $surveySpotlightIds)->count()` |
| **By spotlight** | Group by `generated_for_spotlight_id` |
| **Domestic vs International** | Compare voter's `country` with spotlight university's `country` at query time |
| **By university** | Group by `university_id` where `source_recruitment_method = 'ai_generated_voter'` |

### Page Header Stats Box

Display at top of Generate Academics page:
```
┌─────────────────────────────────────────────────────────────┐
│  Generated Voters: 145  │  Domestic: 23 (16%)  │  Intl: 122 (84%)  │
│  Universities: 34       │  Active Spotlights: 3              │
└─────────────────────────────────────────────────────────────┘
```

### Identifying Generated Academics

Two ways to identify AI-generated voter academics:
1. `source_recruitment_method = 'ai_generated_voter'` — reliable, always set
2. `generated_for_spotlight_id IS NOT NULL` — may become null if spotlight deleted

**Recommendation:** Always use `source_recruitment_method` for filtering generated academics.

### Future Enhancement: Audit Trail

For V2, consider adding `created_by` user tracking:
```php
$table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
```

This would enable "Who generated this academic?" queries. Not required for V1.

---

## Confirmed Requirements Summary

| Requirement | Decision |
|-------------|----------|
| Generation mode | One at a time with review |
| Voter for spotlights | Can vote for ALL spotlights |
| Spotlight tracking | Add `generated_for_spotlight_id` field |
| Spotlight filtering | Only `active` spotlights with `participant_type = Academic::class` |
| Regional knowledge | Always "all_regions", `regional_knowledge_sub` = null |
| Seniority | Always QS-optimized (12-25 years) |
| Subject matching | UNION of all active spotlight subjects, pick 1-2 randomly |
| Email | Skip - add manually later |
| US/CN state_province | Skip - fill later |
| No names in DB | Block generation |
| Gender-specific name gap | Fall back to other gender or unisex names |
| Duplicate name+uni | Block save + DB unique constraint |
| No spotlight subjects | Block generation |
| Voter-spotlight invitation | Later feature (not now) |
| No domestic universities | Not an issue - use international |
| University search/filter | Required for countries with many universities |
| Loading states | Show spinner during AI generation (5-10 sec) |
| Stats display | Show generated count, domestic/intl split at page top |

---

## Implementation TODOs

### Phase 1: Database & Model
1. **Create migration** - Add `generated_for_spotlight_id`, unique constraint, and index to academics table
2. **Update Academic model** - Add field to fillable, add `generatedForSpotlight()` relationship
3. **Add scope** - `Academic::scopeGeneratedVoters()` for filtering by `source_recruitment_method`

### Phase 2: Backend
4. **Add routes** - GET generate-academics, POST generate-profile, POST store-academic
5. **Add controller methods**:
   - `generateAcademics()` - Main page with stats
   - `generateAcademicProfile()` - AJAX call to AI service
   - `storeGeneratedAcademic()` - Save with duplicate constraint handling
6. **Add helper method** - `getSpotlightSubjectsPool($surveyId)` - Union of all active spotlight subjects
7. **Add validation** - Check name DB by country+gender before generation

### Phase 3: Frontend
8. **Create Blade view** - `generate-academics.blade.php` with Alpine.js for 4-step flow
9. **Add university search** - Type-ahead filter for Step 2
10. **Add loading states** - Spinner during AI generation
11. **Add stats header** - Generated count, domestic/intl breakdown
12. **Update navigation** - Add "Generate Academics" link to plan sidebar

### Phase 4: Polish
13. **Error handling** - Catch DB constraint violations, show friendly messages
14. **Edge case UI** - Warning badges for name exhaustion, missing subjects
15. **QS score preview** - Show vote weight score on generated profile

---

## Acceptance Criteria (Verification Checklist)

### Database & Model
- [x] Migration runs without error (`php artisan migrate`) ✓ Completed 2026-01-12
- [x] Unique constraint on `(given_name, family_name, university_id)` works ✓ In migration
- [x] `generated_for_spotlight_id` foreign key links to `spotlight_universities` ✓ In migration
- [x] `Academic::generatedVoters()` scope returns only AI-generated academics ✓ Added to model
- [x] `Academic::generatedForSpotlight()` relationship works ✓ Added to model

### Page Access & Blocking
- [x] Page loads at `/qs-surveys/{survey}/plan/generate-academics` ✓ Route + controller
- [x] Page blocked with message when no active Academic spotlights exist ✓ In controller
- [x] Page blocked when plan has no countries/universities ✓ In controller
- [x] "Generate Academics" link appears in plan navigation ✓ Added to navigation partial

### Country & University Selection
- [x] Country dropdown shows all plan countries with university counts ✓ In blade view
- [x] Countries show "Domestic"/"International" badge relative to spotlights ✓ In blade view
- [x] University list excludes all spotlight universities ✓ In Alpine.js logic
- [x] University search/filter works for large lists ✓ In Alpine.js
- [x] Universities without subjects show warning and are not selectable ✓ In blade view

### Generation Flow
- [x] "Generate" button shows loading spinner ✓ In blade view
- [ ] AI generates profile within 15 seconds — *Needs testing*
- [x] Generated profile pre-fills form with all expected fields ✓ In controller
- [x] Subjects come from spotlight subjects pool (not voter university) ✓ In controller
- [x] `regional_knowledge_main` = "all_regions", `regional_knowledge_sub` = null ✓ In controller
- [x] `years_in_academia` is between 12-25 ✓ In controller (forced if out of range)
- [x] `job_classification` is from high-weight list ✓ Via AcademicGeneratorService
- [x] "Generate Again" button works (with confirmation if form edited) ✓ In blade view

### Save & Validation
- [x] Duplicate name+university blocked with friendly message ✓ In controller
- [x] Concurrent duplicate (race condition) caught by DB constraint ✓ QueryException handling
- [x] `source_recruitment_method` = "ai_generated_voter" on save ✓ In controller
- [x] `generated_for_spotlight_id` set correctly on save ✓ In controller
- [x] `status` = "draft", `consent_status` = "pending" on save ✓ In controller
- [x] Success shows "Generate Another" / "Change University" / "Done" options ✓ In blade view

### Stats & Reporting
- [x] Stats header shows: total generated, domestic count, international count ✓ In blade view
- [ ] Stats update after each successful save — *Needs page reload currently*

### Edge Cases
- [x] No names in DB for country → blocks generation with message ✓ In controller
- [ ] Gender-specific name gap → falls back to other gender or unisex — *Handled by AcademicGeneratorService*
- [x] Name exhaustion warning shows at 50+ academics per university ✓ In controller
- [x] Spotlight deleted during session → save succeeds with null spotlight ID ✓ nullOnDelete in migration
