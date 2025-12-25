# QS Employer Survey Field Mapping Analysis

This document maps the QS Global Employer Survey fields to the SS_Data system fields.
It identifies gaps and changes needed to ensure the system can fully support employer survey data.

---

## 🔬 LIVE TESTING VERIFICATION STATUS (December 2025)

All documented pages of the QS Employer Survey have been tested through live browser interaction.

| Page | Title | Verified | Key Findings |
|------|-------|----------|--------------|
| 1 | Demographics | ✅ VERIFIED | 6 fields including LinkedIn, company website |
| 2 | Role Selection | ✅ VERIFIED | 7 role categories |
| 3 | Profile Details | ✅ VERIFIED | Location, Gender, Education, Institution |
| 4 | Education Timing | ✅ VERIFIED | Conditional based on education level |
| 5 | Main Industry | ✅ VERIFIED | 27 industry categories |
| 6+ | Company Details | ⏳ PENDING | Need further testing |
| 7+ | University Nominations | ⏳ PENDING | CRITICAL voting section |
| 8+ | Skills Assessment | ⏳ PENDING | Skills development questions |

### 🆕 Key Discoveries from Live Testing

1. **Platform:** Uses Qualtrics (different from Academic Survey)
2. **17 Languages:** Multi-language support built into Qualtrics
3. **Conditional Logic:** Education timing question only appears for Masters/Doctoral
4. **Verification Fields:** LinkedIn and Website for employer verification
5. **Industry-Focused:** 27 industries vs. 5 academic subject categories

---

## Page 1: Demographics

### Fields Analysis

| # | QS Survey Field | QS Survey Options/Notes | SS_Data Field | Status | Action Needed |
|---|----------------|------------------------|---------------|--------|---------------|
| 1 | First Name | Free text | `first_name` | ❌ NEW | Create Employer model |
| 2 | Last Name | Free text | `last_name` | ❌ NEW | Create Employer model |
| 3 | Company/Organisation | Free text | `company_name` | ❌ NEW | Create Employer model |
| 4 | Email Address | Free text (professional) | `email` | ❌ NEW | Create Employer model |
| 5 | LinkedIn profile | Free text (URL) | `linkedin_profile` | ❌ NEW | Create Employer model |
| 6 | Organisation Website | Free text (URL) | `company_website` | ❌ NEW | Create Employer model |

### Page 1 Notes

- **Privacy Statement:** "Personal information will not be shared with third parties"
- **Email Hint:** "Please provide a valid professional email address for verification purposes"
- **LinkedIn/Website:** Optional but useful for verification
- No required field markers visible but likely First Name, Last Name, Company, Email are required

### Page 1 Summary
- **Total Fields:** 6
- **New Fields Needed:** 6 (all new in Employer model)
- **Required Fields:** At least 4 (First Name, Last Name, Company, Email)

---

## Page 2: Role Selection

### Fields Analysis

| # | QS Survey Field | QS Survey Options | SS_Data Field | Status | Action Needed |
|---|----------------|-------------------|---------------|--------|---------------|
| 1 | Role Category | Single selection, 7 options | `role_category` | ❌ NEW | Create enum field |

### Role Category Options

| # | Option | Suggested SS_Data Key |
|---|--------|----------------------|
| 1 | C-level (eg. CEO, CFO, CTO, COO, etc) | `c_level` |
| 2 | Director | `director` |
| 3 | Human Resources / Recruitment | `hr_recruitment` |
| 4 | Manager | `manager` |
| 5 | Consultant / Advisor | `consultant_advisor` |
| 6 | Analyst / Specialist | `analyst_specialist` |
| 7 | Administrator / Coordinator | `administrator_coordinator` |

### Role Weighting Considerations

**Similar to Academic Survey job classifications, role category may affect vote weight:**

| Weight Level | Roles |
|--------------|-------|
| **Highest** | C-level, Director |
| **High** | Manager, HR/Recruitment |
| **Medium** | Consultant/Advisor, Analyst/Specialist |
| **Standard** | Administrator/Coordinator |

### Page 2 Summary
- **Total Fields:** 1
- **Selection Type:** Single selection (radio buttons)
- **Action Needed:** Add `role_category` enum to Employer model

---

## Page 3: Profile Details

### Fields Analysis

| # | QS Survey Field | QS Survey Options/Notes | SS_Data Field | Status | Action Needed |
|---|----------------|------------------------|---------------|--------|---------------|
| 1 | Location | Country dropdown (Required) | `country_territory` | ❌ NEW | Create field, use country code |
| 2 | Gender | Female, Male, Other, Prefer not to say | `gender` | ❌ NEW | Create enum field |
| 3 | Highest Educational Attainment | 6 options | `highest_education` | ❌ NEW | Create enum field |
| 4 | Institution graduated from | Autocomplete (Optional) | `graduation_institution` | ❌ NEW | Create field |

### 3.1 Location (Required)

**Purpose:** Determines the employer's country of expertise for domestic/international vote weighting.

**QS Survey Statement:** "Please select the country/territory you are most familiar with in terms of Higher Education"

