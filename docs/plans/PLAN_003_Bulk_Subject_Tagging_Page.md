# PLAN 003: Bulk Subject Tagging Page

## Overview

Create a new bulk subject tagging page that mirrors the Bulk AI Lookup workflow (Select -> Process -> Review & Save) but uses the existing `UniversitySubjectTaggerService` to suggest and apply subject tags.

## Status: Pending

## Working Example to Follow

**Base implementation on the existing Bulk AI Lookup feature:**

- URL: `http://localhost:8000/universities/bulk-ai-lookup`
- View: `resources/views/universities/bulk-ai-lookup.blade.php`
- Controller: `app/Http/Controllers/UniversityController.php` methods `bulkAiLookupPage()`, `bulkAiLookup()`, `bulkSaveResults()`

This working example demonstrates:

- 3-phase Alpine.js workflow (selection -> processing -> review)
- Sequential AJAX processing with progress indicators
- Approval checkboxes before saving
- Modal for viewing details
- Error handling and cancellation
- AI model selector dropdown

## Reference UI Pattern for Subject Display

The review phase UI should follow the existing **subjectTagger** component pattern from `resources/views/universities/form-fields.blade.php` (lines 477-493):

- Purple-themed suggestion badges showing subject name + confidence percentage (e.g., "Marketing (96%)")
- Checkboxes for selecting/deselecting individual suggestions
- Strength indicators (strong/moderate/weak) with color coding:
  - Strong: green badge
  - Moderate: yellow badge  
  - Weak: gray badge

## Data Flow

```mermaid
flowchart TD
    A[Universities Index] -->|Click Button| B[Bulk Subject Tagging Page]
    B --> C[Phase 1: Selection]
    C -->|Filter by Country/Completeness/Tagged Status| D[Select Universities]
    D -->|Click Process| E[Phase 2: Processing]
    E -->|For each university| F[Call suggestSubjects API]
    F --> G[Store Results]
    G --> H[Phase 3: Review]
    H -->|Approve/Reject per subject| I[Save Approved]
    I -->|POST /save| J[Sync to university_subjects table]
```

## Files to Create/Modify

### 1. Controller Methods in `app/Http/Controllers/UniversityController.php`

Add 3 new methods following the existing bulk AI lookup pattern:

- `bulkSubjectTaggingPage()` - Render the page with universities, filters, load `subjects_count`
- `bulkSubjectTagging()` - Process AI suggestions using `UniversitySubjectTaggerService::suggestSubjects()`
- `bulkSubjectTaggingSave()` - Save approved subject tags using `syncWithoutDetaching()` to preserve existing tags

### 2. Routes in `routes/web.php`

Add 3 routes before the resource route (similar to bulk-ai-lookup):

```php
Route::get('universities/bulk-subject-tagging', [UniversityController::class, 'bulkSubjectTaggingPage'])
    ->name('universities.bulk-subject-tagging');
Route::post('universities/bulk-subject-tagging', [UniversityController::class, 'bulkSubjectTagging'])
    ->name('universities.bulk-subject-tagging.process');
Route::post('universities/bulk-subject-tagging/save', [UniversityController::class, 'bulkSubjectTaggingSave'])
    ->name('universities.bulk-subject-tagging.save');
```

### 3. View: `resources/views/universities/bulk-subject-tagging.blade.php`

New view based on `resources/views/universities/bulk-ai-lookup.blade.php`:

**Phase 1 - Selection Table Columns:**

- Checkbox
- University Name
- Country
- Data Completeness (badge)
- Current Subject Count (number or "None")
- Tagged Status badge (Tagged/Untagged)

**Phase 1 - Filters:**

- Search (university name)
- Country dropdown
- Data Completeness checkboxes (minimal, basic, partial, complete)
- Tagged Status: All / Tagged Only / Untagged Only (radio or select)

**Phase 2 - Processing:**

- Progress bar and counter
- Current university name being processed
- Success/Failed/Skipped counters
- Cancel button

**Phase 3 - Review:**

- Expandable rows per university showing:
  - University name and country
  - List of suggested subjects as badges with confidence % and strength
  - Checkbox per subject to approve/reject individual suggestions
  - "Select All" / "Deselect All" per university
- Global "Approve All" button
- "Save Approved" button

### 4. Button in `resources/views/universities/index.blade.php`

Add teal-colored button next to "Bulk AI Lookup" (line ~231).

## Edge Cases & Error Handling

1. **No API key configured** - Show error message, disable processing
2. **No AI models enabled** - Show error message, disable processing
3. **Manager role (view-only)** - Redirect with error, same as bulk-ai-lookup
4. **University already has subjects** - Show current count, use `syncWithoutDetaching()` to ADD new subjects without removing existing
5. **AI returns empty suggestions** - Mark as "No suggestions" in results, don't auto-approve
6. **AI request timeout/failure** - Mark as failed, continue with next university
7. **Selection over 100 universities** - Show warning, enforce limit like bulk-ai-lookup
8. **All suggestions rejected** - Skip that university when saving (nothing to save)
9. **Duplicate subject in suggestions** - AI service already deduplicates via slug validation

## Key Implementation Details

1. **Reuse existing service** - `UniversitySubjectTaggerService::suggestSubjects()` handles prompt building, API calls, response parsing
2. **Preserve existing tags** - Use `syncWithoutDetaching()` not `sync()` to add new subjects without removing manually tagged ones
3. **Source tracking** - Set `source = 'ai_suggested'` for all bulk-tagged subjects
4. **Confidence threshold** - Service already filters suggestions with confidence < 0.5
5. **Model selector** - Include AI model dropdown, populated from `AppSetting::getEnabledModels()`
6. **Rate limiting** - Process one university at a time via sequential AJAX calls (same as bulk-ai-lookup)

## Tasks

- [ ] Add 3 routes in web.php for bulk subject tagging (page, process, save)
- [ ] Add controller methods with permission checks, API key validation, and error handling
- [ ] Create bulk-subject-tagging.blade.php with 3-phase workflow and subject badge UI
- [ ] Add teal Bulk Subject Tagging button to universities index page
