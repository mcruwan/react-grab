# Plan: University Finder Page

**Plan ID:** PLAN_001  
**Created:** 2026-01-11  
**Status:** Implemented  
**Priority:** Normal  
**Domain:** Planning / QS Surveys  
**Estimated Effort:** 4-6 hours  
**Implemented:** 2026-01-11

---

## Overview

Add a new "University Finder" page to the Plan section with advanced filtering capabilities for discovering and bulk-adding universities from plan countries. This page will help users find the best universities to add to a plan based on multiple criteria.

**Key Difference from Existing Universities Page:**
- The existing `universities.blade.php` shows universities already in the plan and allows adding one at a time per country
- The new University Finder page allows browsing ALL universities across ALL plan countries with advanced filters and bulk selection

---

## Requirements Summary

| Requirement | Decision |
|-------------|----------|
| Page Location | New dedicated "University Finder" page in Plan sidebar (between Countries and Universities) |
| Search Scope | Only universities from countries already in the plan |
| Bulk Add | Yes - allow selecting multiple and adding in bulk |
| Controller | `QsSurveyPlanController` (matches existing plan routes) |

### Filters Required

- **Country** - Multi-select from plan countries
- **QS Ranking** - Range selector with presets (Top 100, 101-300, 301-500, 501-1000, 1000+, Unranked)
- **Subjects** - Multi-select grouped by category
- **Data Completeness** - Checkboxes (complete, partial, basic, minimal)
- **Academics Count** - Min/max range inputs
- **University Type** - Dropdown (public, private, etc.)
- **Text Search** - Free text search on name/city

---

## Architecture

```mermaid
flowchart TD
    subgraph PlanSection [Plan Section Navigation]
        Overview[Overview]
        Countries[Countries]
        UniversityFinder[University Finder - NEW]
        Universities[Universities]
        Progress[Progress]
    end
    
    subgraph FinderFeatures [University Finder Features]
        FilterPanel[Filter Panel]
        ResultsTable[Results Table]
        BulkSelect[Bulk Selection]
    end
    
    subgraph Filters [Available Filters]
        Country[Country Filter]
        Ranking[QS Ranking Range]
        Subject[Subject Tags]
        DataComp[Data Completeness]
        AcademicsCount[Academics Count]
        UniType[University Type]
    end
    
    UniversityFinder --> FinderFeatures
    FilterPanel --> Filters
    BulkSelect --> AddToPlan[Bulk Add to Plan]
```

---

## Files to Modify/Create

| File | Action | Description |
|------|--------|-------------|
| `routes/web.php` | Modify | Add 3 routes under plan prefix (lines ~211-216) |
| `app/Http/Controllers/QsSurveyPlanController.php` | Modify | Add `universityFinder()`, `searchUniversitiesForFinder()`, `bulkAddUniversities()` methods |
| `resources/views/qs-surveys/plan/university-finder.blade.php` | Create | New page with filter panel, results table, and bulk selection |
| `resources/views/qs-surveys/partials/navigation.blade.php` | Modify | Add "University Finder" link between Countries and Universities (line ~183) |

---

## Implementation Details

### 1. Routes

Add to `routes/web.php` inside the `plan` prefix group (after line 216):

```php
// University Finder (advanced search with bulk add)
Route::get('/university-finder', [QsSurveyPlanController::class, 'universityFinder'])->name('university-finder');
Route::get('/university-finder/search', [QsSurveyPlanController::class, 'searchUniversitiesForFinder'])->name('university-finder.search');
Route::post('/university-finder/bulk-add', [QsSurveyPlanController::class, 'bulkAddUniversities'])->name('university-finder.bulk-add');
```

**Route Names:**
- `qs-surveys.plan.university-finder` - Main page
- `qs-surveys.plan.university-finder.search` - AJAX search endpoint
- `qs-surveys.plan.university-finder.bulk-add` - Bulk add POST endpoint

### 2. Controller Methods

Add to `QsSurveyPlanController.php`:

