# QS Employer Survey Gap Analysis

**Document Created:** December 25, 2025  
**Last Updated:** December 25, 2025  
**Purpose:** Compare the actual QS Employer Survey (27 pages) against the current system's Employer/EmployerContact data models and employer survey wizard (10 pages)

---

## Executive Summary

The current system captures most data needed for the QS Employer Survey, but there are significant gaps in:
- Option values alignment (organization sizes, hiring levels, regions)
- Missing survey-specific fields (university votes, skills ratings, satisfaction data)
- Wizard structure differences (10 pages vs 26 pages, missing conditional flows)

---

## Table of Contents

1. [Data Model Analysis](#part-1-data-model-analysis)
2. [Critical Data Gaps](#part-2-critical-data-gaps)
3. [Option Value Mismatches](#part-3-option-value-mismatches)
4. [Wizard Structure Comparison](#part-4-wizard-structure-comparison)
5. [Recommendations](#part-5-recommendations)

---

## Part 1: Data Model Analysis

### Employer Model

**File:** `app/Models/Employer.php`

**Current Fields:**
| Field | Type | Purpose |
|-------|------|---------|
| `name` | string | Company/Organisation name |
| `website_url` | string | Organisation website |
| `organization_size` | string | Size category |
| `main_industry` | string | Primary industry sector |
| `country` | string | Company country |
| `notes` | text | Internal notes |
| `status` | string | active/inactive |

**Assessment:** ✅ Adequate for company-level data. Organization size and industry are correctly placed at employer level.

---

### EmployerContact Model

**File:** `app/Models/EmployerContact.php`

**Current Fields:**

#### Personal Information
| Field | Type | QS Survey Page |
|-------|------|----------------|
| `given_name` | string | Page 1 |
| `family_name` | string | Page 1 |
| `email` | string | Page 1 |
| `linkedin_url` | string | Page 1 |
| `role_category` | string | Page 2 ✅ |
| `country` | string | Page 3 |
| `state_province` | string | Page 3 (conditional) |
| `gender` | string | Page 3 |

#### Education
| Field | Type | QS Survey Page |
|-------|------|----------------|
| `highest_education` | string | Page 3 |
| `graduated_from_university_id` | integer | Page 3 |
| `masters_graduation_timing` | string | Page 4 |

#### Hiring Experience
| Field | Type | QS Survey Page |
|-------|------|----------------|
| `manages_staff` | boolean | Page 3 |
| `hiring_decision_levels` | array | Page 7 |
| `recruitment_regions` | array | Page 8 |
| `graduate_business_programs` | array | Pages 9-10 |

#### Disciplines & Functions
| Field | Type | QS Survey Page |
|-------|------|----------------|
| `preferred_disciplines` | array | Page 12 |
| `engineering_specializations` | array | Page 12 |
| `performing_arts_fields` | array | Page 12 |
| `art_design_fields` | array | Page 12 |
| `computer_science_specializations` | array | Page 12 |
| `business_admin_fields` | array | Page 12 |
| `hiring_functions` | array | Page 13 |

#### Other
| Field | Type | QS Survey Page |
|-------|------|----------------|
| `occupational_categories` | array | Page 21 |
| `values_international_experience` | boolean | Page 20 |
| `contact_preferences` | array | Page 26 |

---

## Part 2: Critical Data Gaps

### Missing Fields in EmployerContact

These fields are required for complete QS Employer Survey data capture but do not exist in the current model:

| Field | Type | QS Survey Page | Purpose | Status |
|-------|------|----------------|---------|--------|
| ~~`role_category`~~ | ~~string~~ | ~~Page 2~~ | ~~Category that best reflects respondent's role~~ | ✅ IMPLEMENTED |
| `primary_recruitment_university_id` | integer | Page 18 | University most actively recruited from | ⬜ Pending |
| `skills_importance_ratings` | JSON | Page 16 | 19 skills rated (Not important / Important / Very important) |
| `domestic_university_votes` | array | Page 8 | Up to 10 domestic university IDs |
| `international_university_votes` | array | Page 8 | Up to 30 international university IDs |
| `business_school_votes` | array | Pages 14-15 | Up to 10 global business school names |
| `regional_business_school_votes` | JSON | Page 15 | Business schools organized by region |
| `skills_satisfaction_domestic` | JSON | Page 17 | Satisfaction ratings for domestic universities |
| `skills_satisfaction_primary` | JSON | Page 19 | Satisfaction ratings for primary recruitment university |
| `occupation_skills_selected` | array | Page 22 | Skills for selected occupational categories |
| `occupation_skills_satisfaction` | JSON | Pages 23-25 | Satisfaction ratings for occupation-specific skills |
| `online_mba_programs_text` | text | Page 14 | Free text: "Which Online MBA programs would your company recruit from?" |
| `executive_mba_programs_text` | text | Page 14 | Free text: "Which Executive MBA programs would your company recruit from or sponsor?" |

### Skills to be Rated (Page 16)

The QS Survey requires rating these 19 skills:

1. Active learning
2. Ability to work in a team
3. Analytical / quantitative skills
4. Business Management
5. Communication
6. Creativity
7. Critical thinking
8. Depth of knowledge in subject
9. Emotional Intelligence
10. Entrepreneurship
11. Ethics & Social Responsibility
12. Interpersonal skills
13. Language skills
14. Leadership
15. Negotiating skills & Sales
16. Organizational skills
17. Problem-solving
18. Resilience & Flexibility
19. Sustainability mindset

### Skills for Satisfaction Ratings (Pages 17, 19)

**Important:** The satisfaction ratings only use 3 skills (not all 19):
- Interpersonal skills
- Problem-solving
- Resilience & Flexibility

Rating scale: Not satisfied / Satisfied / Very satisfied

### Regional Business Schools (Page 15)

The QS Survey asks for up to 3 business schools per region. There are **13 regions** (different from recruitment regions):
1. Canada
2. USA - East
3. USA - Midwest
4. USA - South
5. USA - West
6. Latin America
7. Europe - Northern
8. Europe - Western
9. Europe - UK & Ireland
10. Europe - Southern
11. Europe - Central & Eastern
12. Middle East & Africa
13. Asia, Australia & New Zealand

This requires a `regional_business_school_votes` JSON field structured by region.

### Occupation-Specific Skills (Page 22)

Skills shown on Page 21 are **dynamic** based on the occupational category selected. For example, "Account Manager" shows:
- Account Management
- Accounting
- Business Acumen
- Business Development
- CRM Software
- Customer Service
- Finance
- Marketing
- Microsoft Excel
- Microsoft Office
- Microsoft PowerPoint
- Microsoft Word
- Negotiation
- Sales
- Salesforce

**This means we need a mapping of occupation → skills, or capture the selected skills dynamically.**

---

## Part 3: Option Value Mismatches

### 3.0 Role Categories ✅ IMPLEMENTED

**QS Survey Page:** 2  
**Current System:** Field added and fully integrated

This field was discovered during visual inspection of the actual QS survey and has been implemented.

**Implementation Details:**
- Database table: `role_categories` (created via migration 2025_12_25_100005)
- Model: `App\Models\RoleCategory` with `OptionModel` trait
- EmployerContact field: `role_category` (string, added via migration 2025_12_25_100004)
- Dropdown management: Integrated in Settings > Dropdown Data
- Survey wizard: Added to Employer Page 1

**Options (from database):**
- C-level (eg. CEO, CFO, CTO, COO, etc)
- Director
- Human Resources / Recruitment
- Manager
- Consultant / Advisor
- Analyst / Specialist
- Administrator / Coordinator

**Status:** ✅ Complete - All components implemented:
- [x] Database migration for role_categories table
- [x] RoleCategory model
- [x] EmployerContact field (role_category)
- [x] Config options (employer_options.php)
- [x] Dropdown data management integration
- [x] Survey wizard integration (Page 1)

**Previous Recommended Fix (now implemented):**

1. Database field added:
```php
// Migration 2025_12_25_100004
$table->string('role_category')->nullable();
```

2. Added to config/employer_options.php:
```php
'role_categories' => [
    'c_level' => 'C-level (eg. CEO, CFO, CTO, COO, etc)',
    'director' => 'Director',
    'hr_recruitment' => 'Human Resources / Recruitment',
    'manager' => 'Manager',
    'consultant_advisor' => 'Consultant / Advisor',
    'analyst_specialist' => 'Analyst / Specialist',
    'administrator_coordinator' => 'Administrator / Coordinator',
],
```

---

### 3.1 Education Levels (NEWLY IDENTIFIED)

**File:** `config/employer_options.php` (lines 132-139)

| Your System | QS Survey |
|-------------|-----------|
| `secondary` → Secondary education | Secondary |
| `bachelors` → Bachelor's degree | Undergraduate degree |
| `masters` → Master's degree | Masters degree |
| `mba` → MBA | — (NOT IN QS) |
| `doctorate` → Doctorate | Doctoral degree |
| `professional` → Professional qualification | — (NOT IN QS) |
| — | Other (MISSING) |
| — | None (MISSING) |

**Impact:** ⚠️ HIGH - Different terminology and missing options.

**Recommended Fix:**
```php
'education_levels' => [
    'secondary' => 'Secondary',
    'undergraduate' => 'Undergraduate degree',
    'masters' => 'Masters degree',
    'doctoral' => 'Doctoral degree',
    'other' => 'Other',
    'none' => 'None',
],
```

---

### 3.2 Masters Graduation Timing (NEWLY IDENTIFIED)

**File:** `config/employer_options.php` (lines 146-153)

| Your System | QS Survey |
|-------------|-----------|
| `within_2_years` → Within the last 2 years | Less than 1 year |
| — | Between 1 and 5 years (MISSING) |
| `3_5_years` → 3-5 years ago | — (different range) |
| `6_10_years` → 6-10 years ago | Between 6 and 10 years |
| `11_15_years` → 11-15 years ago | Between 11 and 15 years |
| — | Between 16 and 20 years (MISSING) |
| `more_than_15_years` → More than 15 years ago | More than 20 years |
| `did_not_complete` → Did not complete a Masters | — (NOT IN QS) |

**Impact:** ⚠️ HIGH - Time ranges don't match QS survey options.

**Recommended Fix:**
```php
'masters_graduation_timing' => [
    'less_than_1_year' => 'Less than 1 year',
    '1_to_5_years' => 'Between 1 and 5 years',
    '6_to_10_years' => 'Between 6 and 10 years',
    '11_to_15_years' => 'Between 11 and 15 years',
    '16_to_20_years' => 'Between 16 and 20 years',
    'more_than_20_years' => 'More than 20 years',
],
```

---

### 3.3 Organization Sizes

**File:** `config/employer_options.php` (lines 9-16)

| Your System | QS Survey |
|-------------|-----------|
| `micro` → Fewer than 10 employees | Micro business (1-9 employees) |
| `small` → 10-49 employees | Small business (10-99 employees) |
| `medium` → 50-249 employees | Medium sized business (100-499 employees) |
| `large` → 250-999 employees | Mid-Large sized business (500-999 employees) |
| `enterprise` → 1,000-9,999 employees | Enterprise business (1000-2499 employees) |
| `global` → 10,000+ employees | Large Enterprise (more than 2500 employees) |

**Impact:** ⚠️ HIGH - Size ranges do not align. Survey responses may be inaccurate.

**Recommended Fix:**
```php
'sizes' => [
    'micro' => 'Micro business (1-9 employees)',
    'small' => 'Small business (10-99 employees)',
    'medium' => 'Medium sized business (100-499 employees)',
    'mid_large' => 'Mid-Large sized business (500-999 employees)',
    'enterprise' => 'Enterprise business (1000-2499 employees)',
    'large_enterprise' => 'Large Enterprise (more than 2500 employees)',
],
```

---

### 3.4 Hiring Decision Levels

**File:** `config/employer_options.php` (lines 58-64)

| Your System | QS Survey |
|-------------|-----------|
| `entry` → Entry level / Graduate level | First Degree / Undergraduate graduates |
| `experienced` → Experienced non-management hire | Masters graduates (non-business) |
| `management` → Management level | Masters graduates (graduate business school, including MBA) |
| `senior_executive` → Senior Executive level | Doctoral Degree graduates (PhD, DBA) |
| `board` → Board level | I am not involved in any hiring decision |

**Impact:** ⚠️ CRITICAL - Conceptually different categorization. QS categorizes by **education level of candidates**, your system categorizes by **seniority of position**.

**Recommended Fix:**
```php
'hiring_decision_levels' => [
    'undergraduate' => 'First Degree / Undergraduate graduates',
    'masters_non_business' => 'Masters graduates (non-business)',
    'masters_business' => 'Masters graduates (graduate business school, including MBA)',
    'doctoral' => 'Doctoral Degree graduates (PhD, DBA)',
    'not_involved' => 'I am not involved in any hiring decision',
],
```

---

### 3.5 Recruitment Regions

**File:** `config/employer_options.php` (lines 71-79)

| Your System | QS Survey |
|-------------|-----------|
| `africa` → Africa | — |
| `asia` → Asia | — |
| `australia_pacific` → Australia and the Pacific | — |
| `europe` → Europe | — |
| `latin_america` → Latin America | Latin America & Caribbean |
| `middle_east` → Middle East | — |
| `north_america` → North America | US & Canada |
| — | All Regions (MISSING) |

**QS Survey Regions:**
- US & Canada
- Western & Northern Europe
- Middle East & Africa (combined)
- Latin America & Caribbean
- Central & Eastern Europe
- Asia, Australia & New Zealand (combined)
- All Regions

**Impact:** ⚠️ HIGH - Regional groupings differ significantly. Cannot map 1:1.

**Recommended Fix:**
```php
'recruitment_regions' => [
    'us_canada' => 'US & Canada',
    'western_northern_europe' => 'Western & Northern Europe',
    'middle_east_africa' => 'Middle East & Africa',
    'latin_america_caribbean' => 'Latin America & Caribbean',
    'central_eastern_europe' => 'Central & Eastern Europe',
    'asia_australia_nz' => 'Asia, Australia & New Zealand',
    'all_regions' => 'All Regions',
],
```

---

### 3.6 Gender Options

**File:** `config/employer_options.php` (lines 231-236)

| Your System | QS Survey |
|-------------|-----------|
| `male` → Male | Male |
| `female` → Female | Female |
| `non_binary` → Non-binary | Other |
| `prefer_not_to_say` → Prefer not to say | Prefer not to say |

**Impact:** ⚠️ LOW - Minor difference. "Non-binary" vs "Other"

**Recommended Fix:**
```php
'genders' => [
    'female' => 'Female',
    'male' => 'Male',
    'other' => 'Other',
    'prefer_not_to_say' => 'Prefer not to say',
],
```

---

### 3.7 Industries

**File:** `config/employer_options.php` (lines 23-51)

Your system has 27 industries, QS survey has 27. There are significant differences:

**Missing from our system (in QS but not in ours):**
- Defence / Security / Rescue
- HR / Recruitment / Training
- Metals / Mining
- R&D / Science
- Renewable energy

**In our system but NOT in QS:**
- Accounting (separate category)
- Automotive (separate category)
- Chemicals (separate category)
- Electronics / Electrical Equipment (separate category)
- Insurance (separate category)

**QS Survey Industries (27):**
1. Agriculture / Fishing / Forestry
2. Construction / Real Estate
3. Consulting / Professional Services
4. Consumer Goods
5. Defence / Security / Rescue
6. Education
7. Engineering
8. Entertainment / Leisure
9. Finance / Banking
10. Government / Public sector
11. Health / Medical
12. Hospitality / Travel / Tourism
13. HR / Recruitment / Training
14. Law
15. Logistics / Transportation
16. Manufacturing
17. Media / Advertising
18. Metals / Mining
19. Non-profit / Charity
20. Oil & Gas
21. Pharma / Biotech
22. R&D / Science
23. Renewable energy
24. Retail / Wholesale
25. Technology
26. Telecoms
27. Utilities

**Impact:** ⚠️ HIGH - Industry lists don't match. Survey data may not map correctly.

---

### 3.8 Hiring Functions (NEWLY IDENTIFIED - CRITICAL)

**File:** `config/employer_options.php` (lines 108-125)

**This is a complete mismatch!** The QS survey and your system have entirely different function lists.

**QS Survey Functions (Page 12):**
- Consultancy
- Operations
- Customer Service
- Procurement
- Finance
- Public Relations
- Human Resources
- Quality Assurance
- Information Technology
- Research and Development
- Legal
- Sales
- Management
- Supply Chain
- Marketing
- None

**Your System Functions:**
- Consulting
- Corporate Strategy
- Engineering and Technical
- Entrepreneurship
- Finance / Accounting
- General Management
- Human Resources
- Information Technology
- Investment Banking
- Investment Management
- Marketing / Sales
- Operations / Logistics / Supply Chain
- Private Equity / Venture Capital
- Product Management
- Research and Development
- Other

**Missing from your system:**
- Customer Service
- Procurement
- Public Relations
- Quality Assurance
- Legal
- Sales (standalone)
- Supply Chain (standalone)
- None

**In your system but NOT in QS:**
- Corporate Strategy
- Engineering and Technical
- Entrepreneurship
- Investment Banking
- Investment Management
- Private Equity / Venture Capital
- Product Management
- Other

**Impact:** ⚠️ CRITICAL - Complete mismatch requires full replacement.

**Recommended Fix:**
```php
'hiring_functions' => [
    'consultancy' => 'Consultancy',
    'operations' => 'Operations',
    'customer_service' => 'Customer Service',
    'procurement' => 'Procurement',
    'finance' => 'Finance',
    'public_relations' => 'Public Relations',
    'human_resources' => 'Human Resources',
    'quality_assurance' => 'Quality Assurance',
    'information_technology' => 'Information Technology',
    'research_development' => 'Research and Development',
    'legal' => 'Legal',
    'sales' => 'Sales',
    'management' => 'Management',
    'supply_chain' => 'Supply Chain',
    'marketing' => 'Marketing',
    'none' => 'None',
],
```

---

### 3.9 Graduate Business Programs

**File:** `config/employer_options.php` (lines 86-101)

| Your System | QS Survey |
|-------------|-----------|
| MBA - Full Time | MBA |
| MBA - Part Time | — |
| Executive MBA | Executive MBA |
| Online MBA | Online MBA |
| Masters in Management | Masters in Management / International Management |
| Masters in Finance | Masters in Finance |
| Masters in Marketing | Masters in Marketing |
| Masters in Accounting | Masters of Accountancy |
| Masters in Business Analytics | Masters in Business Analytics |
| Masters in Supply Chain Management | Masters in Supply Chain Management |
| Masters in International Business | — |
| Masters in Human Resource Management | Masters in Human Resources Management |
| Masters in Entrepreneurship | Masters in Innovation / Entrepreneurship |
| Other Business Masters | Other |
| — | Masters in Healthcare (MISSING) |
| — | Masters in Sustainability (MISSING) |

**Impact:** ⚠️ MEDIUM - Missing programs, slight naming differences.

---

### 3.10 Occupational Categories (CRITICAL)

**File:** `config/employer_options.php` (lines 160-201)

**This is a COMPLETE mismatch!** Your system has 40 generic industry-based categories. The QS survey (Page 20) has 41 **specific job roles/titles**.

**Your System Categories (generic):**
- Accounting, banking and finance
- Administrative
- Agriculture, horticulture and forestry
- Architecture and town planning
- Armed forces and security
- Arts, crafts and design
- Biology, chemistry and biosciences
- Computing, IT and games
- Construction and building
- ... (40 total generic categories)

**QS Survey Occupational Categories (specific job titles):**
1. Account Manager
2. Actuaries
3. Aerospace Engineers
4. AI Developers
5. AI Security Specialists
6. AI Strategists
7. Automation Change Managers
8. Automotive Engineers
9. B2C Sales Managers
10. Biomedical Engineers
11. Business Development Specialists
12. Business Intelligence Analysts
13. Compliance Managers
14. Computer and Information Research Scientists
15. Computer Network Architects
16. Data Scientists
17. Database Administrators
18. Digital Marketing Specialist
19. Electrical Engineers
20. Electronics Engineers
21. Engineering Managers
22. Financial and Investment Analysts
23. Financial Managers
24. Financial Risk Specialists
25. Health Services Managers
26. Human Resources Specialists
27. Industrial Engineers
28. Information Security Analysts
29. Logisticians
30. Management Consultants
31. Manufacturing Engineers
32. Market Research Analysts and Marketing Specialists
33. Mechanical Engineers
34. Project Management Specialists
35. Public Relations Specialists
36. R&D Engineers
37. Sales Engineers
38. Software Developers
39. Software Quality Assurance Analysts and Testers
40. Validation Engineers
41. None

**Impact:** ⚠️ CRITICAL - Complete mismatch. This requires full replacement of the occupational categories array.

**Recommended Fix:**
```php
'occupational_categories' => [
    'account_manager' => 'Account Manager',
    'actuaries' => 'Actuaries',
    'aerospace_engineers' => 'Aerospace Engineers',
    'ai_developers' => 'AI Developers',
    'ai_security_specialists' => 'AI Security Specialists',
    'ai_strategists' => 'AI Strategists',
    'automation_change_managers' => 'Automation Change Managers',
    'automotive_engineers' => 'Automotive Engineers',
    'b2c_sales_managers' => 'B2C Sales Managers',
    'biomedical_engineers' => 'Biomedical Engineers',
    'business_development_specialists' => 'Business Development Specialists',
    'business_intelligence_analysts' => 'Business Intelligence Analysts',
    'compliance_managers' => 'Compliance Managers',
    'computer_info_research_scientists' => 'Computer and Information Research Scientists',
    'computer_network_architects' => 'Computer Network Architects',
    'data_scientists' => 'Data Scientists',
    'database_administrators' => 'Database Administrators',
    'digital_marketing_specialist' => 'Digital Marketing Specialist',
    'electrical_engineers' => 'Electrical Engineers',
    'electronics_engineers' => 'Electronics Engineers',
    'engineering_managers' => 'Engineering Managers',
    'financial_investment_analysts' => 'Financial and Investment Analysts',
    'financial_managers' => 'Financial Managers',
    'financial_risk_specialists' => 'Financial Risk Specialists',
    'health_services_managers' => 'Health Services Managers',
    'human_resources_specialists' => 'Human Resources Specialists',
    'industrial_engineers' => 'Industrial Engineers',
    'information_security_analysts' => 'Information Security Analysts',
    'logisticians' => 'Logisticians',
    'management_consultants' => 'Management Consultants',
    'manufacturing_engineers' => 'Manufacturing Engineers',
    'market_research_marketing_specialists' => 'Market Research Analysts and Marketing Specialists',
    'mechanical_engineers' => 'Mechanical Engineers',
    'project_management_specialists' => 'Project Management Specialists',
    'public_relations_specialists' => 'Public Relations Specialists',
    'rd_engineers' => 'R&D Engineers',
    'sales_engineers' => 'Sales Engineers',
    'software_developers' => 'Software Developers',
    'software_qa_testers' => 'Software Quality Assurance Analysts and Testers',
    'validation_engineers' => 'Validation Engineers',
    'none' => 'None',
],
```

---

## Part 4: Wizard Structure Comparison

### Current Wizard (10 Pages)

**File:** `resources/views/qs-surveys/employer-wizard/`

| Page | Title | Content |
|------|-------|---------|
| 1 | Personal & Company Details | Name, email, LinkedIn, company, manages staff, country |
| 2 | Education | Highest education, university, masters timing |
| 3 | Industry & Organization | Industry, organization size |
| 4 | Hiring Profile | Hiring decision levels, recruitment regions, business programs |
| 5 | Disciplines | Preferred disciplines with sub-specializations |
| 6 | Hiring Functions | Business functions for hiring |
| 7 | University Nominations | Generic 10-slot university search |
| 8 | Skills Assessment | 5-point rating for skills |
| 9 | Additional Preferences | International experience, occupational categories |
| 10 | Survey Completion | Summary and completion |

---

### QS Survey Structure (27 Pages)

| Page | Title | Conditional? |
|------|-------|--------------|
| 1 | Welcome & Demographics | No |
| 2 | **Role Category** | No |
| 3 | Role, Location, Gender & Education | No |
| 4 | Masters Degree Graduation Timing | If Masters degree |
| 5 | Main Industry Selection | No |
| 6 | Organisation Size | No |
| 7 | Hiring Decision Levels | No |
| 8 | **Conditional Hiring Paths** | **5 different paths** |
| 9 | Graduate Business Program Selection | If MBA track |
| 10 | Graduate Business Program Details | If MBA track |
| 11 | Regional Experience (MBA Track) | If MBA track |
| 12 | Discipline Selection | No |
| 13 | Hiring Functions | No |
| 14 | Top Business Schools - Part 1 | No |
| 15 | Top Business Schools - Part 2 (Regional) | No |
| 16 | Skills Importance Rating | No |
| 17 | Singapore University Satisfaction | No |
| 18 | Primary Recruitment University | No |
| 19 | Primary University Satisfaction | No |
| 21 | Occupational Categories | **If Page 20 = Yes** |
| 22 | Occupation-Specific Skills | **If Page 21 completed** |
| 23 | Singapore University Satisfaction (Skills) | **If Page 21 completed** |
| 24 | Singapore University Satisfaction (Additional) | **If Page 21 completed** |
| 25 | Primary University Satisfaction (Skills) | **If Page 21 completed** |
| 26 | Contact Preferences | No |
| 27 | Survey Completion | No |

---

### Missing Wizard Features

#### 1. Conditional Page Branching

**Page 7 → Page 8 Branching:**
- Path 1: First Degree/Undergraduate → Regional Experience
- Path 2: Masters (non-business) → Regional Experience
- Path 3: Masters (business/MBA) → Graduate Business Programs
- Path 4: Doctoral → Regional Experience
- Path 5: Not Involved → Skip to Top Universities nomination

**Page 20 → Pages 21-25 Conditional:**
- If "Yes" to international experience → Show Pages 21-25
- If "No" → Skip to Page 26

#### 2. Missing Sections

| Missing Feature | QS Survey Page |
|-----------------|----------------|
| Role Category selection | Page 2 |
| Business School Nominations (Global) | Page 14 |
| Business School Nominations (Regional) | Page 15 |
| Satisfaction ratings per university | Pages 17, 19 |
| Primary recruitment university selection | Page 18 |
| Occupation-specific skills selection | Page 22 |
| Occupation skills satisfaction ratings | Pages 23-25 |

#### 3. Domestic vs International Split

**QS Survey:**
- Up to 10 domestic (Singapore) universities
- Up to 30 international universities

**Current System:**
- Generic 10-slot nomination (no distinction)

---

## Part 5: Recommendations

### Priority 1: Data Model Updates (Critical)

1. **Add missing fields to EmployerContact model:**
   - `role_category` (string) - C-level, Director, Manager, etc. (Page 2)
   - `primary_recruitment_university_id` (integer, FK to universities)
   - `skills_importance_ratings` (JSON) - 19 skills rated
   - `domestic_university_votes` (array) - up to 10 IDs
   - `international_university_votes` (array) - up to 30 IDs
   - `business_school_votes` (array) - up to 10 names
   - `regional_business_school_votes` (JSON) - organized by 13 regions
   - `skills_satisfaction_domestic` (JSON) - 3 skills rated
   - `skills_satisfaction_primary` (JSON) - 3 skills rated
   - `online_mba_programs_text` (text) - free text field
   - `executive_mba_programs_text` (text) - free text field
   - `occupation_skills_selected` (array) - dynamic skills
   - `occupation_skills_satisfaction` (JSON) - satisfaction per skill

2. **Create database migration** for all new fields

3. **Update model casts** for JSON and array fields

### Priority 2: Config Updates (Critical)

**New config required:**

1. **Role Categories** - New field with 7 options (C-level, Director, HR/Recruitment, Manager, Consultant/Advisor, Analyst/Specialist, Administrator/Coordinator)

**Complete replacement required for:**

2. **Education Levels** - Match QS terminology exactly
3. **Masters Graduation Timing** - Match QS time ranges exactly
4. **Hiring Functions** - Replace with QS 16 functions
5. **Occupational Categories** - Replace with QS 41 job titles

**Alignment required for:**

6. **Organization Sizes** - Update to QS employee ranges
7. **Hiring Decision Levels** - Change to education-based categorization
8. **Recruitment Regions** - Update to QS 7 regional groupings + "All Regions"
9. **Industries** - Add missing 5, consider removing 5 extras
10. **Graduate Business Programs** - Add Healthcare and Sustainability

### Priority 3: Wizard Enhancements (High)

1. **Conditional Page Routing:**
   - Page 7 → Page 8: Branch based on hiring decision levels (5 paths)
   - Page 20 → Page 21: Branch based on international experience answer

2. **Add Missing Wizard Pages:**
   - Role category selection (Page 2)
   - Domestic university nominations (10 max)
   - International university nominations (30 max)
   - Global business school nominations (10 max)
   - Regional business school nominations (3 per region × 13 regions)
   - Primary recruitment university selection
   - Skills satisfaction ratings (domestic universities)
   - Skills satisfaction ratings (primary university)
   - MBA program text fields
   - Occupation-specific skills (dynamic)
   - Occupation skills satisfaction

3. **Update Existing Pages:**
   - Skills importance: Change to 3-point scale (Not important / Important / Very important)
   - University nominations: Split into domestic/international sections

### Priority 4: Data Migration (If Existing Data)

If you have existing employer contact data:
1. Create mapping tables for old → new option values
2. Write migration scripts to convert existing data
3. Test migration on staging before production
4. Consider keeping old values in a backup field during transition

---

## Data Flow Diagram

```
┌─────────────────────────────────────────────────────────────────────────┐
│                         QS EMPLOYER SURVEY FLOW                         │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│  ┌──────────┐   ┌──────────┐   ┌──────────┐   ┌──────────┐             │
│  │ Page 1-2 │──►│ Page 3   │──►│ Page 4-5 │──►│ Page 6   │             │
│  │Demographics│ │Masters   │   │Industry  │   │Hiring    │             │
│  └──────────┘   │Timing    │   │& Size    │   │Levels    │             │
│                 └──────────┘   └──────────┘   └────┬─────┘             │
│                                                     │                   │
│                          ┌──────────────────────────┼──────────────┐   │
│                          ▼                          ▼              ▼   │
│                   ┌────────────┐            ┌────────────┐  ┌────────┐ │
│                   │ Regional   │            │ Business   │  │Not     │ │
│                   │ Experience │            │ Programs   │  │Involved│ │
│                   │(Paths 1,2,4)            │ (Path 3)   │  │(Path 5)│ │
│                   └─────┬──────┘            └─────┬──────┘  └───┬────┘ │
│                         │                         │             │      │
│                         └────────────┬────────────┘             │      │
│                                      ▼                          │      │
│  ┌──────────┐   ┌──────────┐   ┌──────────┐   ┌──────────┐     │      │
│  │ Page 11  │──►│ Page 12  │──►│Page 13-14│──►│ Page 15  │     │      │
│  │Disciplines│  │Functions │   │Business  │   │Skills    │     │      │
│  └──────────┘   └──────────┘   │Schools   │   │Rating    │     │      │
│                                └──────────┘   └────┬─────┘     │      │
│                                                     │           │      │
│  ┌──────────┐   ┌──────────┐   ┌──────────┐        │           │      │
│  │ Page 16  │◄──│ Page 17  │◄──│ Page 18  │◄───────┘           │      │
│  │Satisfaction│ │Primary   │   │Primary   │                    │      │
│  │(Domestic) │  │University│   │Satisfaction                   │      │
│  └────┬─────┘   └──────────┘   └──────────┘                    │      │
│       │                                                         │      │
│       ▼                                                         │      │
│  ┌──────────┐                                                   │      │
│  │ Page 19  │ Int'l Experience?                                 │      │
│  └────┬─────┘                                                   │      │
│       │                                                         │      │
│  ┌────┴────┐                                                    │      │
│  │Yes      │No                                                  │      │
│  ▼         ▼                                                    │      │
│ ┌────────────┐                                                  │      │
│ │Pages 20-24 │                                                  │      │
│ │Occupational│                                                  │      │
│ │Categories  │                                                  │      │
│ └─────┬──────┘                                                  │      │
│       │         ┌───────────────────────────────────────────────┘      │
│       ▼         ▼                                                      │
│  ┌──────────┐   ┌──────────┐                                           │
│  │ Page 25  │──►│ Page 26  │                                           │
│  │Preferences│  │Complete  │                                           │
│  └──────────┘   └──────────┘                                           │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```

---

## Appendix: Files to Modify

| File | Changes Required |
|------|-----------------|
| `app/Models/EmployerContact.php` | Add new fields, update casts |
| `config/employer_options.php` | Update all option arrays |
| `database/migrations/` | New migration for fields |
| `resources/views/qs-surveys/employer-wizard/` | Add new pages, update existing |
| `app/Http/Controllers/QsSurveyController.php` | Update page data methods, add routing logic |
| `resources/views/employer-contacts/partials/form-fields.blade.php` | Add new form fields |

---

## Summary of CRITICAL Gaps (Must Fix Before Development)

### Data Model - Missing Fields (10 fields)
1. `primary_recruitment_university_id` - Page 17
2. `skills_importance_ratings` (JSON) - Page 15
3. `domestic_university_votes` (array) - Page 7
4. `international_university_votes` (array) - Page 7
5. `business_school_votes` (array) - Page 13
6. `regional_business_school_votes` (JSON) - Page 14
7. `skills_satisfaction_domestic` (JSON) - Page 16
8. `skills_satisfaction_primary` (JSON) - Page 18
9. `online_mba_programs_text` (text) - Page 13
10. `executive_mba_programs_text` (text) - Page 13

### Config Options - Complete Replacement Required (4 arrays)
1. **Education Levels** - Different terminology + missing options
2. **Masters Graduation Timing** - Different time ranges
3. **Hiring Functions** - Completely different lists
4. **Occupational Categories** - Generic categories vs specific job titles

### Config Options - Alignment Required (5 arrays)
1. **Organization Sizes** - Different employee ranges
2. **Hiring Decision Levels** - Seniority-based vs education-based
3. **Recruitment Regions** - Different regional groupings
4. **Industries** - Missing 5 industries, has 5 extras
5. **Graduate Business Programs** - Missing 2 programs

### Wizard Pages - Missing Features (8 items)
1. Conditional branching after Page 6
2. Conditional branching after Page 19
3. Domestic/International university split (10 domestic, 30 international)
4. Business school nomination pages (global + 13 regions)
5. Primary recruitment university selection
6. Skills satisfaction rating pages
7. MBA program text fields
8. Dynamic occupation-specific skills

---

## Related Documentation

- [QS Employer Survey Complete Documentation](QS_EMPLOYER_SURVEY_COMPLETE.md)
- Employer Model: `app/Models/Employer.php`
- EmployerContact Model: `app/Models/EmployerContact.php`
- Employer Options Config: `config/employer_options.php`

