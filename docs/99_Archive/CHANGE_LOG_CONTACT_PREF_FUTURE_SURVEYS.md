# Default Value Change: contact_pref_future_surveys

## Summary
Changed the default value of the `contact_pref_future_surveys` field from `false` to `true` in the `academics` table. This makes "Yes, I would like to participate in future editions of the academic survey" the default checked option when creating new academic records.

## Changes Made

### 1. Database Migration
**File:** `database/migrations/2025_12_22_090252_set_default_contact_pref_future_surveys_to_true_for_academics.php`

- Created a new migration to change the column default from `false` to `true`
- Updated any existing NULL values to `true` for consistency
- Includes a rollback method to revert the change if needed

**Migration run on:** 2025-12-22

### 2. Form Field Update
**File:** `resources/views/academics/form-fields.blade.php` (line 709)

Changed the fallback value from `false` to `true`:
```php
// Before:
{{ old('contact_pref_future_surveys', $academic->contact_pref_future_surveys ?? false) ? 'checked' : '' }}

// After:
{{ old('contact_pref_future_surveys', $academic->contact_pref_future_surveys ?? true) ? 'checked' : '' }}
```

## Verification

The database column `contact_pref_future_surveys` in the `academics` table now has:
- **Type:** `tinyint(1)` (boolean)
- **Default:** `1` (TRUE)
- **Null:** NO

## Impact

### New Academic Records
- When creating a new academic through the form, the checkbox will be checked by default
- The database will store `true` (1) if the checkbox is not explicitly unchecked

### Existing Records
- Existing records with NULL values were updated to `true`
- Existing records with explicit `false` or `true` values remain unchanged

### User Experience
- Users creating new academic profiles will see the "participate in future surveys" option pre-checked
- Users can still uncheck this option if they don't want to participate
- Aligns with QS Academic Survey best practices (as noted in documentation that suggests this as the standard option)

## Related Fields
This field is part of a group of contact preferences:
- `contact_pref_insights` (default: false)
- `contact_pref_research` (default: false)  
- `contact_pref_future_surveys` (default: **now true**)

## Database Table
- **Table:** `academics`
- **Column:** `contact_pref_future_surveys`
- **Purpose:** Indicates whether the academic wants to participate in future editions of the QS academic survey
- **Referenced in:** QS Academic Survey Wizard (Pages 11-13)