```php
/**
 * Show the University Finder page.
 */
public function universityFinder(QsSurvey $qsSurvey)
{
    $plan = $qsSurvey->plan;
    
    if (!$plan) {
        return redirect()->route('qs-surveys.plan.show', $qsSurvey)
            ->with('error', 'Please initialize a plan first.');
    }
    
    // Load plan countries for the filter dropdown
    $planCountries = $plan->countries()->with('region')->get();
    
    // Get country codes for filtering
    $planCountryCodes = $planCountries->pluck('country_code')->toArray();
    
    // Get subjects grouped by category for dropdown
    $subjectCategories = SubjectCategory::active()
        ->ordered()
        ->with(['subjects' => fn($q) => $q->active()->ordered()])
        ->get();
    
    // Get university types from existing universities
    $universityTypes = University::whereIn('country', $planCountryCodes)
        ->whereNotNull('type')
        ->distinct()
        ->pluck('type')
        ->sort()
        ->values();
    
    // Get IDs already in plan (to exclude from results)
    $existingUniversityIds = $plan->universities()->pluck('university_id')->toArray();
    
    return view('qs-surveys.plan.university-finder', compact(
        'qsSurvey',
        'plan',
        'planCountries',
        'subjectCategories',
        'universityTypes',
        'existingUniversityIds'
    ));
}

/**
 * Search universities for the finder (AJAX endpoint).
 */
public function searchUniversitiesForFinder(Request $request, QsSurvey $qsSurvey)
{
    $plan = $qsSurvey->plan;
    
    if (!$plan) {
        return response()->json(['error' => 'Plan not found'], 404);
    }
    
    $validated = $request->validate([
        'countries' => 'nullable|array',
        'countries.*' => 'exists:qs_plan_countries,id',
        'ranking_min' => 'nullable|integer|min:1',
        'ranking_max' => 'nullable|integer|min:1',
        'include_unranked' => 'nullable|boolean',
        'subjects' => 'nullable|array',
        'subjects.*' => 'exists:subjects,id',
        'data_completeness' => 'nullable|array',
        'data_completeness.*' => 'in:complete,partial,basic,minimal',
        'academics_min' => 'nullable|integer|min:0',
        'academics_max' => 'nullable|integer|min:0',
        'type' => 'nullable|string',
        'search' => 'nullable|string|max:255',
        'sort_by' => 'nullable|in:name,qs_ranking,academics_count,data_completeness,country',
        'sort_dir' => 'nullable|in:asc,desc',
        'per_page' => 'nullable|integer|min:10|max:100',
    ]);
    
    // Get plan country codes to filter by
    $planCountries = $plan->countries;
    
    // If specific countries selected, filter to those
    if (!empty($validated['countries'])) {
        $selectedCountries = $planCountries->whereIn('id', $validated['countries']);
        $countryCodes = $selectedCountries->pluck('country_code')->toArray();
    } else {
        $countryCodes = $planCountries->pluck('country_code')->toArray();
    }
    
    // Get IDs already in plan
    $existingIds = $plan->universities()->pluck('university_id')->toArray();
    
    // Build query
    $query = University::query()
        ->whereIn('country', $countryCodes)
        ->whereNotIn('id', $existingIds)
        ->withCount('academics');
    
    // Text search
    if (!empty($validated['search'])) {
        $query->search($validated['search']);
    }
    
    // Data completeness filter
    if (!empty($validated['data_completeness'])) {
        $query->whereIn('data_completeness', $validated['data_completeness']);
    }
    
    // University type filter
    if (!empty($validated['type'])) {
        $query->where('type', $validated['type']);
    }
    
    // Academics count filter
    if (!empty($validated['academics_min'])) {
        $query->having('academics_count', '>=', $validated['academics_min']);
    }
    if (!empty($validated['academics_max'])) {
        $query->having('academics_count', '<=', $validated['academics_max']);
    }
    
    // Subject filter
    if (!empty($validated['subjects'])) {
        $query->whereHas('subjects', function($q) use ($validated) {
            $q->whereIn('subjects.id', $validated['subjects']);
        });
    }
    
    // QS Ranking filter (requires join with university_rankings)
    $hasRankingFilter = !empty($validated['ranking_min']) || !empty($validated['ranking_max']);
    $includeUnranked = $validated['include_unranked'] ?? true;
    
    if ($hasRankingFilter || !$includeUnranked) {
        $query->leftJoin('university_rankings', function($join) {
            $join->on('universities.id', '=', 'university_rankings.university_id')
                 ->where('university_rankings.ranking_provider_id', '=', function($q) {
                     $q->select('id')->from('ranking_providers')->where('code', 'qs')->limit(1);
                 });
        })
        ->select('universities.*')
        ->selectRaw('MAX(university_rankings.world_ranking) as qs_ranking')
        ->groupBy('universities.id');
        
        if (!empty($validated['ranking_min'])) {
            $query->having('qs_ranking', '>=', $validated['ranking_min']);
        }
        if (!empty($validated['ranking_max'])) {
            $query->having('qs_ranking', '<=', $validated['ranking_max']);
        }
        if (!$includeUnranked) {
            $query->havingNotNull('qs_ranking');
        }
    }
    
    // Sorting
    $sortBy = $validated['sort_by'] ?? 'name';
    $sortDir = $validated['sort_dir'] ?? 'asc';
    
    if ($sortBy === 'qs_ranking') {
        $query->orderByRaw('qs_ranking IS NULL, qs_ranking ' . $sortDir);
    } elseif ($sortBy === 'academics_count') {
        $query->orderBy('academics_count', $sortDir);
    } else {
        $query->orderBy($sortBy, $sortDir);
    }
    
    // Paginate
    $perPage = $validated['per_page'] ?? 50;
    $universities = $query->paginate($perPage);
    
    // Build country lookup for plan_country_id
    $countryLookup = $planCountries->keyBy('country_code');
    
    // Transform results
    $results = $universities->getCollection()->map(function($uni) use ($countryLookup) {
        $planCountry = $countryLookup[$uni->country] ?? null;
        $qsRanking = $uni->qs_ranking ?? $uni->getLatestRanking('qs')?->world_ranking;
        
        return [
            'id' => $uni->id,
            'name' => $uni->name,
            'country' => $uni->country,
            'country_name' => $planCountry?->country_name ?? $uni->country,
            'city' => $uni->city,
            'qs_ranking' => $qsRanking,
            'subjects' => $uni->subjects->pluck('name')->toArray(),
            'academics_count' => $uni->academics_count,
            'data_completeness' => $uni->data_completeness,
            'type' => $uni->type,
            'plan_country_id' => $planCountry?->id,
        ];
    });
    
    return response()->json([
        'universities' => $results,
        'pagination' => [
            'total' => $universities->total(),
            'per_page' => $universities->perPage(),
            'current_page' => $universities->currentPage(),
            'last_page' => $universities->lastPage(),
        ],
    ]);
}

/**
 * Bulk add universities to the plan.
 */
public function bulkAddUniversities(Request $request, QsSurvey $qsSurvey)
{
    $plan = $qsSurvey->plan;
    
    if (!$plan) {
        return response()->json(['error' => 'Plan not found'], 404);
    }
    
    $validated = $request->validate([
        'university_ids' => 'required|array|min:1',
        'university_ids.*' => 'exists:universities,id',
    ]);
    
    // Get existing IDs to prevent duplicates
    $existingIds = $plan->universities()->pluck('university_id')->toArray();
    
    // Filter out already added universities
    $newIds = array_diff($validated['university_ids'], $existingIds);
    
    if (empty($newIds)) {
        return response()->json([
            'success' => false,
            'message' => 'All selected universities are already in the plan.',
            'added_count' => 0,
        ]);
    }
    
    // Get universities with their countries
    $universities = University::whereIn('id', $newIds)->get();
    
    // Get plan countries lookup
    $planCountries = $plan->countries->keyBy('country_code');
    
    $addedCount = 0;
    $skippedCount = 0;
    
    foreach ($universities as $uni) {
        $planCountry = $planCountries[$uni->country] ?? null;
        
        if (!$planCountry) {
            // Country not in plan, skip
            $skippedCount++;
            continue;
        }
        
        QsPlanUniversity::create([
            'qs_plan_id' => $plan->id,
            'qs_plan_country_id' => $planCountry->id,
            'university_id' => $uni->id,
            'source' => 'finder',
        ]);
        
        $addedCount++;
    }
    
    return response()->json([
        'success' => true,
        'message' => "Added {$addedCount} universities to the plan.",
        'added_count' => $addedCount,
        'skipped_count' => $skippedCount,
    ]);
}
```

