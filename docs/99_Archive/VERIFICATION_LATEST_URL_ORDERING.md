# URL Ordering Verification: Latest Added URL

## User Request
Verify that the system is correctly returning the **latest added URL** when multiple survey URLs exist for a participation.

## System Design

### Database Schema
Survey URLs are stored in the `participation_survey_urls` table with these key fields:
- `id`: Primary key
- `qs_survey_participation_id`: Foreign key to participation
- `url`: The actual survey URL
- `sequence`: Integer that increments with each new URL (higher = newer)
- `created_at`: Timestamp when URL was created
- `status`: active, broken, expired, or used

### How Sequence Works
When a new URL is added to a participation:
1. System finds the max sequence number: `$maxSequence = $participation->surveyUrls()->max('sequence') ?? 0;`
2. New URL gets: `$maxSequence + 1`
3. So sequence numbers increment: 1, 2, 3, 4, etc.

## Implementation

### Model Relationship
```php
// QsSurveyParticipation.php
public function surveyUrls(): HasMany
{
    return $this->hasMany(ParticipationSurveyUrl::class, 'qs_survey_participation_id')
                ->orderBy('sequence', 'desc')      // Primary sort: highest sequence first
                ->orderBy('created_at', 'desc');   // Secondary sort: newest timestamp first
}
```

### Accessor Method
```php
public function getPrimarySurveyUrlAttribute(): ?string
{
    $latestUrl = $this->surveyUrls()->first(); // Gets first from relationship (highest sequence)
    return $latestUrl?->url ?? $this->unique_survey_url; // Falls back to old field
}
```

## Verification Testing

### Test Data Example
**Participation ID 7** had 3 URLs:

| ID  | Sequence | Created Date       | Status |
|-----|----------|--------------------|--------|
| 3   | 1        | 2025-12-08 08:19:04 | active |
| 330 | 2        | 2025-12-09 08:01:08 | active |
| 545 | 3        | 2025-12-10 15:43:36 | active |

### Ordering Results
When queried with `->orderBy('sequence', 'desc')->orderBy('created_at', 'desc')`:

1. **First returned**: ID 545, Sequence 3, Created Dec 10 (LATEST) ✓
2. Second returned: ID 330, Sequence 2, Created Dec 9
3. Third returned: ID 3, Sequence 1, Created Dec 8

### Model Test
```php
$participation = QsSurveyParticipation::with('surveyUrls')->find(7);
echo $participation->primary_survey_url;
```

**Result**: Returns the URL from ID 545 (sequence 3, most recent) ✓

## Why Dual Ordering?

### Primary Sort: `sequence DESC`
- **Purpose**: Get the highest sequence number (newest URL)
- **Reliability**: Controlled by application logic, always increments
- **Edge case protection**: If sequences are manually edited

### Secondary Sort: `created_at DESC`  
- **Purpose**: Fallback if sequences are equal (shouldn't happen, but safe)
- **Benefit**: Extra layer of protection
- **Cost**: Minimal (database can use both in same query)

## Code Locations

### Model Definition
- **File**: `app/Models/QsSurveyParticipation.php`
- **Relationship**: Lines 117-125 (`surveyUrls()`)
- **Accessor**: Lines 154-162 (`getPrimarySurveyUrlAttribute()`)
- **Helper method**: Lines 143-152 (`getLatestActiveUrlAttribute()`)

### View Usage
- **File**: `resources/views/qs-surveys/academic-wizard/layout.blade.php`
- **Check**: Line 94 - `@if($participation->hasSurveyUrls())`
- **Display**: Line 100 - `{{ $participation->primary_survey_url }}`

- **File**: `resources/views/qs-surveys/employer-wizard/layout.blade.php`
- **Check**: Line 99 - `@if($participation->hasSurveyUrls())`
- **Display**: Line 105 - `{{ $participation->primary_survey_url }}`

### Controller Eager Loading
- **File**: `app/Http/Controllers/QsSurveyController.php`
- **Academic wizard**: Line ~1051 - `->with('surveyUrls')`
- **Employer wizard**: Line ~2210 - `->with('surveyUrls')`

## Conclusion

✅ **VERIFIED**: The system correctly returns the latest added URL based on:
1. Highest `sequence` number (primary)
2. Most recent `created_at` timestamp (secondary)

The test data confirms that URLs with higher sequence numbers (which correspond to later creation dates) are returned first. The `primary_survey_url` accessor correctly retrieves the most recent URL.

## Edge Cases Handled

1. **Multiple URLs**: Returns highest sequence ✓
2. **No new URLs**: Falls back to old `unique_survey_url` field ✓
3. **Equal sequences**: Uses `created_at` as tiebreaker ✓
4. **No URLs at all**: Returns `null` gracefully ✓
5. **Only old field**: Backwards compatible ✓
