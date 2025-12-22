# Phase 2: University Subject Tagging

> **STATUS: NOT DEVELOPED - PLAN STAGE DISCUSSION ONLY**
> 
> This document captures the planning discussion for Phase 2 of the QS Survey Wizard.
> Implementation has not started. This is for future reference only.
>
> **Prerequisite:** Complete testing of Phase 1 (QS Survey Wizard 13-page refactoring) first.

---

## Problem Statement

When an academic votes for universities in a specific subject (e.g., "Computer Science") on Pages 7-8 of the QS Survey Wizard, the system currently shows **random universities**. The person filling out the survey (copy-pasting) doesn't know which universities are strong in which subjects.

### Why This Matters

- **Subject voting (Pages 7-8) contributes to QS Subject Rankings** (60+ subjects ranked separately)
- Showing irrelevant universities leads to poor quality votes
- The copy-paste assistant should show universities that are actually relevant to the subject being voted on

### Current State

| Metric | Value |
|--------|-------|
| Total universities in database | 3,278 |
| Universities with `subject_strengths` filled | 14 (free text field) |
| Specific subjects defined in config | 54 |

---

## Proposed Solution

### Database Structure

Create a `university_subjects` pivot table to tag universities with specific subjects:

```php
Schema::create('university_subjects', function (Blueprint $table) {
    $table->id();
    $table->foreignId('university_id')->constrained()->onDelete('cascade');
    $table->string('subject_code', 100)->index();  // e.g., 'computer_science'
    $table->enum('strength', ['strong', 'moderate', 'weak'])->default('strong');
    $table->enum('source', ['ai_suggested', 'manual', 'parsed', 'qs_import'])->default('ai_suggested');
    $table->decimal('confidence', 3, 2)->nullable();  // 0.00 to 1.00
    $table->timestamps();
    
    $table->unique(['university_id', 'subject_code']);
    $table->index(['subject_code', 'strength']);
});
```

### AI-Assisted Tagging

Follow the existing pattern from `AcademicGeneratorService.php`:

1. **Use OpenRouter API** with model selection from settings (user can choose model)
2. **Build context-aware prompts** with university name, country, existing `subject_strengths`
3. **Parse JSON response** and validate against valid subject codes from config
4. **Support batch tagging** with progress tracking

**Example AI Prompt:**
```
Given this university:
- Name: Massachusetts Institute of Technology
- Country: US
- Existing subject_strengths: Engineering, Computer Science, Physics
- Description: Leading research university...

Suggest which of these 54 subjects this university is likely strong in:
[list of valid subject codes from config]

Return JSON: {"subjects": [{"code": "computer_science", "confidence": 0.95}, ...]}
```

### Integration with Survey Wizard

Update `QsSurveyController::getSubjectVotingData()` to filter universities by subject:

```php
// Instead of showing random universities:
$domesticUniversities = University::bySubject($subjectKey)
    ->where('country', $countryCode)
    ->where('id', '!=', $academic->university_id)
    ->inRandomOrder()
    ->take(10)
    ->get();

// With fallback if not enough tagged universities
```

---

## Implementation Components

### 1. Database Migration
- `create_university_subjects_table.php`

### 2. Models
- `UniversitySubject.php` - New model
- `University.php` - Add `subjects()` relationship and `scopeBySubject()`

### 3. Service
- `UniversitySubjectTaggerService.php` - Following `AcademicGeneratorService` pattern

### 4. Admin UI
- Bulk tagging page at `/settings/university-subjects`
- Filter by tagged/untagged status
- Model selector for AI
- Progress indicator for batch operations

### 5. Controller Updates
- `QsSurveyController.php` - Filter Pages 7-8 by subject
- `SettingsController.php` - Add tagging routes

---

## Tagging Strategies

Multiple approaches supported (admin can choose):

| Strategy | Description | Use Case |
|----------|-------------|----------|
| **Manual** | Admin adds tags one-by-one | High-precision for important universities |
| **AI Batch** | Select universities, run AI suggestion | Bulk tagging for scale |
| **Parse Existing** | Extract from `subject_strengths` field | Quick start with 14 universities |
| **Spotlight Priority** | Tag spotlight universities first | They appear prominently in voting |

---

## Fallback Behavior

When a subject has insufficient tagged universities:

1. First show tagged universities (sorted by confidence)
2. Fill remaining slots with untagged universities (randomized)
3. Log which subjects need more tagging for admin attention

---

## Connection to QS Rankings

From QS documentation analysis:

- **Pages 4-5 (Broad Category Voting)** → QS World University Rankings (overall)
- **Pages 7-8 (Subject Voting)** → **QS Subject Rankings** (60+ subjects)
- **Page 10 (Business Schools)** → QS MBA/Business Rankings

The subject voting is specifically for **QS Subject Rankings**, which ranks universities separately for each of 60+ subjects (Computer Science, Economics, Law, etc.).

---

## Files to Create/Modify

### New Files
- `database/migrations/xxxx_create_university_subjects_table.php`
- `app/Models/UniversitySubject.php`
- `app/Services/UniversitySubjectTaggerService.php`
- `resources/views/settings/university-subjects.blade.php`

### Modified Files
- `app/Models/University.php`
- `app/Http/Controllers/QsSurveyController.php`
- `app/Http/Controllers/SettingsController.php`
- `routes/web.php`

---

## Related Documentation

- [QS_ACADEMIC_SURVEY_COMPLETE.md](../reference/QS_ACADEMIC_SURVEY_COMPLETE.md) - Full QS survey structure
- [QS_ACADEMIC_SURVEY_WIZARD_GAP_ANALYSIS.md](../reference/QS_ACADEMIC_SURVEY_WIZARD_GAP_ANALYSIS.md) - Current wizard status
- [AcademicGeneratorService.php](../../app/Services/AcademicGeneratorService.php) - AI integration pattern to follow

---

## Discussion Notes

From planning session (December 20, 2025):

1. AI integration exists via OpenRouter - allows model selection in settings
2. Follow `AcademicGeneratorService` pattern for consistency
3. Prioritization of tagging to be handled later by admin
4. Spotlight universities may need priority tagging for QS Subject Rankings
5. Phase 1 (13-page wizard refactoring) should be fully tested first

---

**Document Created:** December 20, 2025  
**Status:** Plan stage - awaiting Phase 1 testing completion