**Full Country List Available:** All countries/territories (200+)

**SS_Data Implementation:**
- Store as 2-letter country code (ISO 3166-1 alpha-2)
- Can reference existing country list from Academic model

### 3.2 Gender Options

| # | QS Option | Suggested Key |
|---|----------|---------------|
| 1 | Female | `female` |
| 2 | Male | `male` |
| 3 | Other | `other` |
| 4 | Prefer not to say | `prefer_not_to_say` |

**Note:** "Answers to this question are for additional demographic information purpose and will be published in aggregate form only."

### 3.3 Highest Educational Attainment Options

| # | QS Option | Suggested Key | Notes |
|---|----------|---------------|-------|
| 1 | Secondary | `secondary` | High school equivalent |
| 2 | Undergraduate degree | `undergraduate` | Bachelor's degree |
| 3 | Masters degree | `masters` | Triggers conditional question |
| 4 | Doctoral degree | `doctoral` | Triggers conditional question |
| 5 | Other | `other` | With text field |
| 6 | None | `none` | No formal higher education |

### 3.4 Institution from which you most recently graduated

**Type:** Autocomplete text field with university search
**Required:** No ("Please skip this question in case you have not completed a degree course")
**Purpose:** Can be used for verification and analysis

### Page 3 Summary
- **Total Fields:** 4
- **Required Fields:** Location only
- **Conditional Logic:** Education selection affects Page 4

---

## Page 4: Education Timing (Conditional)

### Trigger Condition

This page ONLY appears when one of these education levels is selected:
- Masters degree
- Doctoral degree

### Fields Analysis

| # | QS Survey Field | QS Survey Options | SS_Data Field | Status |
|---|----------------|-------------------|---------------|--------|
| 1 | Graduation Timing | 6 time ranges | `graduation_timing` | ❌ NEW |

### Graduation Timing Options

**Question:** "How long ago did you finish your last [Selected Degree] course?"

| # | QS Option | Suggested Key |
|---|----------|---------------|
| 1 | Less than 1 year | `less_1_year` |
| 2 | Between 1 and 5 years | `between_1_5_years` |
| 3 | Between 6 and 10 years | `between_6_10_years` |
| 4 | Between 11 and 15 years | `between_11_15_years` |
| 5 | Between 16 and 20 years | `between_16_20_years` |
| 6 | More than 20 years | `more_20_years` |

### Page 4 Summary
- **Type:** Conditional page
- **Trigger:** Masters or Doctoral degree selected
- **Total Fields:** 1
- **Action Needed:** Add `graduation_timing` enum to Employer model

---

## Page 5: Main Industry

### Fields Analysis

| # | QS Survey Field | QS Survey Options | SS_Data Field | Status |
|---|----------------|-------------------|---------------|--------|
| 1 | Main Industry | Dropdown, 27 options | `main_industry` | ❌ NEW |

### Industry Options (Complete List - 27 Categories)

| # | QS Option | Suggested Key |
|---|----------|---------------|
| 1 | Agriculture / Fishing / Forestry | `agriculture_fishing_forestry` |
| 2 | Construction / Real Estate | `construction_real_estate` |
| 3 | Consulting / Professional Services | `consulting_professional_services` |
| 4 | Consumer Goods | `consumer_goods` |
| 5 | Defence / Security / Rescue | `defence_security_rescue` |
| 6 | Education | `education` |
| 7 | Engineering | `engineering` |
| 8 | Entertainment / Leisure | `entertainment_leisure` |
| 9 | Finance / Banking | `finance_banking` |
| 10 | Government / Public sector | `government_public_sector` |
| 11 | Health / Medical | `health_medical` |
| 12 | Hospitality / Travel / Tourism | `hospitality_travel_tourism` |
| 13 | HR / Recruitment / Training | `hr_recruitment_training` |
| 14 | Law | `law` |
| 15 | Logistics / Transportation | `logistics_transportation` |
| 16 | Manufacturing | `manufacturing` |
| 17 | Media / Advertising | `media_advertising` |
| 18 | Metals / Mining | `metals_mining` |
| 19 | Non-profit / Charity | `nonprofit_charity` |
| 20 | Oil & Gas | `oil_gas` |
| 21 | Pharma / Biotech | `pharma_biotech` |
| 22 | R&D / Science | `rd_science` |
| 23 | Renewable energy | `renewable_energy` |
| 24 | Retail / Wholesale | `retail_wholesale` |
| 25 | Technology | `technology` |
| 26 | Telecom | `telecom` |
| 27 | Utilities | `utilities` |

### Page 5 Summary
- **Total Fields:** 1
- **Selection Type:** Single dropdown selection
- **Required:** Yes (validation error shown if not selected)
- **Action Needed:** Add `main_industry` enum to Employer model

---

## Pages 6+: Expected Fields (To Be Documented)

### Page 6: Company Details (Expected)

| # | Expected Field | Type | Notes |
|---|---------------|------|-------|
| 1 | Company Size | Dropdown | Number of employees |
| 2 | Company Revenue | Dropdown | Optional revenue range |
| 3 | Company Type | Radio/Dropdown | Private/Public/NGO/Government |

