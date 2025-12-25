# QS Employer Survey - Field Mapping & Data Collection Status

**Document Created:** December 25, 2025  
**Purpose:** Map each QS Employer Survey page to system data sources and identify collection gaps

---

## Legend

| Symbol | Meaning |
|--------|---------|
| ✅ | Fully implemented - data collected and displayed |
| ⚠️ | Partially implemented - some gaps exist |
| ❌ | Not implemented - data cannot be collected |
| 🔶 | Display only - shown in wizard but not editable there |

### Data Source Abbreviations

| Abbrev | Source | Description |
|--------|--------|-------------|
| **EC-Edit** | Employer Contact Edit Form | `resources/views/employer-contacts/partials/form-fields.blade.php` |
| **E-Edit** | Employer Edit Form | `resources/views/employers/partials/form-fields.blade.php` |
| **Wizard** | Survey Wizard | `resources/views/qs-surveys/employer-wizard/` |
| **N/A** | Not Available | Field has no data entry point |

---

## Complete Page-by-Page Mapping

### Page 1 of 27: Welcome & Demographics

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| First Name | `employer_contacts.given_name` | EC-Edit | Page 1 🔶 | ✅ |
| Last Name | `employer_contacts.family_name` | EC-Edit | Page 1 🔶 | ✅ |
| Company/Organisation | `employers.name` | E-Edit | Page 1 🔶 | ✅ |
| Email Address | `employer_contacts.email` | EC-Edit | Page 1 🔶 | ✅ |
| LinkedIn Profile | `employer_contacts.linkedin_url` | EC-Edit | Page 1 🔶 | ✅ |
| Organisation Website | `employers.website_url` | E-Edit | Page 1 🔶 | ✅ |

**Page 1 Status:** ✅ **COMPLETE**

---

### Page 2 of 27: Role Category

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Role Category | `employer_contacts.role_category` | EC-Edit | Page 1 🔶 | ✅ |

**Options:**
- C-level (eg. CEO, CFO, CTO, COO, etc)
- Director
- Human Resources / Recruitment
- Manager
- Consultant / Advisor
- Analyst / Specialist
- Administrator / Coordinator

**Page 2 Status:** ✅ **COMPLETE**

---

### Page 3 of 27: Role, Location, Gender & Education

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Manages Staff? | `employer_contacts.manages_staff` | EC-Edit | Page 1 🔶 | ✅ |
| Country/Territory | `employer_contacts.country` | EC-Edit | Page 2 🔶 | ✅ |
| State/Province (conditional) | `employer_contacts.state_province` | EC-Edit | Page 2 🔶 | ✅ |
| Gender | `employer_contacts.gender` | EC-Edit | Page 2 🔶 | ✅ |
| Highest Education | `employer_contacts.highest_education` | EC-Edit | Page 2 🔶 | ✅ |
| Institution Graduated From | `employer_contacts.graduated_from_university_id` | EC-Edit | Page 2 🔶 | ✅ |

**Page 3 Status:** ✅ **COMPLETE**

---

### Page 4 of 27: Masters Degree Graduation Timing

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Masters Graduation Timing | `employer_contacts.masters_graduation_timing` | EC-Edit | Page 2 🔶 | ✅ |

**Page 4 Status:** ✅ **COMPLETE**

---

### Page 5 of 27: Main Industry Selection

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Main Industry | `employers.main_industry` | E-Edit | Page 3 🔶 | ✅ |

**Page 5 Status:** ✅ **COMPLETE**

---

### Page 6 of 27: Organisation Size

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Organisation Size | `employers.organization_size` | E-Edit | Page 3 🔶 | ✅ |

**Page 6 Status:** ✅ **COMPLETE**

---

### Page 7 of 27: Hiring Decision Levels

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Hiring Decision Levels | `employer_contacts.hiring_decision_levels` | EC-Edit | Page 4 🔶 | ✅ |

**Options:**
- First Degree / Undergraduate graduates
- Masters graduates (non-business)
- Masters graduates (graduate business school, including MBA)
- Doctoral Degree graduates (PhD, DBA)
- I am not involved in any hiring decision

**Page 7 Status:** ✅ **COMPLETE**

---

### Page 8 of 27: Conditional Hiring Paths

