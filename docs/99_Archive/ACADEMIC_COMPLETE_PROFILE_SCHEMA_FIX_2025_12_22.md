# Academic "Complete Profile with AI" Schema Fix

**Date:** December 22, 2025  
**Issue:** Schema mismatch between the "Complete Profile with AI" feature prompt and the current `academics` table schema  
**Related:** Follows up on the `academic_profile_generate` prompt fix documented in `ACADEMIC_PROMPT_SCHEMA_FIX_2025_12_22.md`

## Problem

The "Complete Profile with AI" button (on the academic edit page) was using hardcoded prompts in `AcademicGeneratorService::buildCompletionPrompt()` that referenced outdated database fields:

### Fields Referenced but Not in Database:
- `regional_knowledge_main` (database has `regional_knowledge`)
- `regional_knowledge_sub` (consolidated into `regional_knowledge`)
- `broad_subject_categories` (plural array - database has `broad_subject_category` singular string)
- `subject_sub_specializations` (removed from database entirely)

### Root Cause:
Unlike the "Generate with AI" feature (which uses prompts from `AiPromptSeeder`), the "Complete Profile with AI" feature builds its prompt dynamically in the service layer using hardcoded field references that were not updated when the schema changed.

## Differences Between Two AI Features

| Feature | Prompt Source | Entry Point | Controller Method |
|---------|---------------|-------------|-------------------|
| **Generate with AI** | `AiPrompt` database via `AiPromptSeeder` | Academic index page | `generateWithAi()` |
| **Complete Profile with AI** | Hardcoded in `AcademicGeneratorService::buildCompletionPrompt()` | Academic edit page | `completeWithAi()` |

## Changes Made

### 1. AcademicGeneratorService::buildCompletionPrompt() (Lines 464-549)

**Changed field references in prompt generation:**

```php
// BEFORE: Generated separate variables for old field structure
$regionalKnowledgeMainJson = json_encode(array_keys($options['regional_knowledge_main'] ?? []));
$regionalKnowledgeSubJson = json_encode($options['regional_knowledge_sub'] ?? []);
$subSpecializationsJson = json_encode($options['subject_sub_specializations'] ?? []);

// AFTER: Single regional_knowledge field, removed sub-specializations
$regionalKnowledgeJson = json_encode(array_keys($options['regional_knowledge_main'] ?? []));
// Removed: $regionalKnowledgeSubJson
// Removed: $subSpecializationsJson
```

**Updated prompt template:**

```php
// BEFORE:
**broad_subject_categories**: {$broadSubjectsJson}
**subject_sub_specializations**: {$subSpecializationsJson}
**regional_knowledge_main**: {$regionalKnowledgeMainJson}
**regional_knowledge_sub**: {$regionalKnowledgeSubJson}

// AFTER:
**broad_subject_category**: {$broadSubjectsJson}
**regional_knowledge**: {$regionalKnowledgeJson}
// Removed subject_sub_specializations and regional_knowledge_sub
```

**Updated CRITICAL RULES:**

```php
// BEFORE:
- For broad_subject_categories, return an array like ["engineering_technology"]
- For subject_sub_specializations, return an object like {"subject_key": ["spec1", "spec2"]}
- For regional_knowledge_main, use ONLY these values: "all_regions", ...

// AFTER:
- For broad_subject_category, return a SINGLE string value like "engineering_technology" (NOT an array)
- For specific_subject_1 and specific_subject_2, ensure they align with the selected broad_subject_category
- For regional_knowledge, use ONLY these values: "all_regions", ...
```

### 2. AcademicGeneratorService::parseCompletionResponse() (Lines 554-624)

**Changed response parsing logic:**

