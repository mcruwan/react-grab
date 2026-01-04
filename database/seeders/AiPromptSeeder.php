<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AiPromptCategory;
use App\Models\AiPrompt;
use App\Models\AiPromptVersion;

class AiPromptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $universityManagement = AiPromptCategory::firstOrCreate(
            ['slug' => 'university-management'],
            [
                'name' => 'University Management',
                'description' => 'AI prompts for managing university data and information',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $importTools = AiPromptCategory::firstOrCreate(
            ['slug' => 'import-tools'],
            [
                'name' => 'Import Tools',
                'description' => 'AI prompts for importing and generating university data',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $surveyTools = AiPromptCategory::firstOrCreate(
            ['slug' => 'survey-tools'],
            [
                'name' => 'Survey Tools',
                'description' => 'AI prompts for survey-related features',
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        // University Lookup Prompt
        $universityLookup = AiPrompt::updateOrCreate(
            ['key' => 'university_lookup'],
            [
                'category_id' => $universityManagement->id,
                'name' => 'University Lookup',
                'description' => 'Search online for university information including basic details, statistics, and institutional data',
                'default_model_id' => 'perplexity/sonar-pro',
                'usage_location' => 'Universities > Create/Edit > AI Lookup',
                'system_message' => 'You are a research assistant that searches the internet for verified university information. Always search online and never make up information. Return data in valid JSON format only.',
            'user_prompt' => 'You are a research assistant that MUST search the internet for current, verified information. 

IMPORTANT INSTRUCTIONS:
1. You MUST search online for real, verified information about this university
2. DO NOT make up, guess, or hallucinate ANY information
3. If you cannot find verified data for a field, return null for that field
4. Only include information you can verify from official or authoritative online sources

Search for information about: "{university_name}"{country_context}

Return ONLY a valid JSON object with these exact fields (use null for unknown values):
{
    "city": "city where the university is located",
    "country": "country name",
    "established_year": numeric year or null,
    "website_url": "official website URL",
    "type": "public" or "private" or "private_non_profit" or null,
    "total_students": numeric count or null,
    "total_faculty": numeric count or null,
    "international_students_count": numeric count or null,
    "international_faculty_count": numeric count or null,
    "research_output": "very_high" or "high" or "medium" or "low" or null (assess based on publication volume, citations, research grants, and academic impact),
    "subject_strengths": "comma-separated list of strong subjects/programs",
    "affiliations": "academic associations and memberships",
    "accreditations": "official accreditations",
    "description": "brief 2-3 sentence description of the university"
}

Return ONLY the JSON object, no additional text or markdown formatting.',
            'variables' => [
                ['name' => 'university_name', 'description' => 'Name of the university to search', 'required' => true],
                ['name' => 'country_context', 'description' => 'Optional country context (e.g., " in Japan")', 'required' => false],
            ],
            'is_active' => true,
        ]);

        // Create initial version only if this is a new prompt
        if ($universityLookup->wasRecentlyCreated) {
            AiPromptVersion::create([
            'ai_prompt_id' => $universityLookup->id,
            'version_number' => 1,
            'default_model_id' => $universityLookup->default_model_id,
            'system_message' => $universityLookup->system_message,
            'user_prompt' => $universityLookup->user_prompt,
            'variables' => $universityLookup->variables,
            'changed_by' => 'System',
            'change_notes' => 'Initial version migrated from UniversityController',
        ]);
        }

        // Academic Profile Generation Prompt
        $academicGenerate = AiPrompt::updateOrCreate(
            ['key' => 'academic_profile_generate'],
            [
                'category_id' => $universityManagement->id,
                'name' => 'Academic Profile Generation',
            'description' => 'Generate realistic academic faculty profiles optimized for QS surveys with culturally appropriate details',
            'default_model_id' => 'anthropic/claude-3.5-sonnet',
            'usage_location' => 'Academics > Create > Generate with AI',
            'system_message' => 'You are an expert at generating realistic academic profiles for university faculty members. You understand academic hierarchies, research metrics, and cultural naming conventions across different countries. Generate profiles that are credible, internally consistent, and optimized for academic reputation surveys.',
            'user_prompt' => 'Generate a SINGLE realistic academic profile for a faculty member at the following university.

## University Context
{university_context}

## Generation Requirements

{subject_context}

### Seniority Level: {seniority_level}
{seniority_details}
{qs_optimization_guidance}

### Regional Knowledge
- regional_knowledge: "all_regions" (allows voting on all regional rankings)

## CRITICAL Rules for Realism

1. **Name**: Generate a culturally appropriate name for someone from {country_name}. The name should sound authentic and natural for this country/culture.

2. **Title**: Must match gender and seniority:
   - Junior academics: "mr", "ms", "mrs", "dr"
   - Senior academics (PREFERRED): "dr", "prof"

3. **Subject Consistency**:
   - broad_subject_category must be a single value from the list
   - specific_subject_1 MUST be from the selected broad category
   - specific_subject_2 (if provided) must also align with the selected category

4. **Department**: Must logically match the subject area (e.g., Computer Science → "School of Computing" or "Department of Computer Science")

5. **Job Title**: Should be a realistic title matching job_classification (e.g., "Professor of Economics", "Dean of Engineering", "Head of Department")

6. **Research Metrics**: Higher-ranked universities (top 100) should have academics with higher metrics. For QS-optimized profiles, err on the higher end of the specified ranges.

## Valid Options (USE ONLY THESE EXACT VALUES)

{valid_options}

## Output Format

Return ONLY a valid JSON object with these exact fields (no markdown, no explanation):

{
  "given_name": "string",
  "family_name": "string",
  "title": "string (MUST be one of: mr, ms, mrs, dr, prof - PREFER dr/prof for QS optimization)",
  "gender": "string (MUST be one of: male, female, other, prefer_not_to_say)",
  "country": "{country_code}",
  "job_classification": "string (from job_classifications list - PREFER senior roles)",
  "academic_rank": "string (MUST be one of: assistant_professor, associate_professor, full_professor, lecturer, senior_lecturer, researcher, postdoc, other - PREFER full_professor/associate_professor)",
  "job_title": "string (descriptive title like \'Professor of Computer Science\' or \'Dean of Engineering\')",
  "department": "string (realistic department name like \'Department of Computer Science\')",
  "years_in_academia": number (aim for 12-25 for QS optimization),
  "regional_knowledge": "all_regions",
  "broad_subject_category": "string (SINGLE value from broad_subject_categories list)",
  "specific_subject_1": "string (from specific_subjects)",
  "specific_subject_2": "string or null",
  "specialized_in": "string (specific research focus, 2-3 sentences with concrete research interests)",
  "research": true,
  "teaching": true,
  "administration": boolean (true for senior roles like Dean, Head of Department),
  "publications_count": number,
  "h_index": number,
  "orcid_id": "string (format: 0000-000X-XXXX-XXXX) or null",
  "preferred_language": "English"
}

CRITICAL:
- country MUST be the 2-letter code "{country_code}" not the full country name
- title, gender, academic_rank MUST be exact lowercase keys from the lists above
- broad_subject_category must be a SINGLE value like "engineering_technology", "arts_humanities", etc. (not an array)
- specific_subject_1 and specific_subject_2 must match the broad_subject_category
- For QS optimization: PRIORITIZE senior job_classification, 10+ years experience, and higher research metrics

Generate the profile now:',
            'variables' => [
                ['name' => 'university_context', 'description' => 'University details (name, country, city, rankings, strengths)', 'required' => true],
                ['name' => 'subject_context', 'description' => 'Subject area requirements or guidance', 'required' => false],
                ['name' => 'seniority_level', 'description' => 'Seniority level name (e.g., "QS Survey Optimized", "Senior", "Mid-Career")', 'required' => true],
                ['name' => 'seniority_details', 'description' => 'Years range, publication counts, h-index ranges, job classifications', 'required' => true],
                ['name' => 'qs_optimization_guidance', 'description' => 'Optional QS survey optimization instructions (empty string if not applicable)', 'required' => false],
                ['name' => 'country_name', 'description' => 'Full country name for cultural context', 'required' => true],
                ['name' => 'country_code', 'description' => '2-letter country code (e.g., "SG", "US")', 'required' => true],
                ['name' => 'valid_options', 'description' => 'JSON arrays of valid job classifications, subjects, genders, titles', 'required' => true],
            ],
            'is_active' => true,
        ]);

        if ($academicGenerate->wasRecentlyCreated) {
            AiPromptVersion::create([
                'ai_prompt_id' => $academicGenerate->id,
                'version_number' => 1,
                'default_model_id' => $academicGenerate->default_model_id,
                'system_message' => $academicGenerate->system_message,
                'user_prompt' => $academicGenerate->user_prompt,
                'variables' => $academicGenerate->variables,
                'changed_by' => 'System',
                'change_notes' => 'Initial version migrated from AcademicGeneratorService',
            ]);
        }

        // Academic Profile Completion Prompt
        $academicComplete = AiPrompt::updateOrCreate(
            ['key' => 'academic_profile_complete'],
            [
                'category_id' => $universityManagement->id,
                'name' => 'Academic Profile Completion',
                'description' => 'Complete missing fields in an existing academic profile using AI with context from existing data',
                'default_model_id' => 'anthropic/claude-3.5-sonnet',
                'usage_location' => 'Academics > Edit > Complete Profile with AI',
                'system_message' => 'You are an expert at completing academic profiles with realistic, contextually appropriate data. You understand how to maintain consistency with existing profile information while generating missing fields.',
                'user_prompt' => 'You are completing a partially filled academic profile. The profile already has some information, and you need to generate ONLY the missing/requested fields.

## EXISTING PROFILE DATA (USE AS CONSTRAINTS)

{existing_data}{university_context}

## FIELDS TO GENERATE

Generate ONLY these fields: {fields_to_generate}

## IMPORTANT CONSTRAINTS

1. The generated fields MUST be consistent with the existing profile data
2. If university is specified, align the generated fields with that university\'s context, ranking, and subject strengths
3. For subjects/specializations: Match the university\'s subject strengths and research focus areas
4. For research metrics: Align with university\'s ranking (higher-ranked universities = higher metrics)
5. If department/job title exists, ensure subjects and specializations match
6. For country: Use UPPERCASE 2-letter ISO codes only (e.g., PK=Pakistan, US=USA, GB=UK, SG=Singapore, IN=India, CN=China, etc.)
7. If generating country, use the existing country code "{country_code}" unless there\'s a strong reason to change it
8. Maintain consistency in seniority level based on existing years_in_academia or job_classification

## VALID OPTIONS (USE ONLY THESE EXACT VALUES)

**job_classifications**: {job_classifications_json}

**broad_subject_categories**: {broad_subjects_json}

**specific_subjects_by_category**: {specific_subjects_by_category_json}

**subject_sub_specializations** (grouped by subject): {subject_sub_specializations_json}

**genders**: {genders_json}

**regional_knowledge_main**: {regional_knowledge_json}

## OUTPUT FORMAT

Return ONLY a valid JSON object containing ONLY the requested fields (no markdown, no explanation).

Example if generating gender and years_in_academia:
{
  "gender": "male",
  "years_in_academia": 15
}

CRITICAL RULES:
- Only include the fields that were requested in the "FIELDS TO GENERATE" list above
- Use exact lowercase keys from the valid options lists
- For "country" field: Use UPPERCASE 2-letter ISO codes ONLY (e.g., "PK" not "Pakistan", "US" not "USA", "GB" not "United Kingdom")
- NEVER use full country names in these fields - ONLY 2-letter codes!
- For broad_subject_categories, return an ARRAY of strings like ["engineering_technology", "natural_sciences"]
- For specific_subject_1 and specific_subject_2, ensure they align with the selected broad_subject_categories
- For subject_sub_specializations, return a JSON object mapping subject codes to arrays of specializations
- For regional_knowledge_main, use ONLY these values: "all_regions", "americas", "asia", "australia_new_zealand", "europe", or "middle_east_africa" (NOT country names!)
- For regional_knowledge_sub, use appropriate sub-region codes based on the main region
- For state_province, ONLY generate if country is "US" or "CN" (leave empty otherwise)
- For boolean fields (research, teaching, contact_pref_*, optional_section_*), use true/false
- For numeric fields (years_in_academia), use numbers not strings
- For social engagement fields (social_climate_impact, social_disability_support, social_lgbt_equality, social_gender_equality, social_ethical_conduct, social_positive_impact), use integers 1-5 (Likert scale: 1=Strongly Disagree, 5=Strongly Agree)
- For education_level_focus, use valid education level codes

Generate the requested fields now:',
                'variables' => [
                    ['name' => 'existing_data', 'description' => 'Existing profile data as formatted string', 'required' => true],
                    ['name' => 'university_context', 'description' => 'University details if available (empty string if not)', 'required' => false],
                    ['name' => 'fields_to_generate', 'description' => 'Comma-separated list of field names to generate', 'required' => true],
                    ['name' => 'country_code', 'description' => '2-letter country code for reference', 'required' => true],
                    ['name' => 'job_classifications_json', 'description' => 'JSON array of valid job classifications', 'required' => true],
                    ['name' => 'broad_subjects_json', 'description' => 'JSON array of valid broad subject categories', 'required' => true],
                    ['name' => 'specific_subjects_by_category_json', 'description' => 'JSON object mapping categories to specific subjects', 'required' => true],
                    ['name' => 'subject_sub_specializations_json', 'description' => 'JSON object of subject sub-specializations grouped by subject', 'required' => true],
                    ['name' => 'genders_json', 'description' => 'JSON array of valid genders', 'required' => true],
                    ['name' => 'titles_json', 'description' => 'JSON array of valid titles', 'required' => true],
                    ['name' => 'academic_ranks_json', 'description' => 'JSON array of valid academic ranks', 'required' => true],
                    ['name' => 'regional_knowledge_json', 'description' => 'JSON array of valid regional knowledge values', 'required' => true],
                    ['name' => 'social_engagement_json', 'description' => 'JSON array of valid social engagement values', 'required' => true],
                ],
                'is_active' => true,
            ]);

        if ($academicComplete->wasRecentlyCreated) {
            AiPromptVersion::create([
                'ai_prompt_id' => $academicComplete->id,
                'version_number' => 1,
                'default_model_id' => $academicComplete->default_model_id,
                'system_message' => $academicComplete->system_message,
                'user_prompt' => $academicComplete->user_prompt,
                'variables' => $academicComplete->variables,
                'changed_by' => 'System',
                'change_notes' => 'Initial version migrated from AcademicGeneratorService::buildCompletionPrompt()',
            ]);
        }

        // Subject Suggestion Prompt (placeholder - needs actual prompt from code)
        $subjectSuggest = AiPrompt::updateOrCreate(
            ['key' => 'subject_suggest'],
            [
                'category_id' => $universityManagement->id,
            'name' => 'Subject Suggestions',
            'description' => 'AI-powered subject tag suggestions for universities based on their programs and strengths',
            'default_model_id' => null, // Auto-select
            'usage_location' => 'Universities > Edit > Subject Tags',
            'system_message' => 'You are an education expert that helps categorize universities by their academic subject strengths.',
            'user_prompt' => 'Based on the following university information, suggest relevant subject tags:

University: {university_name}
Description: {university_description}
Subject Strengths: {subject_strengths}

Return a JSON array of subject IDs that best match this university\'s focus areas. Only suggest subjects that are clearly relevant based on the provided information.',
            'variables' => [
                ['name' => 'university_name', 'description' => 'Name of the university', 'required' => true],
                ['name' => 'university_description', 'description' => 'University description', 'required' => false],
                ['name' => 'subject_strengths', 'description' => 'Known subject strengths', 'required' => false],
            ],
            'is_active' => true,
        ]);

        if ($subjectSuggest->wasRecentlyCreated) {
            AiPromptVersion::create([
                'ai_prompt_id' => $subjectSuggest->id,
                'version_number' => 1,
                'default_model_id' => $subjectSuggest->default_model_id,
                'system_message' => $subjectSuggest->system_message,
                'user_prompt' => $subjectSuggest->user_prompt,
                'variables' => $subjectSuggest->variables,
                'changed_by' => 'System',
                'change_notes' => 'Initial version',
            ]);
        }

        // University Import AI Prompt (placeholder)
        $universityImport = AiPrompt::updateOrCreate(
            ['key' => 'university_import_ai'],
            [
                'category_id' => $importTools->id,
            'name' => 'AI University Import',
            'description' => 'Generate multiple universities using AI based on criteria',
            'default_model_id' => 'perplexity/sonar-pro',
            'usage_location' => 'Universities > Import > AI Generate',
            'system_message' => 'You are a research assistant that searches the internet for verified university information. Always search online and never make up information.',
            'user_prompt' => 'Search online for universities matching the following criteria:

Criteria: {criteria}

Return a JSON array of universities with the following fields for each:
- name
- country
- city
- website_url
- type
- description

Only include real, verified universities that you can find online. Do not make up or hallucinate universities.',
            'variables' => [
                ['name' => 'criteria', 'description' => 'Search criteria (e.g., "top 50 universities in Asia")', 'required' => true],
            ],
            'is_active' => true,
        ]);

        if ($universityImport->wasRecentlyCreated) {
            AiPromptVersion::create([
                'ai_prompt_id' => $universityImport->id,
                'version_number' => 1,
                'default_model_id' => $universityImport->default_model_id,
                'system_message' => $universityImport->system_message,
                'user_prompt' => $universityImport->user_prompt,
                'variables' => $universityImport->variables,
                'changed_by' => 'System',
                'change_notes' => 'Initial version',
            ]);
        }

        $this->command->info('AI prompts seeded successfully!');
        $this->command->info("- {$universityManagement->prompts()->count()} prompts in University Management");
        $this->command->info("- {$importTools->prompts()->count()} prompts in Import Tools");
        $this->command->info("- {$surveyTools->prompts()->count()} prompts in Survey Tools");
        $this->command->info('');
        $this->command->info('Prompts created:');
        $this->command->info('  ✓ university_lookup - University information search');
        $this->command->info('  ✓ academic_profile_generate - Academic profile generation');
        $this->command->info('  ✓ academic_profile_complete - Academic profile completion');
        $this->command->info('  ✓ subject_suggest - Subject tag suggestions');
        $this->command->info('  ✓ university_import_ai - AI university import');
    }
}
