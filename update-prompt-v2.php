<?php
/**
 * Run this script to update the database prompt:
 * php update-prompt-v2.php
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$prompt = \App\Models\AiPrompt::where('key', 'academic_profile_generate')->first();

if (!$prompt) {
    echo "Error: Prompt not found!\n";
    exit(1);
}

$prompt->user_prompt = 'Generate a realistic academic profile for a faculty member at the following university.

## University Context
{university_context}

## Subject Specialization (PRE-DETERMINED - DO NOT CHANGE)
{subject_context}

### Seniority Level: {seniority_level}
{seniority_details}
{qs_optimization_guidance}

## CRITICAL Rules for Realistic Profile

1. **Name**: Generate a culturally appropriate name for someone from {country_name}. The name should sound authentic and natural for this country/culture.

2. **Gender**: Choose based on realistic patterns for the academic field. Consider:
   - STEM fields (engineering, physics, computer science): historically more male, but increasing female representation
   - Healthcare/Nursing: historically more female
   - Business/Finance: relatively balanced
   - Social Sciences/Education: slightly more female

3. **Department**: MUST be consistent with the pre-determined subjects above. Examples:
   - For accounting/finance subjects -> "School of Business", "Department of Accounting and Finance"
   - For computer science -> "School of Computing", "Department of Computer Science"
   - For medicine -> "Faculty of Medicine", "Department of Clinical Sciences"

4. **Job Title**: MUST match both the department AND job_classification. Examples:
   - professor + accounting -> "Professor of Accounting"
   - head_of_department + business -> "Head of Department, Business School"

5. **Education Level Focus**: Choose based on what level this academic typically teaches/supervises.

## Valid Options (USE ONLY THESE EXACT VALUES)

{valid_options}

**education_level_focus options**: ["bachelors", "masters", "doctorate", "postgraduate"]

## Output Format

Return ONLY a valid JSON object with these exact fields (no markdown, no explanation):

{
  "gender": "string (male, female, other, prefer_not_to_say - choose based on field patterns)",
  "department": "string (MUST match the pre-determined subjects)",
  "job_title": "string (MUST match department and job_classification)",
  "job_classification": "string (from job_classifications list - PREFER senior roles)",
  "years_in_academia": number (12-25 for QS optimization),
  "education_level_focus": "string (bachelors, masters, doctorate, or postgraduate)"
}

CRITICAL RULES:
- gender should reflect realistic patterns for the academic field
- department MUST be appropriate for the pre-determined subjects
- job_title MUST be consistent with department AND job_classification
- For QS optimization: PRIORITIZE senior job_classification and 12+ years experience

Generate the profile now:';

$prompt->save();
$prompt->clearCache();

echo "SUCCESS: Prompt updated!\n";
echo "Changes: Subjects are now INPUT, AI generates consistent dept/job_title/education_level_focus\n";
