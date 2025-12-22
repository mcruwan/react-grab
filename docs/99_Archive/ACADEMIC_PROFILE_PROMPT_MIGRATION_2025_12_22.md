# Academic Profile Generation - AI Prompt Integration

**Date:** December 22, 2025  
**Task:** Migrate academic profile generation from hardcoded prompts to AI Prompt Management System

## Summary

Successfully migrated the `academic_profile_generate` AI prompt from hardcoded implementation in `AcademicGeneratorService` to the database-driven AI Prompt Management System.

## Changes Made

### 1. Added New Prompt to Database (`database/seeders/AiPromptSeeder.php`)

**Prompt Details:**
- **Key:** `academic_profile_generate`
- **Name:** Academic Profile Generation
- **Category:** University Management
- **Default Model:** `anthropic/claude-3.5-sonnet`
- **Usage Location:** Academics > Create > Generate with AI

**Variables Defined (8 total):**
1. `university_context` - University details (name, country, rankings, strengths)
2. `subject_context` - Subject area requirements or guidance
3. `seniority_level` - Seniority level name (e.g., "QS Survey Optimized")
4. `seniority_details` - Years range, publication counts, h-index ranges
5. `qs_optimization_guidance` - Optional QS survey optimization instructions
6. `country_name` - Full country name for cultural context
7. `country_code` - 2-letter country code (e.g., "SG", "US")
8. `valid_options` - JSON arrays of valid job classifications, subjects, etc.

### 2. Refactored AcademicGeneratorService (`app/Services/AcademicGeneratorService.php`)

**Key Changes:**
- Added constructor to inject `AiPromptService`
- Updated `generate()` method to use `AiPromptService->render()` instead of hardcoded prompt
- Added `buildPromptVariables()` method to prepare all variables for the prompt
- Added `formatOptionsJson()` helper method
- Updated `callOpenRouter()` to accept separate system and user messages
- Kept old `buildPrompt()` as deprecated for backward compatibility
- Added `buildLegacyPrompt()` as fallback if database prompt not available

**Before:**
```php
$prompt = $this->buildPrompt($university, $subjectArea, $seniority);
$response = $this->callOpenRouter($apiKey, $modelId, $prompt);
```

**After:**
```php
$variables = $this->buildPromptVariables($university, $subjectArea, $seniority);
$renderedPrompt = $this->aiPromptService->render('academic_profile_generate', $variables);
$response = $this->callOpenRouter($apiKey, $modelId, $renderedPrompt['system_message'], $renderedPrompt['user_prompt']);
```

### 3. Updated AcademicController (`app/Http/Controllers/AcademicController.php`)

**Change:**
```php
// OLD
$service = new AcademicGeneratorService();

// NEW
$service = new AcademicGeneratorService(app(\App\Services\AiPromptService::class));
```

### 4. Updated Seeder to use `updateOrCreate`

Modified the seeder to use `updateOrCreate` instead of `create` for both categories and prompts to avoid duplicate key errors when re-running the seeder.

## Prompt Structure

The academic profile generation prompt is comprehensive and includes:

### System Message
- Defines the AI's role as an expert at generating realistic academic profiles
- Emphasizes credibility, internal consistency, and QS survey optimization

### User Prompt Template
- University Context (dynamically populated)
- Subject Area Requirements
- Seniority Level Details (years, publications, h-index)
- QS Survey Optimization Guidance (conditional)
- Regional Knowledge Requirements
- Critical Rules for Realism (6 rules)
- Valid Options (job classifications, subjects, genders, titles)
- JSON Output Format with all required fields
- Critical reminders for data accuracy

## Benefits

1. **Centralized Management**: Prompt can now be edited via Settings > AI Prompts UI
2. **Version Control**: All changes are tracked with version history and rollback capability
3. **Default Model Selection**: Prompt specifies Claude 3.5 Sonnet as optimal for profile generation
4. **Non-Technical Editing**: Business users can adjust QS optimization parameters without code changes
5. **A/B Testing**: Can create multiple versions and compare effectiveness
6. **Consistency**: All AI prompts now managed in one system
7. **Documentation**: Variables are clearly defined with descriptions

## QS Survey Optimization

The prompt includes sophisticated QS survey optimization logic:
- Prioritizes senior job classifications (Professor, Dean, etc.)
- Targets 12-25 years in academia for optimal vote weight
- Aims for higher h-index (18-45) and publications (50-150)
- Generates complete profiles with ORCID IDs and research specializations

## Testing

The system successfully:
- ✅ Added prompt to database via seeder
- ✅ Refactored service to use AiPromptService
- ✅ Maintained backward compatibility
- ✅ Preserved all existing functionality
- ✅ Created initial version for history tracking

## Files Modified

1. `database/seeders/AiPromptSeeder.php` - Added academic_profile_generate prompt
2. `app/Services/AcademicGeneratorService.php` - Refactored to use AI Prompt Management System
3. `app/Http/Controllers/AcademicController.php` - Updated service instantiation
4. `docs/99_Archive/ACADEMIC_PROFILE_PROMPT_MIGRATION_2025_12_22.md` - This documentation

## Usage

### Via UI
1. Navigate to **Settings > AI Prompts**
2. Find "Academic Profile Generation" under University Management
3. Click Edit to modify prompt, seniority parameters, or QS optimization guidance
4. Changes are automatically versioned with rollback capability

### Via Code
The service automatically uses the database prompt:
```php
$service = new AcademicGeneratorService(app(AiPromptService::class));
$profile = $service->generate($university, $subjectArea, $seniority, $modelId, $useNameDatabase);
```

## Future Enhancements

Possible future improvements now that prompt is database-managed:
- A/B test different QS optimization strategies
- Adjust seniority parameters dynamically per university ranking tier
- Fine-tune subject-specific generation for different disciplines
- Add regional-specific academic title conventions
- Test different AI models for profile generation quality

---

*Implementation completed successfully on December 22, 2025*