### 3. Filter Panel Specifications

| Filter | Type | Options/Values | Alpine.js Variable |
|--------|------|----------------|-------------------|
| Country | Multi-select checkboxes | Plan countries only | `filters.countries` |
| QS Ranking | Range preset dropdown | Top 100, 101-300, 301-500, 501-1000, 1000+, All | `filters.rankingPreset` |
| Include Unranked | Checkbox | Boolean | `filters.includeUnranked` |
| Subjects | Multi-select checkboxes grouped | From `subjects` table | `filters.subjects` |
| Data Completeness | Checkboxes | Complete, Partial, Basic, Minimal | `filters.dataCompleteness` |
| Min Academics | Number input | Integer ≥ 0 | `filters.academicsMin` |
| Max Academics | Number input | Integer ≥ 0 | `filters.academicsMax` |
| University Type | Dropdown | Public, Private, etc. | `filters.type` |
| Text Search | Text input | Free text | `filters.search` |

### 4. Results Table Columns

| Column | Sortable | Width | Content |
|--------|----------|-------|---------|
| Checkbox | No | 40px | Selection checkbox |
| University | Yes (`name`) | flex | Name (link to edit), City below |
| Country | Yes (`country`) | 100px | Country name |
| QS Rank | Yes (`qs_ranking`) | 80px | `#123` or "N/A" |
| Subjects | No | 150px | Tag pills (max 3 + overflow) |
| Academics | Yes (`academics_count`) | 80px | Count number |
| Data Status | Yes (`data_completeness`) | 100px | Colored badge |