This page has 5 different paths based on Page 7 selection.

#### Path 1-2, 4: Regional Experience (Undergrad, Masters non-business, Doctoral)

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Recruitment Regions | `employer_contacts.recruitment_regions` | EC-Edit | Page 4 🔶 | ✅ |

#### Path 3: Graduate Business Programs (MBA Track)

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Graduate Business Programs | `employer_contacts.graduate_business_programs` | EC-Edit | Page 4 🔶 | ✅ |

#### Path 5: Not Involved - University Nominations

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Domestic Universities (10 max) | `employer_contacts.domestic_university_votes` | **N/A** | Page 7 🔶 | ❌ **MISSING** |
| International Universities (30 max) | `employer_contacts.international_university_votes` | **N/A** | Page 7 🔶 | ❌ **MISSING** |

**Page 8 Status:** ⚠️ **PARTIAL** - University votes cannot be entered in edit form

---

### Page 9-10 of 27: Graduate Business Program Selection Details

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Graduate Business Programs | `employer_contacts.graduate_business_programs` | EC-Edit | Page 4 🔶 | ✅ |

**Page 9-10 Status:** ✅ **COMPLETE**

---

### Page 11 of 27: Regional Experience (MBA Track)

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Recruitment Regions | `employer_contacts.recruitment_regions` | EC-Edit | Page 4 🔶 | ✅ |

**Page 11 Status:** ✅ **COMPLETE**

---

### Page 12 of 27: Discipline Selection

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Preferred Disciplines | `employer_contacts.preferred_disciplines` | EC-Edit | Page 5 🔶 | ✅ |
| Engineering Specializations | `employer_contacts.engineering_specializations` | EC-Edit | Page 5 🔶 | ✅ |
| Performing Arts Fields | `employer_contacts.performing_arts_fields` | EC-Edit | Page 5 🔶 | ✅ |
| Art & Design Fields | `employer_contacts.art_design_fields` | EC-Edit | Page 5 🔶 | ✅ |
| Computer Science Specializations | `employer_contacts.computer_science_specializations` | EC-Edit | Page 5 🔶 | ✅ |
| Business Admin Fields | `employer_contacts.business_admin_fields` | EC-Edit | Page 5 🔶 | ✅ |

**Page 12 Status:** ✅ **COMPLETE**

---

### Page 13 of 27: Hiring Functions

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Hiring Functions | `employer_contacts.hiring_functions` | EC-Edit | Page 6 🔶 | ✅ |

**Page 13 Status:** ✅ **COMPLETE**

---

### Page 14 of 27: Top Business Schools - Part 1 (Global)

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Business Schools (10 max) | `employer_contacts.business_school_votes` | **N/A** | Page 8 🔶 | ❌ **MISSING** |
| Online MBA Programs (text) | `employer_contacts.online_mba_programs_text` | **N/A** | Page 8 🔶 | ❌ **MISSING** |
| Executive MBA Programs (text) | `employer_contacts.executive_mba_programs_text` | **N/A** | Page 8 🔶 | ❌ **MISSING** |

**Page 14 Status:** ❌ **NOT IMPLEMENTED** - No data entry point

---

### Page 15 of 27: Top Business Schools - Part 2 (Regional)

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Regional Business Schools (3 per region × 13 regions) | `employer_contacts.regional_business_school_votes` | **N/A** | Page 9 🔶 | ❌ **MISSING** |

**Regions:**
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

**Page 15 Status:** ❌ **NOT IMPLEMENTED** - No data entry point

---

### Page 16 of 27: Skills Importance Rating

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Skills Importance Ratings (19 skills) | `employer_contacts.skills_importance_ratings` | **N/A** | Page 10 🔶 | ❌ **MISSING** |

**19 Skills to Rate:**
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

**Rating Scale:** Not important / Important / Very important

**Page 16 Status:** ❌ **NOT IMPLEMENTED** - No data entry point

---

### Page 17 of 27: Singapore University Satisfaction Rating

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Skills Satisfaction (Domestic) | `employer_contacts.skills_satisfaction_domestic` | **N/A** | Page 11 🔶 | ❌ **MISSING** |

**Skills Rated:**
- Interpersonal skills
- Problem-solving
- Resilience & Flexibility

