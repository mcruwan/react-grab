# Bug Fix: Education Level Focus Field Not Saving

**Date:** December 25, 2025  
**Issue:** Education Level Focus dropdown value not persisting after save  
**Status:** ✅ FIXED

---

## Problem Description

When editing an academic profile:
1. User selects a value from the "Education Level Focus" dropdown
2. User clicks Save
3. Upon page refresh or navigating back, the dropdown shows "Select Education Level" instead of the saved value
4. User reported: "I don't know whether it is saved in the database or some issue in this field"

---

## Root Cause Analysis

The `education_level_focus` field was **NOT being saved to the database** due to missing validation rules in the controller.

### Investigation Steps

1. **Database Schema** ✅ CORRECT
   - Migration `2025_12_20_131824_add_survey_gap_fields_to_academics_table.php` created the column
   - Enum field with 6 options: undergraduate, masters, doctoral, executive, all, other
   - Migration status: **Ran** (confirmed via `php artisan migrate:status`)

2. **Model Configuration** ✅ CORRECT
   - `app/Models/Academic.php` line 41: `education_level_focus` is in `$fillable` array
   - Field is marked as fillable, allowing mass assignment

3. **Config Options** ✅ CORRECT
   - `config/academic_options.php` lines 502-509: Options defined correctly
   - Proper key-value mapping for all 6 education levels

4. **Form View** ✅ CORRECT
   - `resources/views/academics/form-fields.blade.php` lines 284-289
   - Form field properly configured with `old()` helper to restore values
   - Correctly uses `academic_options('education_level_focus')` for dropdown options

5. **Controller Validation** ❌ **ROOT CAUSE FOUND**
   - `app/Http/Controllers/AcademicController.php` method `validateAcademic()`
   - **MISSING validation rule for `education_level_focus`**
   - When validation runs, fields not in the rules array are **stripped out** by Laravel
   - Result: The field never reaches the `$academic->update($validated)` call

---

## The Fix

### File Modified
`app/Http/Controllers/AcademicController.php`

### Changes Made

#### Added to lines 490-491 (variable extraction):
```php
$educationLevelOptions = array_keys(academic_options('education_level_focus'));
$likertOptions = array_keys(academic_options('social_engagement_likert'));
```

#### Added to validation rules array (line 510):
```php
// QS Survey Page 9 - Education Level Focus
'education_level_focus' => 'nullable|in:' . implode(',', $educationLevelOptions),
```

#### Also fixed 12 other related survey gap fields (lines 525-539):
```php
// QS Survey Page 10A - Social Engagement Statements (Likert scale)
'social_climate_impact' => 'nullable|in:' . implode(',', $likertOptions),
'social_disability_support' => 'nullable|in:' . implode(',', $likertOptions),
'social_lgbt_equality' => 'nullable|in:' . implode(',', $likertOptions),
'social_gender_equality' => 'nullable|in:' . implode(',', $likertOptions),
'social_ethical_conduct' => 'nullable|in:' . implode(',', $likertOptions),
'social_positive_impact' => 'nullable|in:' . implode(',', $likertOptions),
// QS Survey Pages 11-13 - Contact Preferences
'contact_pref_insights' => 'nullable|boolean',
'contact_pref_research' => 'nullable|boolean',
'contact_pref_future_surveys' => 'nullable|boolean',
// QS Survey Page 11 - Optional Section Preferences
'optional_section_online_learning' => 'nullable|boolean',
'optional_section_student_flow' => 'nullable|boolean',
'optional_section_student_experience' => 'nullable|boolean',
```

---

## Why This Happened

The survey gap fields were added to the system on December 20, 2025 via:
- Migration (database schema) ✅
- Model fillable array ✅
- Config options ✅
- Form views ✅

But the **controller validation rules were not updated** at the same time. This is a common oversight when adding new fields to existing forms.

---

## Impact Analysis

### Fields Affected (13 total)

All fields from migration `2025_12_20_131824_add_survey_gap_fields_to_academics_table.php`:

1. ❌ `education_level_focus` - **Now Fixed**
2. ❌ `social_climate_impact` - **Now Fixed**
3. ❌ `social_disability_support` - **Now Fixed**
4. ❌ `social_lgbt_equality` - **Now Fixed**
5. ❌ `social_gender_equality` - **Now Fixed**
6. ❌ `social_ethical_conduct` - **Now Fixed**
7. ❌ `social_positive_impact` - **Now Fixed**
8. ❌ `contact_pref_insights` - **Now Fixed**
9. ❌ `contact_pref_research` - **Now Fixed**
10. ❌ `contact_pref_future_surveys` - **Now Fixed**
11. ❌ `optional_section_online_learning` - **Now Fixed**
12. ❌ `optional_section_student_flow` - **Now Fixed**
13. ❌ `optional_section_student_experience` - **Now Fixed**

### Data Loss Assessment

**Any data entered for these 13 fields between December 20, 2025 and December 25, 2025 was NOT saved to the database.**

Users would have seen the fields in the form, filled them out, clicked save, received a success message, but the values were silently discarded during validation.

---

## Testing Recommendations

### Manual Testing Steps

1. Navigate to Academic Edit page (e.g., `/academics/1/edit`)
2. Scroll to "Education Level Focus" field
3. Select any option (e.g., "Masters")
4. Click "Save"
5. Verify success message appears
6. Navigate back to the edit page or refresh
7. ✅ Verify the dropdown shows the selected value ("Masters") instead of "Select Education Level"
8. Check database directly: `SELECT id, given_name, family_name, education_level_focus FROM academics WHERE id = 1;`
9. ✅ Verify the value is stored in the database

### Test All 13 Fields

Repeat similar tests for:
- Social engagement statements (6 Likert scale dropdowns)
- Contact preferences (3 checkboxes)
- Optional section preferences (3 checkboxes)

---

## Prevention Measures

### Checklist for Adding New Fields to Existing Forms

When adding new fields to the Academic model (or any model), ensure ALL of these are updated:

1. ✅ Database migration (`database/migrations/`)
2. ✅ Model `$fillable` array (`app/Models/Academic.php`)
3. ✅ Model `$casts` array (if special type handling needed)
4. ✅ Config options (`config/academic_options.php`)
5. ✅ Form view (`resources/views/academics/form-fields.blade.php`)
6. ✅ Show view (`resources/views/academics/show.blade.php`)
7. ✅ **Controller validation rules** (`app/Http/Controllers/AcademicController.php`) ⚠️ **CRITICAL**
8. ✅ API resources (if applicable)
9. ✅ Tests (if applicable)
10. ✅ Documentation

### Code Review Focus

When reviewing PRs that add new fields:
- **Explicitly check that validation rules are updated**
- Look for the field name in the `validateAcademic()` method
- Verify the validation rule matches the database column type

---

## Related Files

### Modified
- `app/Http/Controllers/AcademicController.php` - Added 13 validation rules

### Referenced (No changes needed)
- `database/migrations/2025_12_20_131824_add_survey_gap_fields_to_academics_table.php`
- `app/Models/Academic.php`
- `config/academic_options.php`
- `resources/views/academics/form-fields.blade.php`

---

## QS Survey Context

The `education_level_focus` field is part of the **QS Global Academic Survey** (Page 9 of 13).

### Survey Flow Impact

This field determines the next page shown in the survey:

| Selection | Next Page |
|-----------|-----------|
| "Masters" or "All" | → Page 10B (Business Schools) → Page 10A (Social Engagement) |
| "Undergraduate", "Doctoral", "Executive", "Other" | → Page 10A (Social Engagement) |

### Survey Importance

- Used in QS Sustainability Rankings
- Contributes to university reputation scores
- Critical for proper survey flow logic

---

## Conclusion

**Root Cause:** Missing validation rules in controller  
**Fix:** Added 13 validation rules for all survey gap fields  
**Verification:** No linter errors, migration confirmed ran  
**Status:** ✅ Complete and ready for testing

---

**Author:** AI Programmer  
**Reviewer:** [Pending]  
**Deployed:** [Pending]



