### 5. Alpine.js Component Structure

```javascript
function universityFinder() {
    return {
        // State
        filters: {
            countries: [],
            rankingPreset: 'all',
            includeUnranked: true,
            subjects: [],
            dataCompleteness: [],
            academicsMin: null,
            academicsMax: null,
            type: '',
            search: '',
        },
        sortBy: 'name',
        sortDir: 'asc',
        
        // Results
        universities: [],
        pagination: null,
        loading: false,
        
        // Selection
        selectedIds: [],
        selectAll: false,
        
        // Methods
        init() {
            this.search();
        },
        
        async search(page = 1) {
            this.loading = true;
            const params = this.buildParams(page);
            
            try {
                const response = await fetch(this.searchUrl + '?' + params);
                const data = await response.json();
                this.universities = data.universities;
                this.pagination = data.pagination;
            } catch (error) {
                console.error('Search failed:', error);
            } finally {
                this.loading = false;
            }
        },
        
        buildParams(page) {
            const params = new URLSearchParams();
            // ... build query string from filters
            return params.toString();
        },
        
        toggleSelect(id) {
            const index = this.selectedIds.indexOf(id);
            if (index === -1) {
                this.selectedIds.push(id);
            } else {
                this.selectedIds.splice(index, 1);
            }
        },
        
        toggleSelectAll() {
            if (this.selectAll) {
                this.selectedIds = this.universities.map(u => u.id);
            } else {
                this.selectedIds = [];
            }
        },
        
        async bulkAdd() {
            if (this.selectedIds.length === 0) return;
            
            const response = await fetch(this.bulkAddUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ university_ids: this.selectedIds }),
            });
            
            const data = await response.json();
            if (data.success) {
                this.selectedIds = [];
                this.search(); // Refresh to remove added universities
            }
        },
        
        sort(column) {
            if (this.sortBy === column) {
                this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortBy = column;
                this.sortDir = 'asc';
            }
            this.search();
        },
        
        clearFilters() {
            this.filters = {
                countries: [],
                rankingPreset: 'all',
                includeUnranked: true,
                subjects: [],
                dataCompleteness: [],
                academicsMin: null,
                academicsMax: null,
                type: '',
                search: '',
            };
            this.search();
        },
        
        get hasActiveFilters() {
            return this.filters.countries.length > 0 ||
                   this.filters.rankingPreset !== 'all' ||
                   this.filters.subjects.length > 0 ||
                   this.filters.dataCompleteness.length > 0 ||
                   this.filters.academicsMin !== null ||
                   this.filters.academicsMax !== null ||
                   this.filters.type !== '' ||
                   this.filters.search !== '';
        }
    };
}
```