**Rating Scale:** Not satisfied / Satisfied / Very satisfied

**Page 17 Status:** ❌ **NOT IMPLEMENTED** - No data entry point

---

### Page 18 of 27: Primary Recruitment University Selection

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Primary Recruitment University | `employer_contacts.primary_recruitment_university_id` | **N/A** | Page 12 🔶 | ❌ **MISSING** |

**Page 18 Status:** ❌ **NOT IMPLEMENTED** - No data entry point

---

### Page 19 of 27: Primary University Satisfaction Rating

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Skills Satisfaction (Primary) | `employer_contacts.skills_satisfaction_primary` | **N/A** | Page 13 🔶 | ❌ **MISSING** |

**Skills Rated:**
- Interpersonal skills
- Problem-solving
- Resilience & Flexibility

**Page 19 Status:** ❌ **NOT IMPLEMENTED** - No data entry point

---

### Page 20 of 27: International Study Experience Value

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Values International Experience | `employer_contacts.values_international_experience` | EC-Edit | Page 14 🔶 | ✅ |

**Page 20 Status:** ✅ **COMPLETE**

---

### Page 21 of 27: Occupational Categories (Conditional)

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Occupational Categories | `employer_contacts.occupational_categories` | EC-Edit | Page 15 🔶 | ✅ |

**Page 21 Status:** ✅ **COMPLETE**

---

### Page 22 of 27: Occupation-Specific Skills Selection

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Occupation Skills Selected | `employer_contacts.occupation_skills_selected` | **N/A** | Page 16 🔶 | ❌ **MISSING** |

**Note:** Skills are dynamic based on occupational category selected.

**Page 22 Status:** ❌ **NOT IMPLEMENTED** - No data entry point

---

### Page 23-24 of 27: Singapore University Satisfaction (Occupation Skills)

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Occupation Skills Satisfaction | `employer_contacts.occupation_skills_satisfaction` | **N/A** | Pages 17-18 🔶 | ❌ **MISSING** |

**Page 23-24 Status:** ❌ **NOT IMPLEMENTED** - No data entry point

---

### Page 25 of 27: Primary University Satisfaction (Occupation Skills)

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Occupation Skills Satisfaction (Primary) | `employer_contacts.occupation_skills_satisfaction` | **N/A** | Page 19 🔶 | ❌ **MISSING** |

**Page 25 Status:** ❌ **NOT IMPLEMENTED** - No data entry point

---

### Page 26 of 27: Further Information & Contact Preferences

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| Contact Preferences | `employer_contacts.contact_preferences` | EC-Edit | Page 20 🔶 | ✅ |

**Options:**
- Yes, I would like to receive further insights from QS
- Yes, I would like to be contacted for further research
- Yes, I would like to participate in future editions of this survey

**Page 26 Status:** ✅ **COMPLETE**

---

### Page 27 of 27: Survey Completion

| QS Survey Field | DB Field | Data Source | In Wizard | Status |
|-----------------|----------|-------------|-----------|--------|
| (Thank you message only) | N/A | N/A | Page 20 | ✅ |

**Page 27 Status:** ✅ **COMPLETE** (No data collection)

---

## Summary Statistics

### Overall Implementation Status

| Status | Count | Percentage |
|--------|-------|------------|
| ✅ Complete | 17 pages | 63% |
| ⚠️ Partial | 1 page | 4% |
| ❌ Not Implemented | 9 pages | 33% |
| **Total** | **27 pages** | **100%** |

---

### Missing Data Entry Points (12 Fields)

These fields exist in the database model but have **NO UI** to collect data:

| # | Field | QS Page | Purpose |
|---|-------|---------|---------|
| 1 | `primary_recruitment_university_id` | 18 | University most actively recruited from |
| 2 | `skills_importance_ratings` | 16 | 19 skills rated |
| 3 | `domestic_university_votes` | 8 | Up to 10 domestic university IDs |
| 4 | `international_university_votes` | 8 | Up to 30 international university IDs |
| 5 | `business_school_votes` | 14 | Up to 10 global business school names |
| 6 | `regional_business_school_votes` | 15 | Business schools by 13 regions |
| 7 | `skills_satisfaction_domestic` | 17 | Satisfaction for domestic universities |
| 8 | `skills_satisfaction_primary` | 19 | Satisfaction for primary university |
| 9 | `online_mba_programs_text` | 14 | Free text for Online MBA programs |
| 10 | `executive_mba_programs_text` | 14 | Free text for Executive MBA programs |
| 11 | `occupation_skills_selected` | 22 | Skills for occupational categories |
| 12 | `occupation_skills_satisfaction` | 23-25 | Satisfaction for occupation skills |