```php
// BEFORE: Ensured arrays for old fields
if (isset($data['broad_subject_categories']) && !is_array($data['broad_subject_categories'])) {
    $data['broad_subject_categories'] = [$data['broad_subject_categories']];
}
if (isset($data['subject_sub_specializations']) && !is_array($data['subject_sub_specializations'])) {
    $data['subject_sub_specializations'] = [];
}

// AFTER: Convert to singular string, handle backward compatibility
if (isset($data['broad_subject_category'])) {
    if (is_array($data['broad_subject_category'])) {
        $data['broad_subject_category'] = !empty($data['broad_subject_category']) 
            ? $data['broad_subject_category'][0] 
            : null;
    }
}

// Handle backward compatibility
if (isset($data['regional_knowledge_main']) && !isset($data['regional_knowledge'])) {
    $data['regional_knowledge'] = $data['regional_knowledge_main'];
    unset($data['regional_knowledge_main']);
}
if (isset($data['regional_knowledge_sub'])) {
    unset($data['regional_knowledge_sub']); // No longer used
}
if (isset($data['broad_subject_categories']) && !isset($data['broad_subject_category'])) {
    $data['broad_subject_category'] = is_array($data['broad_subject_categories']) 
        ? (!empty($data['broad_subject_categories']) ? $data['broad_subject_categories'][0] : null)
        : $data['broad_subject_categories'];
    unset($data['broad_subject_categories']);
}
if (isset($data['subject_sub_specializations'])) {
    unset($data['subject_sub_specializations']); // No longer exists
}
```

### 3. AcademicGeneratorService::formatFieldValue() (Lines 380-398)

**Updated field mapping:**

```php
// BEFORE:
$optionMap = [
    'regional_knowledge_main' => 'regional_knowledge_main',
    // ...
];

// AFTER:
$optionMap = [
    'regional_knowledge' => 'regional_knowledge_main', // DB field → options key
    // ...
];
```

### 4. AcademicController::completeWithAi() (Lines 776-1163)

**Updated fillable fields list (line ~825):**

```php
// BEFORE:
$fillableFields = [
    'regional_knowledge_main', 'regional_knowledge_sub',
    'broad_subject_categories', 'subject_sub_specializations',
    // ...
];

// AFTER:
$fillableFields = [
    'regional_knowledge',
    'broad_subject_category', 'specific_subject_1', 'specific_subject_2',
    'specialized_in', 'administration', 'publications_count', 'h_index',
    'academic_rank', 'preferred_language',
    // ...
];
```

**Updated validation logic (line ~850):**

```php
// BEFORE:
if ($field === 'regional_knowledge_main' && !empty($value)) {
    // validate...
}

// AFTER:
if ($field === 'regional_knowledge' && !empty($value)) {
    // validate...
}
```

**Updated JSON field handling (line ~944):**

```php
// BEFORE:
if (in_array($field, ['broad_subject_categories', 'subject_sub_specializations'])) {
    // Handle as JSON array...
}

// AFTER:
if ($field === 'broad_subject_category') {
    // Convert array to single value if needed
    if (is_array($value)) {
        $value = !empty($value) ? $value[0] : null;
    }
    $academic->$field = $value;
}
```

## Verification Steps

1. **Test "Complete Profile with AI" button:**
   - Navigate to an existing academic profile edit page
   - Click "Complete Profile with AI"
   - Select fields to generate
   - Verify the AI generates appropriate values
   - Accept and save the values
   - Verify all fields save correctly to the database

2. **Check field alignment:**
   - Verify `regional_knowledge` (not `regional_knowledge_main/sub`)
   - Verify `broad_subject_category` is a single string (not array)
   - Verify no references to `subject_sub_specializations`

3. **Test backward compatibility:**
   - The service now handles old field names gracefully and converts them

## Impact

- ✅ "Complete Profile with AI" now uses the correct database schema
- ✅ No more failed saves due to invalid field names
- ✅ AI generates data in the correct format for the database
- ✅ Backward compatibility ensures no breaking changes if AI returns old field names
- ✅ Consistent field naming between both AI generation features

## Related Documentation

- `ACADEMIC_PROMPT_SCHEMA_FIX_2025_12_22.md` - Fix for "Generate with AI" prompt
- `GUIDE_AI_PROMPT_INTEGRATION.md` - Updated with schema validation guidelines
- Migration: `database/migrations/2025_11_15_104452_create_academics_table.php`

## Testing Checklist

- [ ] "Complete Profile with AI" generates valid field values
- [ ] All generated fields save correctly to database
- [ ] `regional_knowledge` field saves as single value
- [ ] `broad_subject_category` saves as string (not array)
- [ ] No errors in logs about unfillable fields
- [ ] Fields align with `specific_subject_1` and `specific_subject_2` correctly