### 6. Navigation Update

Add to `navigation.blade.php` between Countries and Universities links (after line ~182):

```blade
{{-- University Finder --}}
<a href="{{ route('qs-surveys.plan.university-finder', $qsSurvey) }}"
    class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-400 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900/20 hover:text-purple-700 dark:hover:text-purple-400 transition-colors {{ request()->routeIs('qs-surveys.plan.university-finder') ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-400 font-medium' : '' }}">
    <div class="flex items-center space-x-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <span>University Finder</span>
    </div>
</a>
```

---

## UI/UX Design Guidelines

### Layout Structure
```
┌─────────────────────────────────────────────────────────────┐
│ Header: "University Finder" + Selected count badge          │
├─────────────────────────────────────────────────────────────┤
│ Filter Panel (collapsible)                                  │
│ ┌─────────┬─────────┬─────────┬─────────┬─────────────────┐│
│ │Country  │Ranking  │Subjects │Data     │Text Search      ││
│ │☑ US     │[Top 100]│☑ CS     │☑ Compl. │[____________]   ││
│ │☑ UK     │☐ Unrank │☑ Eng    │☑ Partial│                 ││
│ └─────────┴─────────┴─────────┴─────────┴─────────────────┘│
│ [Clear Filters]                     [Search] Showing 45/150 │
├─────────────────────────────────────────────────────────────┤
│ Bulk Actions Bar (sticky when scrolling)                    │
│ [☐ Select All] Selected: 5  [Add 5 Universities to Plan]   │
├─────────────────────────────────────────────────────────────┤
│ Results Table                                               │
│ ┌──┬────────────────┬────────┬──────┬────────┬─────┬──────┐│
│ │☐ │University      │Country │Rank  │Subjects│Acad.│Status││
│ ├──┼────────────────┼────────┼──────┼────────┼─────┼──────┤│
│ │☑ │MIT             │US      │#1    │CS, Eng │125  │Compl.││
│ │☐ │Stanford        │US      │#3    │CS, Bio │98   │Partial│
│ │☑ │Oxford          │UK      │#5    │All     │156  │Compl.││
│ └──┴────────────────┴────────┴──────┴────────┴─────┴──────┘│
│ Pagination: [< Prev] Page 1 of 3 [Next >]                   │
└─────────────────────────────────────────────────────────────┘
```

### Styling Consistency
- Purple accent color (`purple-600`, `purple-500`) for Plan section
- Same card styling as `universities.blade.php`
- Tailwind classes matching existing patterns
- Dark mode support with `dark:` variants

### Interactions
- **Filter Changes**: Debounce 300ms, auto-search on change
- **Bulk Selection**: Checkbox per row + "Select All" for current page
- **Pagination**: Server-side with 50 per page default
- **Sorting**: Click column header, toggle asc/desc
- **Loading State**: Spinner overlay on results table
- **Empty State**: Friendly message when no results match filters
- **Success Toast**: After bulk add completes

---

## Database Queries

### Main Search Query (Optimized)
```sql
SELECT 
    universities.*,
    COUNT(academics.id) as academics_count,
    MAX(ur.world_ranking) as qs_ranking
FROM universities
LEFT JOIN academics ON academics.university_id = universities.id
LEFT JOIN university_rankings ur ON ur.university_id = universities.id
    AND ur.ranking_provider_id = (SELECT id FROM ranking_providers WHERE code = 'qs')
WHERE universities.country IN ('US', 'UK', 'CA', ...)  -- Plan countries
    AND universities.id NOT IN (...)  -- Exclude already in plan
    AND universities.data_completeness IN ('complete', 'partial')  -- If filtered
GROUP BY universities.id
HAVING academics_count >= 10  -- If min academics filter
ORDER BY universities.name ASC
LIMIT 50 OFFSET 0;
```

