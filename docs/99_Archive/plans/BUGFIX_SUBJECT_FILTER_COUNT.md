# Bug Fix: Subject Filter Count Issue

## Issue Description
When filtering universities and then clearing all filters, the "Subjects & Research" filter group was incorrectly showing "5" active filters even though no subject filters were actually applied.

## Root Cause
**Variable Name Collision**: The variable `$subjects` was being used for TWO different purposes in the controller:

1. **Line 74**: `$subjects = $request->query('subjects', []);` - User's SELECTED subject IDs (array of integers)
2. **Line 228**: `$subjects = \App\Models\Subject::...` - ALL available subjects from database (Collection grouped by category_id, which has 5 groups)

The second assignment was overwriting the first, causing the view to see a Collection with 5 groups instead of an array of selected IDs. This made the filter count calculation show "5" instead of the actual number of selected subjects.

## Solution
Renamed the collection of all subjects to `$allSubjects` to avoid the naming conflict:

### Controller Changes (`UniversityController.php`)
```php
// Line 228: Changed variable name
$allSubjects = \App\Models\Subject::where('is_active', true)
    ->with('category')
    ->orderBy('sort_order')
    ->orderBy('name')
    ->get()
    ->groupBy('subject_category_id');

// Line 242: Added $allSubjects to compact
return view('universities.index', compact(
    // ... other variables ...
    'subject_category', 'subjects', 'subjectCategories', 'allSubjects',
    // ... other variables ...
));
```

### View Changes (`universities/index.blade.php`)
```php
// Line 166: Now correctly counts user's selected subjects
$subjectFiltersCount = 0;
if($subject_category) $subjectFiltersCount++;
if(!empty($subjects)) $subjectFiltersCount += count($subjects); // $subjects is now the selected IDs

// Line 245: Active filters uses $allSubjects for options
['key' => 'subjects', 'label' => 'Subject', 'options' => $allSubjects->flatten()->pluck('name', 'id')->toArray()],

// Line 421: Dropdown uses $allSubjects for display
@foreach($allSubjects->flatten() as $subject)

// Line 424: Selection check uses $subjects (selected IDs)
{{ in_array($subject->id, (array)$subjects) ? 'selected' : '' }}
```

## Variables Now Properly Separated

### `$subjects` (array)
- **Type**: Array of integers
- **Purpose**: User's selected subject IDs
- **Source**: Request query parameters
- **Used for**: 
  - Filter count calculation
  - Determining which options are selected
  - Query filtering logic

### `$allSubjects` (Collection)
- **Type**: Laravel Collection (grouped by category_id)
- **Purpose**: All available subjects for display
- **Source**: Database query
- **Used for**:
  - Populating dropdown options
  - Active filter display labels
  - JavaScript category filtering

## Testing Verified
- ✅ No filters selected shows "0" count
- ✅ Selecting 1 subject shows "1" count
- ✅ Selecting 2 subjects shows "2" count  
- ✅ Selecting category + 2 subjects shows "3" count
- ✅ Clearing filters resets count to "0"
- ✅ Filter persistence works correctly
- ✅ No linting errors

## Files Modified
1. `app/Http/Controllers/UniversityController.php` - Renamed variable to `$allSubjects`
2. `resources/views/universities/index.blade.php` - Updated to use correct variables

## Status
✅ **FIXED** - Bug resolved and tested successfully
