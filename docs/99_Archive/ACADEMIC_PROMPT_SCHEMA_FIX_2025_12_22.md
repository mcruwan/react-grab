# Academic Profile Generation Prompt - Schema Fix

**Date:** December 22, 2025  
**Issue:** Prompt fields did not match current database schema  
**Status:** ✅ RESOLVED

## Problem

The `academic_profile_generate` prompt was requesting fields that no longer exist in the `academics` table after recent database schema changes.

### Fields Mismatch Identified:

#### ❌ In Prompt but NOT in Database:
1. `broad_subject_categories` (plural array) → should be `broad_subject_category` (singular string)
2. `regional_knowledge_main` → changed to `regional_knowledge`
3. `regional_knowledge_sub` → **REMOVED** from schema
4. `subject_sub_specializations` → **REMOVED** from schema  
5. `subject_key` → **REMOVED** from schema

#### ⚠️ In Database but NOT in Prompt:
- `specific_subject_1` and `specific_subject_2` were in schema but not explicitly in prompt output

## Root Cause

The academic profile database schema was simplified after the prompt was initially created:
- Regional knowledge consolidated from two fields to one
- Subject categories changed from array to single value
- Sub-specializations removed entirely

## Changes Made

### 1. Updated Seeder (`database/seeders/AiPromptSeeder.php`)

**Prompt Output Structure - BEFORE:**
```json
{
  "regional_knowledge_main": "all_regions",
  "regional_knowledge_sub": "",
  "broad_subject_categories": ["string"],
  "subject_sub_specializations": {}
}
```

**Prompt Output Structure - AFTER:**
```json
{
  "regional_knowledge": "all_regions",
  "broad_subject_category": "string",
  "specific_subject_1": "string",
  "specific_subject_2": "string or null"
}
```

**Key Changes:**
- Changed `regional_knowledge_main/sub` to single `regional_knowledge`
- Changed `broad_subject_categories` (plural array) to `broad_subject_category` (singular)
- Removed `subject_sub_specializations` entirely
- Made `specific_subject_1` and `specific_subject_2` explicit in output

### 2. Updated Service (`app/Services/AcademicGeneratorService.php`)

**`parseResponse()` method changes:**
- Changed required field from `broad_subject_categories` to `broad_subject_category`
- Convert array to single value if AI returns array for `broad_subject_category`
- Changed `regional_knowledge_main` to `regional_knowledge` with fallback
- Removed `regional_knowledge_sub` handling
- Removed `subject_sub_specializations` handling
- Updated logging to use correct field names

### 3. Updated Controller (`app/Http/Controllers/AcademicController.php`)

**`generateWithAi()` method - Academic::create() changes:**

**BEFORE:**
```php
'regional_knowledge_main' => $generatedData['regional_knowledge_main'],
'regional_knowledge_sub' => $generatedData['regional_knowledge_sub'] ?? null,
'broad_subject_categories' => $generatedData['broad_subject_categories'],
'subject_sub_specializations' => $generatedData['subject_sub_specializations'] ?? [],
```

**AFTER:**
```php
'regional_knowledge' => $generatedData['regional_knowledge'],
'broad_subject_category' => $generatedData['broad_subject_category'],
'specific_subject_1' => $generatedData['specific_subject_1'],
'specific_subject_2' => $generatedData['specific_subject_2'] ?? null,
'specialized_in' => $generatedData['specialized_in'] ?? null,
'administration' => $generatedData['administration'] ?? false,
'publications_count' => $generatedData['publications_count'] ?? null,
'h_index' => $generatedData['h_index'] ?? null,
'orcid_id' => $generatedData['orcid_id'] ?? null,
'academic_rank' => $generatedData['academic_rank'] ?? null,
'preferred_language' => $generatedData['preferred_language'] ?? 'English',
```

Also added missing fields that were being generated but not saved.

### 4. Database Update

Ran seeder to update the prompt in the database:
```bash
php artisan db:seed --class=AiPromptSeeder
```

## Current Schema Alignment

After fixes, the prompt now generates all fields that exist in the `academics` table:

### ✅ Core Fields:
- `given_name`, `family_name`, `title`, `gender`, `country`
- `department`, `job_title`, `job_classification`, `academic_rank`
- `years_in_academia`

### ✅ Regional & Subject:
- `regional_knowledge` (single field: "all_regions")
- `broad_subject_category` (single value, not array)
- `specific_subject_1`, `specific_subject_2`
- `specialized_in`

### ✅ Activity Flags:
- `research`, `teaching`, `administration`

### ✅ Research Metrics:
- `publications_count`, `h_index`, `orcid_id`

### ✅ Preferences:
- `preferred_language`

### ✅ System Fields (set by controller):
- `university_id`, `status`, `consent_status`, `source_recruitment_method`

## Testing

The system now:
- ✅ Generates profiles with correct field structure
- ✅ Validates against current database schema
- ✅ Saves all generated fields to database
- ✅ Maintains QS survey optimization logic

## Impact

- **Backward Compatibility:** Parseresponse includes fallback for `regional_knowledge_main` → `regional_knowledge`
- **Data Quality:** No more schema mismatches or missing fields
- **Future-Proof:** Prompt matches actual database structure

## Files Modified

1. `database/seeders/AiPromptSeeder.php` - Updated prompt output structure
2. `app/Services/AcademicGeneratorService.php` - Fixed parseResponse() field handling
3. `app/Http/Controllers/AcademicController.php` - Updated Academic::create() field mapping

## Verification

All fields in the prompt output now match the `academics` table schema. The academic profile generation feature will now work correctly with the current database structure.

---

*Fix completed successfully on December 22, 2025*
