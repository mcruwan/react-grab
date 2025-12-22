# Migration: Academic Profile Completion Prompt to Database

**Date:** December 22, 2025  
**Issue:** "Complete Profile with AI" prompt was hardcoded and not manageable via AI Prompt Manager UI  
**Solution:** Migrated the hardcoded prompt to the database-driven `AiPrompt` system

## Problem

The "Complete Profile with AI" feature used a hardcoded prompt built in `AcademicGeneratorService::buildCompletionPrompt()`, which meant:

❌ Not visible in AI Prompt Manager UI  
❌ No version history tracking  
❌ Not editable by admins without code changes  
❌ Inconsistent with other AI features that use database prompts  
❌ Harder to maintain and update

Meanwhile, the "Generate with AI" feature properly used the database-driven prompt system (`academic_profile_generate`).

## Solution

Migrated the completion prompt to the database system while maintaining backward compatibility.

### Changes Made

#### 1. Added Prompt to AiPromptSeeder.php

Created new prompt entry: `academic_profile_complete`

**Location:** After the `academic_profile_generate` prompt definition (around line 219)

**Key Details:**
- **Key:** `academic_profile_complete`
- **Name:** Academic Profile Completion
- **Category:** University Management
- **Usage Location:** Academics > Edit > Complete Profile with AI
- **Default Model:** `anthropic/claude-3.5-sonnet`

**Variables:**
```php
[
    'existing_data',           // Existing profile data as formatted string
    'university_context',      // University details if available
    'fields_to_generate',      // Comma-separated list of fields to generate
    'country_code',            // 2-letter country code
    'job_classifications_json', // Valid job classifications
    'broad_subjects_json',     // Valid broad subject categories
    'specific_subjects_by_category_json', // Specific subjects by category
    'genders_json',            // Valid genders
    'titles_json',             // Valid titles
    'academic_ranks_json',     // Valid academic ranks
    'regional_knowledge_json', // Valid regional knowledge values
    'social_engagement_json',  // Valid social engagement values
]
```

#### 2. Updated AcademicGeneratorService.php

**Created new method:** `buildCompletionPromptFromDatabase()`

This method:
1. Builds the same context data as before
2. Calls `$this->aiPromptService->render('academic_profile_complete', $variables)`
3. Falls back to the hardcoded `buildCompletionPrompt()` if the database prompt is not found

**Updated method:** `completeProfile()`

Changed from:
```php
$prompt = $this->buildCompletionPrompt($academic, $fieldsToGenerate);
```

To:
```php
$prompt = $this->buildCompletionPromptFromDatabase($academic, $fieldsToGenerate);
```

**Kept legacy method:** `buildCompletionPrompt()`

Renamed docblock to indicate it's the "legacy hardcoded version - kept as fallback". This ensures:
- Zero breaking changes
- Graceful degradation if database prompt is missing
- Easy rollback if needed

### Prompt Structure

The database prompt uses the same structure as the hardcoded version but with proper variable placeholders:

```
You are completing a partially filled academic profile...

## EXISTING PROFILE DATA (USE AS CONSTRAINTS)
{existing_data}{university_context}

## FIELDS TO GENERATE
Generate ONLY these fields: {fields_to_generate}

## IMPORTANT CONSTRAINTS
1. The generated fields MUST be consistent with existing profile data
2. ...

## VALID OPTIONS (USE ONLY THESE EXACT VALUES)
**job_classifications**: {job_classifications_json}
**broad_subject_category**: {broad_subjects_json}
...

## OUTPUT FORMAT
Return ONLY a valid JSON object...

CRITICAL RULES:
- For broad_subject_category, return a SINGLE string value (NOT an array)
- For regional_knowledge, use correct values
- ...
```

## Benefits

✅ **Now visible in AI Prompt Manager** - Admins can view and edit via Settings > AI Prompts  
✅ **Version history** - All changes tracked via `AiPromptVersion`  
✅ **Consistent with other features** - Both Generate and Complete now use database prompts  
✅ **No breaking changes** - Fallback to hardcoded version if database prompt fails  
✅ **Better maintainability** - Single source of truth for prompt content  

## Testing

**To verify the prompt appears in Prompt Manager:**

1. Navigate to Settings > AI Prompts
2. Look for "Academic Profile Completion" under University Management category
3. Verify it shows:
   - Usage Location: Academics > Edit > Complete Profile with AI
   - Default Model: anthropic/claude-3.5-sonnet
   - Active status

**To test the feature works:**

1. Go to any academic profile edit page
2. Click "Complete Profile with AI"
3. Select fields to generate
4. Verify AI generates appropriate values
5. Check logs for: "Rendered prompt: academic_profile_complete"

## Migration Path

1. ✅ Added prompt definition to `AiPromptSeeder.php`
2. ✅ Created `buildCompletionPromptFromDatabase()` method
3. ✅ Updated `completeProfile()` to use new method
4. ✅ Ran seeder: `php artisan db:seed --class=AiPromptSeeder`
5. ✅ Verified prompt appears in database and UI

## Rollback Plan

If issues arise, the system automatically falls back to the hardcoded `buildCompletionPrompt()` method. To force using the old method:

```php
// In AcademicGeneratorService::completeProfile()
// Change this:
$prompt = $this->buildCompletionPromptFromDatabase($academic, $fieldsToGenerate);

// Back to this:
$prompt = $this->buildCompletionPrompt($academic, $fieldsToGenerate);
```

## Related Files

- `database/seeders/AiPromptSeeder.php` - Prompt definition
- `app/Services/AcademicGeneratorService.php` - Service implementation
- `docs/99_Archive/ACADEMIC_COMPLETE_PROFILE_SCHEMA_FIX_2025_12_22.md` - Schema alignment fixes
- `docs/01_System/GUIDE_AI_PROMPT_INTEGRATION.md` - AI integration guidelines

## Prompt Count Update

The system now has **5 total prompts** in the Prompt Manager:

| Prompt Key | Category | Usage |
|-----------|----------|-------|
| `university_lookup` | University Management | Universities > Create/Edit > AI Lookup |
| `academic_profile_generate` | University Management | Academics > Create > Generate with AI |
| `academic_profile_complete` | University Management | **Academics > Edit > Complete Profile with AI** |
| `subject_suggest` | University Management | Universities > Edit > Subject Tags |
| `university_import_ai` | Import Tools | Universities > Import > AI Generate |
