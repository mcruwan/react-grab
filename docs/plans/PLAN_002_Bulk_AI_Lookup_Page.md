---
name: Bulk AI Lookup Page
overview: Create a new dedicated page for bulk AI lookup that displays all universities, allows manual selection, processes them sequentially via AI, and presents results in a reviewable table before saving.
todos:
  - id: routes
    content: Add 3 new routes for bulk AI lookup page and endpoints
    status: completed
  - id: controller-page
    content: Add bulkAiLookupPage() method with permission check
    status: completed
  - id: controller-process
    content: Add bulkAiLookup() method to process universities sequentially
    status: completed
  - id: controller-save
    content: Add bulkSaveResults() method to save approved results
    status: completed
  - id: blade-view
    content: Create bulk-ai-lookup.blade.php with 3-phase UI (select, process, review)
    status: completed
  - id: index-button
    content: Add Bulk AI Lookup button to universities index page
    status: completed
---

# Bulk AI Lookup for Universities

## Overview

Create a new page at **Universities > Bulk AI Lookup** where users can:

1. View all universities with current data status
2. Select which universities to process
3. Run AI lookup on selected universities (sequentially)
4. Review fetched results in a table with approve/reject per row
5. Bulk save only approved results

---

## Architecture

```mermaid
flowchart TB
    subgraph Page["New Page: Bulk AI Lookup"]
        Filter[Completeness Filter: Minimal/Basic/Partial]
        SelectTable[University Selection Table]
        RunBtn[Run AI Lookup]
        Progress[Progress Indicator]
        ResultsTable[Results Review Table]
        SaveBtn[Save Approved]
    end
    
    subgraph Backend["Backend"]
        BulkController[bulkAiLookup endpoint]
        SingleLookup[Existing aiLookup logic]
        SaveEndpoint[bulkSaveResults endpoint]
        UpdateCompleteness[updateDataCompleteness]
    end
    
    Filter --> SelectTable
    SelectTable -->|Selected IDs + Model| RunBtn
    RunBtn -->|POST| BulkController
    BulkController -->|Loop each| SingleLookup
    SingleLookup -->|Aggregate results| Progress
    Progress --> ResultsTable
    ResultsTable -->|Approved items| SaveBtn
    SaveBtn -->|POST| SaveEndpoint
    SaveEndpoint --> UpdateCompleteness
```

---

## Implementation

### 1. Backend - Controller Methods

Add to [`app/Http/Controllers/UniversityController.php`](../../app/Http/Controllers/UniversityController.php):

- **`bulkAiLookupPage()`** - Render the new page with university list
- **`bulkAiLookup(Request $request)`** - Process multiple universities sequentially
- Accept array of university IDs + model_id
- Reuse existing `aiLookup` logic internally
- Return array of results with success/failure per university
- Include 1-2 second delay between requests to avoid rate limits
- **`bulkSaveResults(Request $request)`** - Save approved results
- Accept array of {university_id, data} pairs
- Update each university with fetched data
- Set data_source to "ai-generated"

### 2. Routes

Add to [`routes/web.php`](../../routes/web.php):

```php
Route::get('universities/bulk-ai-lookup', [UniversityController::class, 'bulkAiLookupPage'])
    ->name('universities.bulk-ai-lookup');
Route::post('universities/bulk-ai-lookup', [UniversityController::class, 'bulkAiLookup'])
    ->name('universities.bulk-ai-lookup.process');
Route::post('universities/bulk-ai-lookup/save', [UniversityController::class, 'bulkSaveResults'])
    ->name('universities.bulk-ai-lookup.save');
```

### 3. Frontend - New Blade View

Create [`resources/views/universities/bulk-ai-lookup.blade.php`](../../resources/views/universities/bulk-ai-lookup.blade.php):

**Selection Phase:**

- Table with all universities (paginated or virtual scroll)
- Columns: checkbox, name, country, **data completeness badge** (reuse existing styling)
- **Filter by completeness level** (Minimal, Basic, Partial, Complete) - default to showing Minimal + Basic
- Search/filter by name, country
- "Select All Visible" / "Select None" buttons
- Model selector dropdown (default to Perplexity Sonar Pro)
- "Run AI Lookup on X Selected" button

**Leverages existing completeness system:**

- Uses `University::scopeByDataCompleteness()` for filtering
- Shows same badge colors from [`resources/views/universities/index.blade.php`](../../resources/views/universities/index.blade.php)
- After save, calls `$university->updateDataCompleteness()` to recalculate

**Processing Phase:**

- Progress bar showing X of Y completed
- Live status updates per university
- Cancel button (stop processing remaining)

**Review Phase:**

- Results table with columns: University Name, Status (success/failed), fetched fields preview
- Expandable row to see all fetched data
- Approve/Reject checkbox per row
- "Save Approved Results" button
- Summary: X approved, Y rejected, Z failed

### 4. Navigation

Add "Bulk AI Lookup" button to [`resources/views/universities/index.blade.php`](../../resources/views/universities/index.blade.php) action buttons area (next to Import button), inside the `@if(!auth()->user()->isManager())` block.

---

## Key Decisions

| Aspect | Decision |
|--------|----------|
| Permission | Block Manager users (view-only) - follow existing `isManager()` pattern |
| Default filter | Show only "Minimal" and "Basic" completeness by default |
| Country filter | Allow filtering by country (reuse existing filter logic) |
| Processing | Sequential (1 at a time) with 1.5s delay to respect rate limits |
| Timeout | 60 seconds per university |
| Error handling | Continue on failure, mark as failed in results |
| Data merge | **Only update fields that are currently empty/null** - don't overwrite existing data |
| Max selection | Warn if selecting more than 50 at once (cost/time estimate) |
| Cancel | Allow user to stop processing mid-way (remaining universities skipped) |
| After save | Call `updateDataCompleteness()` to recalculate level |

---

## UI Flow (3 Phases)

```mermaid
stateDiagram-v2
    [*] --> Selection
    Selection --> Processing: Click "Run AI Lookup"
    Processing --> Processing: Process each sequentially
    Processing --> Review: All complete OR cancelled
    Review --> Selection: Start over
    Review --> [*]: Save approved
```

**Phase 1 - Selection:**

- Filter by completeness + country
- Select universities (checkboxes)
- Choose AI model
- See count + cost estimate

**Phase 2 - Processing:**

- Progress bar (X of Y)
- Current university name
- Cancel button
- Real-time status updates

**Phase 3 - Review:**

- Results table with approve/reject per row
- Expandable to see all fetched fields
- Summary stats (success/failed/approved)
- Save only approved results

---

## Files to Create/Modify

| File | Action |
|------|--------|
| `routes/web.php` | Add 3 routes (before other university routes to avoid conflicts) |
| `app/Http/Controllers/UniversityController.php` | Add 3 methods + permission checks |
| `resources/views/universities/bulk-ai-lookup.blade.php` | Create new page |
| `resources/views/universities/index.blade.php` | Add "Bulk AI Lookup" button |

## Existing Code to Reuse

- `University::scopeByDataCompleteness($levels)` - Filter by completeness level
- `$university->updateDataCompleteness()` - Recalculate after save
- Completeness badge styling from `resources/views/universities/index.blade.php`
- AI lookup logic from existing `aiLookup()` method