---

## Data Flow Architecture

```
┌─────────────────────────────────────────────────────────────────────────┐
│                         DATA COLLECTION FLOW                             │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  ┌──────────────────────┐      ┌──────────────────────┐                 │
│  │   EMPLOYER EDIT      │      │  EMPLOYER CONTACT    │                 │
│  │   FORM               │      │  EDIT FORM           │                 │
│  ├──────────────────────┤      ├──────────────────────┤                 │
│  │ ✅ Company Name      │      │ ✅ Personal Info     │                 │
│  │ ✅ Website URL       │      │ ✅ Role Category     │                 │
│  │ ✅ Organization Size │      │ ✅ Location          │                 │
│  │ ✅ Main Industry     │      │ ✅ Education         │                 │
│  │ ✅ Country           │      │ ✅ Hiring Experience │                 │
│  └──────────┬───────────┘      │ ✅ Disciplines       │                 │
│             │                  │ ✅ Hiring Functions  │                 │
│             │                  │ ✅ Preferences       │                 │
│             │                  │ ❌ University Votes  │                 │
│             │                  │ ❌ Skills Ratings    │                 │
│             │                  │ ❌ Business Schools  │                 │
│             │                  │ ❌ Satisfaction Data │                 │
│             │                  └──────────┬───────────┘                 │
│             │                             │                              │
│             └──────────────┬──────────────┘                              │
│                            │                                             │
│                            ▼                                             │
│             ┌──────────────────────────────┐                            │
│             │      SURVEY WIZARD           │                            │
│             │      (Display Only)          │                            │
│             ├──────────────────────────────┤                            │
│             │ 🔶 Shows data from DB        │                            │
│             │ 🔶 User copies to QS Survey  │                            │
│             │ 🔶 No data entry in wizard   │                            │
│             └──────────────────────────────┘                            │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
```

---

## Recommendations

### Option A: Add Survey Response Section to Edit Form

Add a new collapsible section "Survey Response Data" to the Employer Contact edit form with:

1. **University Nominations**
   - Primary Recruitment University (dropdown)
   - Domestic University Votes (multi-select, 10 max)
   - International University Votes (multi-select, 30 max)

2. **Business School Nominations**
   - Global Business Schools (multi-select, 10 max)
   - Regional Business Schools (grouped by 13 regions, 3 each)
   - Online MBA Programs (textarea)
   - Executive MBA Programs (textarea)

3. **Skills Assessment**
   - Skills Importance Ratings (19 skills × 3-point scale)
   - Skills Satisfaction - Domestic (3 skills × 3-point scale)
   - Skills Satisfaction - Primary (3 skills × 3-point scale)

4. **Occupation Skills**
   - Occupation Skills Selected (multi-select)
   - Occupation Skills Satisfaction (dynamic based on selection)

### Option B: Create Dedicated Survey Response Tab

Create a separate "Survey Responses" tab on the Employer Contact show page with dedicated forms for each survey section.

---

## Related Files

| Component | File Path |
|-----------|-----------|
| EmployerContact Model | `app/Models/EmployerContact.php` |
| Employer Model | `app/Models/Employer.php` |
| EC Edit Form | `resources/views/employer-contacts/partials/form-fields.blade.php` |
| E Edit Form | `resources/views/employers/partials/form-fields.blade.php` |
| EC Controller | `app/Http/Controllers/EmployerContactController.php` |
| Survey Wizard | `resources/views/qs-surveys/employer-wizard/` |
| QS Survey Controller | `app/Http/Controllers/QsSurveyController.php` |
| Employer Options Config | `config/employer_options.php` |

---

## Change Log

| Date | Change |
|------|--------|
| 2025-12-25 | Initial document created |