### Index Recommendations
Ensure these indexes exist for performance:
- `universities(country)` - For country filtering
- `university_rankings(university_id, ranking_provider_id)` - For ranking joins
- `university_subjects(university_id)` - For subject filtering
- `academics(university_id)` - For count aggregation

---

## Tasks Checklist

### Phase 1: Backend (Est. 2 hours)
- [ ] Add routes for university-finder page and API endpoints in `web.php`
- [ ] Add `universityFinder()` method to `QsSurveyPlanController`
- [ ] Add `searchUniversitiesForFinder()` method with all filter logic
- [ ] Add `bulkAddUniversities()` method for POST endpoint
- [ ] Test API endpoints with Postman/curl

### Phase 2: Frontend View (Est. 2-3 hours)
- [ ] Create `university-finder.blade.php` view file
- [ ] Implement filter panel with all filter types
- [ ] Implement results table with sortable columns
- [ ] Implement bulk selection checkboxes
- [ ] Implement pagination controls
- [ ] Add loading states and empty states

### Phase 3: Navigation & Polish (Est. 1 hour)
- [ ] Add "University Finder" link to Plan sidebar navigation
- [ ] Add success/error toast notifications
- [ ] Test with various filter combinations
- [ ] Test bulk add with 1, 10, 50+ universities
- [ ] Test edge cases (no plan countries, all universities already added)

---

## Related Files Reference

### Models
- `app/Models/University.php` - Has `search()`, `byCountry()`, `bySubject()`, `byDataCompleteness()` scopes
- `app/Models/Subject.php` - Belongs to `SubjectCategory`
- `app/Models/SubjectCategory.php` - Has `getOptionsWithSubjects()` helper
- `app/Models/UniversityRanking.php` - Has `latestFirst()` scope
- `app/Models/QsPlanCountry.php` - Links to plan and has `country_code`
- `app/Models/QsPlanUniversity.php` - Has `source` field for tracking origin

### Existing Patterns to Follow
- `resources/views/qs-surveys/plan/universities.blade.php` - Reference for styling, Alpine.js patterns
- `QsSurveyPlanController::searchUniversities()` - Reference for search logic structure
- `QsSurveyPlanController::universities()` - Reference for loading plan data

### Key Model Methods
```php
// University.php
$university->getLatestRanking('qs');  // Returns UniversityRanking or null
$university->subjects;                 // BelongsToMany relationship
$university->calculateDataCompleteness();

// SubjectCategory.php
SubjectCategory::getOptionsWithSubjects();  // Returns grouped options array
```

---

## Testing Scenarios

### Functional Tests
1. **No filters**: Should return all universities from plan countries (excluding already in plan)
2. **Country filter**: Should only return universities from selected countries
3. **Ranking filter**: Top 100 should return universities with ranking 1-100
4. **Include/exclude unranked**: Toggle should add/remove unranked universities
5. **Subject filter**: Should return universities tagged with selected subjects
6. **Data completeness**: Multiple selection should use OR logic
7. **Academics range**: Min and max should filter correctly
8. **Combined filters**: All filters should work together (AND logic)
9. **Bulk add**: Should add all selected and return correct counts
10. **Pagination**: Should navigate correctly and maintain filters

### Edge Cases
1. Plan has no countries → Show message to add countries first
2. All universities from plan countries already in plan → Show appropriate message
3. Selected university's country removed from plan during selection → Skip with count
4. Very large result set → Pagination should handle efficiently

---

## Notes

- Only show universities from countries that are already added to the plan
- Exclude universities that are already in the plan from results
- Subject filter uses the `university_subjects` pivot table
- QS Ranking comes from `university_rankings` table with provider code 'qs'
- The `source` field in `QsPlanUniversity` will be set to `'finder'` for universities added via this page
- Consider adding a "Quick Add" button per row for single-university addition (future enhancement)

