# Bug Fix: Survey URL Not Displaying

## Issue
The survey wizard layouts were showing "No survey URL assigned" even when survey URLs existed in the database. This happened because the templates were only checking the old `unique_survey_url` field directly on the `qs_survey_participations` table, but URLs are now stored in the `participation_survey_urls` table.

## Root Cause
When the application was refactored to support multiple survey URLs per participation (migration `2025_12_06_100000_create_participation_survey_urls_table.php`), the URLs were migrated to a new table. However, the wizard layout templates were not updated to check this new relationship.

### Old Code Issue
```php
// Only checked the old field:
@if($participation->unique_survey_url)
    {{ $participation->unique_survey_url }}
@endif
```

This would return false even if URLs existed in the `participation_survey_urls` table.

## Solution

### 1. Updated View Templates
**Files Modified:**
- `resources/views/qs-surveys/academic-wizard/layout.blade.php` (lines 94-117)
- `resources/views/qs-surveys/employer-wizard/layout.blade.php` (lines 99-124)

**Changes:**
- Changed condition from `@if($participation->unique_survey_url)` to `@if($participation->hasSurveyUrls())`
- Changed display from `{{ $participation->unique_survey_url }}` to `{{ $participation->primary_survey_url }}`

The `hasSurveyUrls()` method checks BOTH the new `surveyUrls` relationship AND the old `unique_survey_url` field for backwards compatibility.

The `primary_survey_url` accessor returns the most recent URL from the relationship, or falls back to the old field if needed.

### 2. Updated Controllers
**File Modified:**
- `app/Http/Controllers/QsSurveyController.php`

**Changes:**
- Line ~1051: Added `->with('surveyUrls')` to eager load the relationship in `academicWizardPage()`
- Line ~2210: Added `->with('surveyUrls')` to eager load the relationship in `employerWizardPage()`

This prevents N+1 queries and ensures the relationship data is available to the view.

## Model Methods Used

The `QsSurveyParticipation` model already had these helper methods (no changes needed):

```php
// Check if participation has any survey URLs (new or old)
public function hasSurveyUrls(): bool
{
    return $this->surveyUrls()->exists() || $this->unique_survey_url;
}

// Get the primary (most recent) survey URL string
public function getPrimarySurveyUrlAttribute(): ?string
{
    $latestUrl = $this->surveyUrls()->first();
    return $latestUrl?->url ?? $this->unique_survey_url;
}
```

## Testing
After these changes, the survey URL should display correctly when:
1. URLs exist in the `participation_survey_urls` table
2. URLs exist only in the old `unique_survey_url` field (backwards compatibility)
3. Multiple URLs exist (shows the most recent one)

## Backwards Compatibility
✓ Maintains full backwards compatibility with old `unique_survey_url` field
✓ No database migrations required
✓ No breaking changes to existing functionality

## Related Files
- Model: `app/Models/QsSurveyParticipation.php`
- URL Model: `app/Models/ParticipationSurveyUrl.php`
- Migration: `database/migrations/2025_12_06_100000_create_participation_survey_urls_table.php`