### Page 7: Recruitment Regions (Expected)

| # | Expected Field | Type | Notes |
|---|---------------|------|-------|
| 1 | Recruitment Countries | Multi-select | Countries where company recruits |
| 2 | Recruitment Regions | Multi-select | Broader regional preferences |

### Page 8: University Nominations (CRITICAL)

**This is the core voting section that affects rankings.**

| # | Expected Field | Type | Notes |
|---|---------------|------|-------|
| 1 | Best Graduate Universities | Multi-select (up to 10) | University autocomplete/search |

**Expected Question:** "From which universities do you recruit the best graduates?"

**Expected Limit:** Up to 10 institutions (per QS methodology)

**Comparison with Academic Survey:**
- Academic: 10 domestic + 30 international = 40 total
- Employer: Up to 10 total (no domestic/international split)

### Page 9: Skills Assessment (Expected)

Based on survey introduction: "Special section dedicated to skills development"

| # | Expected Field | Type | Notes |
|---|---------------|------|-------|
| 1 | Skills Rating | Matrix/Rating | Rate importance of various skills |
| 2 | Skills Gap Assessment | Matrix/Rating | Rate skills gaps in graduates |
| 3 | Open Comments | Text area | Additional feedback |

---

## Summary of All Changes Needed

### 1. New Employer Model (REQUIRED)

Create `app/Models/Employer.php` with fields:

```php
protected $fillable = [
    // Demographics
    'first_name',
    'last_name',
    'company_name',
    'email',
    'linkedin_profile',
    'company_website',
    
    // Role
    'role_category',
    
    // Profile Details
    'country_territory',
    'gender',
    'highest_education',
    'graduation_institution',
    'graduation_timing',
    
    // Industry
    'main_industry',
    
    // Company Details (TBD)
    'company_size',
    'company_type',
    'recruitment_regions', // JSON
    
    // System
    'status',
    'source_recruitment_method',
];
```

### 2. New Migration (REQUIRED)

Create migration for `employers` table with all documented fields.

### 3. New Configuration File (REQUIRED)

Create `config/employer_options.php`:

```php
return [
    'role_categories' => [
        'c_level' => 'C-level (CEO, CFO, CTO, COO, etc)',
        'director' => 'Director',
        'hr_recruitment' => 'Human Resources / Recruitment',
        'manager' => 'Manager',
        'consultant_advisor' => 'Consultant / Advisor',
        'analyst_specialist' => 'Analyst / Specialist',
        'administrator_coordinator' => 'Administrator / Coordinator',
    ],
    
    'education_levels' => [
        'secondary' => 'Secondary',
        'undergraduate' => 'Undergraduate degree',
        'masters' => 'Masters degree',
        'doctoral' => 'Doctoral degree',
        'other' => 'Other',
        'none' => 'None',
    ],
    
    'graduation_timing' => [
        'less_1_year' => 'Less than 1 year',
        'between_1_5_years' => 'Between 1 and 5 years',
        'between_6_10_years' => 'Between 6 and 10 years',
        'between_11_15_years' => 'Between 11 and 15 years',
        'between_16_20_years' => 'Between 16 and 20 years',
        'more_20_years' => 'More than 20 years',
    ],
    
    'industries' => [
        'agriculture_fishing_forestry' => 'Agriculture / Fishing / Forestry',
        'construction_real_estate' => 'Construction / Real Estate',
        // ... all 27 industries
    ],
    
    'genders' => [
        'female' => 'Female',
        'male' => 'Male',
        'other' => 'Other',
        'prefer_not_to_say' => 'Prefer not to say',
    ],
];
```

### 4. QsSurveyParticipation Updates (REQUIRED)

Update to support polymorphic `participant` relationship:
- Academic (existing)
- Employer (new)

### 5. Employer Survey Wizard (REQUIRED)

New Blade templates for employer survey wizard:
- `resources/views/qs-surveys/employer/page1-demographics.blade.php`
- `resources/views/qs-surveys/employer/page2-role.blade.php`
- `resources/views/qs-surveys/employer/page3-profile.blade.php`
- `resources/views/qs-surveys/employer/page4-education-timing.blade.php`
- `resources/views/qs-surveys/employer/page5-industry.blade.php`
- etc.

---

## Decisions Needed Before Implementation

| Decision | Options | Recommendation |
|----------|---------|----------------|
| Employer Model Location | Separate model vs. extend existing | Separate `Employer` model |
| Survey Wizard | Shared wizard vs. separate | Separate employer wizard |
| Vote Storage | Same table vs. separate | Same `survey_university_votes` with type flag |
| Industry → Subject Mapping | Map industries to academic subjects | Optional - for analytics only |

---

*Document last updated: December 19, 2025*
*QS Survey Version: Global Employer Survey (Qualtrics Platform)*
*Testing Method: Live browser interaction via Playwright MCP*
*Pages 1-5 verified through actual survey navigation*
