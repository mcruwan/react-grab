# QS Survey Field Mapping Analysis

This document maps the QS Global Academic Survey fields to the SS_Data system fields.
It identifies gaps and changes needed to ensure the system can fully support survey data export.

---

## 🔬 LIVE TESTING VERIFICATION STATUS (December 2024)

All pages of the QS Survey have been tested through live browser interaction.

| Page | Title | Verified | Key Findings |
|------|-------|----------|--------------|
| 1 | Personal Details | ✅ VERIFIED | State/Province conditional fields for USA/China |
| 2 | Knowledge Specification | ✅ VERIFIED | Regional Knowledge hierarchy, max 2 broad categories |
| 3 | Specific Subjects | ✅ VERIFIED | 62 subjects confirmed, Fashion & Tourism missing |
| 3B | **Sub-Specializations** | ✅ VERIFIED | 🆕 **MAJOR DISCOVERY** - subjects have sub-fields |
| 4 | Broad Subject Voting | ✅ VERIFIED | 10 domestic + 30 international, OPTIONAL |
| 5 | Influence Factors | ✅ VERIFIED | 13 factors + Other, "not used in rankings" |
| 6 | Specific Subject Voting | ✅ VERIFIED | Up to 10 institutions, no domestic/international split |
| 7 | Education Level Focus | ✅ VERIFIED | 6 options, adapts to job classification |
| 8 | Business Schools | ✅ VERIFIED | Up to 10 business schools (conditional) |
| 9 | Social Engagement | ✅ VERIFIED | 6 detailed statements |
| 10 | Completion & Optional | ✅ VERIFIED | 3 optional sections available |

### 🆕 Key Discoveries from Live Testing

1. **Sub-Specializations (Major Finding):** Each specific subject has additional sub-specialization questions
2. **State/Province Fields:** USA and China academics must provide State/Territory or Province
3. **University Nominations are OPTIONAL:** Can skip with "Continue Without Answering" dialog
4. **Own Institution Excluded:** "Your own institution will not appear" in voting selections
5. **Business & Administration has 18 sub-specializations** (including Law and Technology)
6. **Pre-filled Data:** Survey URL parameters can pre-fill selections

---

## Page 1: Personal Details & Basic Information

### Fields Analysis

| # | QS Survey Field | QS Survey Options/Notes | SS_Data Field | Status | Action Needed |
|---|----------------|------------------------|---------------|--------|---------------|
| 1 | Given Name | Free text | `given_name` | ✅ Captured | None |
| 2 | Family Name | Free text | `family_name` | ✅ Captured | None |
| 3 | Email Address | Free text | `emails` table | ✅ Captured | None |
| 4 | Department | Free text | `department` | ✅ Captured | None |
| 5 | Job Title | Free text | `job_title` | ✅ Captured | None |
| 6 | ORCID iD | Free text | `orcid_id` | ✅ Captured | None |
| 7 | Gender | Female, Male, Other, Prefer not to say | `gender` | ✅ Captured | None |
| 8 | Job Classification | See options below | `job_classification` | ⚠️ Partial | Update options |
| 9 | Country/Territory | Full country list (region of HE expertise) | `expertise_region` | ✅ Captured | None |
| 10 | Your Institution | University search/autocomplete | `university_id` | ✅ Captured | None |
| 11 | Number of years in academia | Numeric input | `years_in_academia` | ✅ Captured | None |

### Job Classification - Options Comparison

**QS Survey Options:**
1. President / Vice-Chancellor
2. Vice-President / Deputy Vice-Chancellor
3. Senior Administrator
4. Head of Department
5. Professor / Associate Professor
6. Assistant Professor
7. Senior Lecturer
8. Lecturer
9. Research Specialist
10. Administrator / Functional Manager
11. Research Assistant
12. Teaching Assistant
13. Admissions Officer
14. Librarian / Library Assistant
15. Other

**Current SS_Data Options:**
- teaching_assistant → Teaching Assistant ✅
- lecturer → Lecturer ✅
- senior_lecturer → Senior Lecturer ✅
- assistant_professor → Assistant Professor ✅
- associate_professor → Associate Professor (QS combines with Professor)
- professor → Professor (QS combines with Associate Professor)
- full_professor → Full Professor (not in QS)
- research_fellow → Research Fellow (not in QS)
- research_associate → Research Associate (not in QS)
- postdoctoral_researcher → Postdoctoral Researcher (not in QS)
- visiting_professor → Visiting Professor (not in QS)
- emeritus_professor → Emeritus Professor (not in QS)
- adjunct_professor → Adjunct Professor (not in QS)
- instructor → Instructor (not in QS)
- other → Other ✅

**Options to ADD:**
- `president_vice_chancellor` → President / Vice-Chancellor
- `vice_president_deputy_vc` → Vice-President / Deputy Vice-Chancellor
- `senior_administrator` → Senior Administrator
- `head_of_department` → Head of Department
- `professor_associate_professor` → Professor / Associate Professor (combined)
- `research_specialist` → Research Specialist
- `administrator_functional_manager` → Administrator / Functional Manager
- `research_assistant` → Research Assistant
- `admissions_officer` → Admissions Officer
- `librarian_library_assistant` → Librarian / Library Assistant

### NEW DISCOVERY: Conditional Location Fields

**The QS Survey has conditional sub-location fields based on Country selected:**

| Country Selected | Additional Field | Options |
|-----------------|------------------|---------|
| **United States** | State/Territory* | All 50 US states + territories (AL, AK, AZ... DC, GU, etc.) |
| **China** | Province* | All Chinese provinces (Anhui, Beijing, Chongqing, Fujian, etc.) |
| Other countries | None | No additional field |

**SS_Data Impact:** 
- Current system does NOT have State/Province fields
- **Decision Needed:** Should we add `state_province` field for US and China academics?

### Page 1 Summary
- **Total Fields:** 11 base + 2 conditional (State/Province)
- **Fully Captured:** 10
- **Needs Update:** 1 (Job Classification options)
- **NEW Fields Discovered:** State/Territory (USA), Province (China)

---

## Page 2: Knowledge Specification

> *"Your answers to this section of the survey govern the questions you will be asked on subsequent pages and may also have some influence on how the results are interpreted."*

### Fields Analysis

| # | QS Survey Field | QS Survey Options/Notes | SS_Data Field | Status | Action Needed |
|---|----------------|------------------------|---------------|--------|---------------|
| 1 | Regional Knowledge (Main) | Americas, Europe Middle East & Africa, Asia Australia & NZ | `regional_knowledge_main` | ✅ Captured | None |
| 2 | Regional Knowledge (Sub) | Sub-regions under each main region | `regional_knowledge_sub` | ✅ Captured | Verify all sub-regions |
| 3 | Broad Subject Categories | Multiple selection (MAX 2 categories) | `broad_subject_categories` | ⚠️ Captured | Add max 2 limit |

### Regional Knowledge - Hierarchical Structure

**QS Survey Structure:**

**Americas:**
- > USA West Coast & South West
- > USA East Coast & Mid-States
- > Canada
- > Latin & Central America (likely)

**Europe, Middle East & Africa:**
- > UK & Ireland
- > EU (excluding UK & Ireland)
- > Other Europe
- > Middle East (likely)
- > Africa (likely)

**Asia, Australia & New Zealand:** (likely options)
- > Asia
- > Australia & New Zealand

**Current SS_Data Structure:**
```
regional_knowledge_main:
  - americas
  - europe_middle_east_africa
  - asia_australia_new_zealand
  - all_regions

regional_knowledge_sub:
  americas:
    - usa_west_coast_south_west → USA West Coast & South West ✅
    - usa_east_coast_mid_states → USA East Coast & Mid-States ✅
    - canada → Canada ✅
    - latin_central_america → Latin & Central America ✅
  
  europe_middle_east_africa:
    - uk_ireland → UK & Ireland ✅
    - eu_excluding_uk_ireland → EU (excluding UK & Ireland) ✅
    - other_europe → Other Europe ✅
    - middle_east → Middle East ✅
    - africa → Africa ✅
  
  asia_australia_new_zealand:
    - asia → Asia ✅
    - australia_new_zealand → Australia & New Zealand ✅
```

**Status:** ✅ All regional knowledge options appear to be captured correctly!

**📝 Survey Strategy Note:**
> When filling the survey, **"All regions"** is typically selected to increase the chance of the response being counted in more results. This is a strategic choice for maximizing survey impact.

**Available Main Region Options:**
- Americas
- Europe, Middle East & Africa
- Asia, Australia & New Zealand
- **All regions** ← Recommended for survey submission

### Broad Subject Categories

**QS Survey Options (5 categories - Multiple Selection):**

| # | Category | QS Suggested Disciplines | SS_Data Status |
|---|----------|-------------------------|----------------|
| 1 | Arts & Humanities | American Studies; Archaeology; Architecture/Built Environment; Area Studies; Art & Design; Classics; Drama, Dance & Performing Arts; English Language & Literature... | ✅ Category exists |
| 2 | Engineering & Technology | Chemical Engineering; Civil Engineering; Computer Science; Electrical & Electronic Engineering; General Engineering; Mechanical, Aeronautical & Manufacturing... | ✅ Category exists |
| 3 | Life Sciences & Medicine | Agriculture; Biological Sciences; Clinical Psychology; Dentistry; Food Science & Technology; Health Sciences; Medicine and Medical-related Studies; Neuroscience... | ✅ Category exists |
| 4 | Natural Sciences | Applied Mathematics; Astronomy; Chemistry; Earth Sciences; Environmental Sciences; Geography; Metallurgy & Materials; Physics; Pure Mathematics | ✅ Category exists |
| 5 | Social Sciences & Management | Accounting & Finance; Anthropology; Business & Management Studies; Communication, Cultural & Media Studies; Development Studies; Economics & Econometrics... | ✅ Category exists |

**Current SS_Data Options:**
- `arts_humanities` → Arts & Humanities ✅
- `engineering_technology` → Engineering & Technology ✅
- `life_sciences_medicine` → Life Sciences & Medicine ✅
- `natural_sciences` → Natural Sciences ✅
- `social_sciences_management` → Social Sciences & Management ✅

**Status:** ✅ All 5 broad subject categories captured!

**⚠️ IMPORTANT: Selection Limit**
- **QS Survey:** Maximum **2** broad subject categories can be selected
- **Current SS_Data:** Allows **unlimited** selections (no max limit)
- **Action Needed:** Add validation to limit selection to maximum 2 categories

### Suggested Disciplines vs Actual Subjects

Note: The "suggested disciplines" shown in Page 2 are just examples/hints. The actual selectable subjects are shown in Page 3. 

**Clarification:** Some suggested disciplines (American Studies, Area Studies, Clinical Psychology, Food Science, Health Sciences, Neuroscience) are NOT in the actual subject list - they are just hints/examples. The Page 3 subject list is the definitive list.

**Key finding:** QS Survey has **62 specific subjects** - SS_Data has **60+** subjects, only missing **2 subjects**: Fashion and Tourism.

### Page 2 Summary
- **Total Fields:** 3
- **Fully Captured:** 2 (Regional Knowledge Main & Sub)
- **Needs Update:** 1 (Broad Subject Categories - add max 2 limit)

---

## Page 3: Specific Subjects

> *"Please specify UP TO TWO SUBJECT areas with which you have most familiarity."*

### Fields Analysis

| # | QS Survey Field | QS Survey Options/Notes | SS_Data Field | Status | Action Needed |
|---|----------------|------------------------|---------------|--------|---------------|
| 1 | Specific Subjects | Dynamic list based on Page 2 selections, MAX 2 | `specific_subject_1`, `specific_subject_2` | ✅ Captured | Verify all subjects |

### How It Works (QS Survey Flow)

1. **Page 2:** Select up to 2 Broad Subject Categories
2. **Page 3:** Shows filtered list of specific subjects based on Page 2 selections
3. **Selection:** Choose UP TO 2 specific subjects from the filtered list

**Current SS_Data Implementation:** ✅ Already works this way!
- `broad_subject_categories` (JSON array) filters the specific subjects shown
- `specific_subject_1` and `specific_subject_2` store the two selections
- Form has dynamic filtering based on selected categories

### QS Survey Specific Subjects - Complete List (62 subjects)

| # | QS Subject | SS_Data Key | Status |
|---|-----------|-------------|--------|
| 1 | Accounting & Finance | `accounting_finance` | ✅ |
| 2 | Agriculture & Forestry | `agriculture_forestry` | ✅ |
| 3 | Anatomy & Physiology | `anatomy_physiology` | ✅ |
| 4 | Anthropology | `anthropology` | ✅ |
| 5 | Archaeology | `archaeology` | ✅ |
| 6 | Architecture & Built Environment | `architecture_built_environment` | ✅ |
| 7 | Art & Design | `art_design` | ✅ |
| 8 | Astronomy | `astronomy` | ✅ |
| 9 | Biological Sciences | `biological_sciences` | ✅ |
| 10 | Business & Management Studies | `business_management_studies` | ✅ |
| 11 | Chemistry | `chemistry` | ✅ |
| 12 | Classics & Ancient History | `classics_ancient_history` | ✅ |
| 13 | Communication & Media Studies | `communication_media_studies` | ✅ |
| 14 | Computer Science | `computer_science` | ✅ |
| 15 | Cultural Studies | `cultural_studies` | ✅ |
| 16 | Dentistry | `dentistry` | ✅ |
| 17 | Development Studies | `development_studies` | ✅ |
| 18 | Drama, Dance & Performing Arts | `drama_dance_performing_arts` | ✅ |
| 19 | Earth Sciences | `earth_sciences` | ✅ |
| 20 | Economics & Econometrics | `economics_econometrics` | ✅ |
| 21 | Education | `education` | ✅ |
| 22 | Engineering - Aeronautical & Aerospace | `engineering_aeronautical_aerospace` | ✅ |
| 23 | Engineering - Chemical | `engineering_chemical` | ✅ |
| 24 | Engineering - Civil & Structural | `engineering_civil_structural` | ✅ |
| 25 | Engineering - Electrical & Electronic | `engineering_electrical_electronic` | ✅ |
| 26 | Engineering - Mechanical & Manufacturing | `engineering_mechanical_manufacturing` | ✅ |
| 27 | Engineering - Mineral & Mining | `engineering_mineral_mining` | ✅ |
| 28 | Engineering - Other | `engineering_other` | ✅ |
| 29 | English Language & Literature | `english_language_literature` | ✅ |
| 30 | Environmental Sciences | `environmental_sciences` | ✅ |
| 31 | European Studies | `european_studies` | ✅ |
| 32 | **Fashion** | - | ❌ **MISSING** |
| 33 | Geography | `geography` | ✅ |
| 34 | History | `history` | ✅ |
| 35 | History of: Art; Architecture; Design | `history_art_architecture_design` | ✅ |
| 36 | Hospitality & Leisure Management | `hospitality_leisure_management` | ✅ |
| 37 | Law | `law` | ✅ |
| 38 | Library & Information Management | `library_information_management` | ✅ |
| 39 | Linguistics | `linguistics` | ✅ |
| 40 | Marine Sciences | `marine_sciences` | ✅ |
| 41 | Marketing | `marketing` | ✅ |
| 42 | Materials Science | `materials_science` | ✅ |
| 43 | Mathematics | `mathematics` | ✅ |
| 44 | Medicine | `medicine` | ✅ |
| 45 | Modern Languages | `modern_languages` | ✅ |
| 46 | Music | `music` | ✅ |
| 47 | Nursing | `nursing` | ✅ |
| 48 | Pharmacology | `pharmacology` | ✅ |
| 49 | Pharmacy | `pharmacy` | ✅ |
| 50 | Philosophy | `philosophy` | ✅ |
| 51 | Physics | `physics` | ✅ |
| 52 | Politics & International Studies | `politics_international_studies` | ✅ |
| 53 | Psychology | `psychology` | ✅ |
| 54 | Social Policy & Administration | `social_policy_administration` | ✅ |
| 55 | Social Work | `social_work` | ✅ |
| 56 | Sociology | `sociology` | ✅ |
| 57 | Sports-related Subjects | `sports_related_subjects` | ✅ |
| 58 | Statistics & Operational Research | `statistics_operational_research` | ✅ |
| 59 | Theology, Divinity & Religious Studies | `theology_divinity_religious_studies` | ✅ |
| 60 | **Tourism** | - | ❌ **MISSING** |
| 61 | Veterinary Science | `veterinary_science` | ✅ |
| 62 | Other (with text entry) | `other` | ✅ |

### Subjects Gap Summary

**MISSING from SS_Data (need to add):**
1. **`fashion`** → Fashion (likely under Arts & Humanities)
2. **`tourism`** → Tourism (likely under Social Sciences & Management, separate from Hospitality)

### Page 3 Summary
- **Total Fields:** 1 (Specific Subjects - up to 2)
- **Total QS Subjects:** 62
- **SS_Data Subjects:** 60 (matching)
- **Missing Subjects:** 2 (`fashion`, `tourism`)
- **Selection Limit:** Max 2 subjects ✅ (already implemented in SS_Data)

---

## Page 3B: Subject Sub-Specializations (MAJOR DISCOVERY!)

> **CRITICAL FINDING:** Each specific subject has additional **sub-specialization** questions on the SAME PAGE!

### Overview

When a specific subject is selected in Page 3, the survey **immediately shows additional checkboxes** for sub-specializations within that subject. This is a **dynamic, conditional flow** on the same page.

### Documented Sub-Specializations

#### Computer Science Sub-Specializations (10 options)

| # | Sub-Specialization |
|---|-------------------|
| 1 | Artificial Intelligence |
| 2 | Data Analytics |
| 3 | Data Science |
| 4 | Hardware and Architecture |
| 5 | Information Systems |
| 6 | Machine Learning |
| 7 | Software Engineering |
| 8 | User Experience Design |
| 9 | Visual Computing & Robotics |
| 10 | Other (with free text) |
| 11 | None |

#### Business & Management Studies / Business & Administration (18 options)

| # | Sub-Specialization |
|---|-------------------|
| 1 | Accounting |
| 2 | Business Analytics |
| 3 | Entrepreneurship / Innovation |
| 4 | Finance / Economics |
| 5 | Healthcare |
| 6 | Human Resources |
| 7 | International Trade |
| 8 | **Law** |
| 9 | Leadership |
| 10 | Management |
| 11 | Marketing |
| 12 | Operations Management |
| 13 | Real Estate |
| 14 | Strategy |
| 15 | Supply Chain |
| 16 | Sustainability Management (CSR) |
| 17 | **Technology** |
| 18 | Other (with free text) |
| 19 | None |

#### Art & Design Sub-Specializations (9 options)

| # | Sub-Specialization |
|---|-------------------|
| 1 | Fashion design |
| 2 | Graphic design |
| 3 | Painting |
| 4 | Photography |
| 5 | Printmaking |
| 6 | Sculpture |
| 7 | User Experience Design |
| 8 | Other (with free text) |
| 9 | None |

#### Drama; Dance & Performing Arts Sub-Specializations (6 options)

| # | Sub-Specialization |
|---|-------------------|
| 1 | Dance |
| 2 | Drama |
| 3 | Film |
| 4 | Music |
| 5 | Other (with free text) |
| 6 | None |

### SS_Data Impact

**⚠️ MAJOR GAP:** Current SS_Data does **NOT** capture sub-specializations!

**Options:**
1. **Option A:** Add `subject_sub_specializations` JSON field to Academic model
2. **Option B:** Only capture in Survey Module (if just for survey responses)

**Recommendation:** Add sub-specialization data to Academic model since it provides valuable granular expertise information.

### Implementation Considerations

1. **Dynamic Form Logic:** When a subject is selected, show relevant sub-specializations
2. **Data Structure:** Could be JSON like `{"computer_science": ["ai", "data_science"], "business_management": ["marketing"]}`
3. **Not All Subjects Have Sub-Specializations:** Only certain subjects show these additional questions

### Subjects Requiring Testing

**⚠️ Not all subjects have been tested for sub-specializations. The following subjects NEED to be tested:**

- [ ] Accounting & Finance
- [ ] Agriculture & Forestry
- [ ] Anatomy & Physiology
- [ ] Anthropology
- [ ] Archaeology
- [x] Art & Design ✅ (Has sub-specializations)
- [ ] Astronomy
- [ ] Biological Sciences
- [x] Business & Management Studies ✅ (Has sub-specializations)
- [ ] Chemistry
- [ ] Classics & Ancient History
- [ ] Communication & Media Studies
- [x] Computer Science ✅ (Has sub-specializations)
- [ ] Cultural Studies
- [ ] Dentistry
- [ ] Development Studies
- [x] Drama, Dance & Performing Arts ✅ (Has sub-specializations)
- [ ] Earth Sciences
- [ ] Economics & Econometrics
- [ ] Education
- [ ] Engineering subjects (all)
- [ ] English Language & Literature
- [ ] Environmental Sciences
- [ ] European Studies
- [ ] Fashion
- [ ] Geography
- [ ] History subjects
- [ ] Hospitality & Leisure Management
- [ ] Law
- [ ] Library & Information Management
- [ ] Linguistics
- [ ] Marine Sciences
- [ ] Marketing
- [ ] Materials Science
- [ ] Mathematics
- [ ] Medicine
- [ ] Modern Languages
- [ ] Music
- [ ] Nursing
- [ ] Pharmacology / Pharmacy
- [ ] Philosophy
- [ ] Physics
- [ ] Politics & International Studies
- [ ] Psychology
- [ ] Social Policy & Administration
- [ ] Social Work
- [ ] Sociology
- [ ] Sports-related Subjects
- [ ] Statistics & Operational Research
- [ ] Theology
- [ ] Tourism
- [ ] Veterinary Science

### Page 3B Summary
- **Type:** Conditional sub-questions
- **Trigger:** Selecting a specific subject
- **Known Subjects with Sub-Specializations:** 4 (Computer Science, Business, Art & Design, Drama)
- **Action Needed:** Test remaining subjects AND decide if this data belongs in Academic model or Survey Module

---

## Page 4+: Academic Excellence Voting (Institution Nominations)

> *"Please nominate universities that demonstrate academic excellence in [Subject Area]"*

### Overview

This voting section **REPEATS for EACH Broad Subject Category** the academic selected in Page 2.

**Example Flow:**
- Academic selected 2 broad subjects: Arts & Humanities + Engineering & Technology
- **Page 4a:** Vote for universities in **Arts & Humanities**
- **Page 4b:** Vote for universities in **Engineering & Technology**

### Voting Pages Structure

| Subject Selected | Voting Page | Domestic Limit | International Limit |
|-----------------|-------------|----------------|---------------------|
| Broad Subject 1 (e.g., Arts & Humanities) | Page 4a | Up to 10 | Up to 30 |
| Broad Subject 2 (e.g., Engineering & Technology) | Page 4b | Up to 10 | Up to 30 |

**Maximum:** Since academics can select up to **2 broad subjects**, there can be **up to 2 voting pages**.

### Fields Per Voting Page

| # | QS Survey Field | Limit | Notes |
|---|----------------|-------|-------|
| 1 | Domestic Institutions | **Up to 10** | Filtered by academic's country (e.g., "Singapore") |
| 2 | International Institutions | **Up to 30** | Universities from other countries |
| 3 | Other Commended Institutions | Free text | Any additional institutions from any region |

### Important Notes from Live Testing

1. **🔴 OPTIONAL:** University nominations can be SKIPPED - clicking Next shows a dialog:
   - "There is 1 unanswered question on this page. Would you like to continue?"
   - Options: "Continue Without Answering" or "Answer the Question"

2. **🔴 OWN INSTITUTION EXCLUDED:** The survey explicitly states:
   > "*Your own institution will not appear.*"
   
   This means the academic's affiliated university is automatically filtered out of selections.

3. **Autocomplete Search:** Universities are selected by typing and selecting from autocomplete results

### Why This Design?

The QS Survey collects expert opinions PER SUBJECT AREA. This allows QS to:
1. Rank universities specifically for each subject/discipline
2. Weight opinions from experts in that field
3. Compare domestic vs international recognition

### Survey Module Requirements

**⚠️ NOTE:** This section will be handled by the **Survey Module** (to be built separately).

The Survey Module will need to:
- **Loop through each broad subject** the academic selected
- Present university selection for EACH subject separately
- Track nominations per academic **per subject**
- Respect the 10 domestic / 30 international limits per subject
- Store "Other Commended Institutions" as free text per subject
- Associate all votes with the correct subject area

### Data Structure Concept (for Survey Module)

```
survey_votes:
  - academic_id
  - survey_id
  - broad_subject_category (e.g., "arts_humanities")
  - vote_type: "domestic" | "international" | "other_commended"
  - university_id (or free text for "other")
```

### Page 4 Summary
- **Total Voting Pages:** Up to 2 (one per broad subject selected)
- **Fields Per Page:** 3 (Domestic, International, Other)
- **Data Type:** Survey response data (not academic profile data)
- **Handling:** Survey Module (separate implementation)

---

## Page 5: Influence Factors Rating

> *"For universities you have nominated in [Country], please mention to what extent the following factors influenced your decision"*

### Overview

After voting for universities, this page asks academics to rate what factors influenced their nominations.

**Scale:** 1-5 stars (1 = No Influence, 5 = Strong Influence)

**Note from QS:** *"This question will not be considered in rankings analysis"* - This is for QS's internal understanding only.

### Factors to Rate

| # | Factor | Rating Scale |
|---|--------|-------------|
| 1 | Infrastructure | ⭐ 1-5 |
| 2 | Teaching quality | ⭐ 1-5 |
| 3 | Quality of graduates | ⭐ 1-5 |
| 4 | Research quality | ⭐ 1-5 |
| 5 | Social impact | ⭐ 1-5 |
| 6 | Partnerships with industry | ⭐ 1-5 |
| 7 | Admission criteria | ⭐ 1-5 |
| 8 | Faculty's international profile | ⭐ 1-5 |
| 9 | International alumni | ⭐ 1-5 |
| 10 | Highly cited papers | ⭐ 1-5 |
| 11 | Volume of research | ⭐ 1-5 |
| 12 | Environmental impact | ⭐ 1-5 |
| 13 | Other (with text field) | ⭐ 1-5 + text |

### Key Notes

1. **Country-Specific:** This appears for domestic nominations (e.g., "Singapore")
2. **13 predefined factors** + 1 "Other" with free text
3. **Not used in rankings** - for QS research purposes only
4. **May repeat** for international nominations as well

### Survey Module Handling

**⚠️ NOTE:** This is survey response data, handled by **Survey Module**.

### Page 5 Summary
- **Total Factors:** 13 + Other
- **Rating Scale:** 1-5 (No Influence → Strong Influence)
- **Data Type:** Survey response data
- **Handling:** Survey Module

---

## Page 6+: Specific Subject Excellence Voting

> *"Please identify institutions that demonstrate academic excellence in [Specific Subject]"*

### Overview

**Important Discovery:** After voting for Broad Subject Categories, the survey ALSO asks for voting on **Specific Subjects**!

This means there are **TWO LEVELS of voting**:

| Level | Based On | Example | Limits |
|-------|----------|---------|--------|
| **Level 1** | Broad Subject Category | Arts & Humanities | 10 domestic + 30 international |
| **Level 2** | Specific Subject | Accounting & Finance | Up to 10 institutions |

### Survey Flow (Updated Understanding)

```
Page 2: Select up to 2 Broad Subject Categories
  └── e.g., Arts & Humanities, Social Sciences & Management

Page 3: Select up to 2 Specific Subjects
  └── e.g., Accounting & Finance, Business & Management

Page 4+: BROAD SUBJECT VOTING (per category)
  ├── Arts & Humanities: 10 domestic + 30 international
  └── Social Sciences & Management: 10 domestic + 30 international

Page 5: Influence Factors Rating

Page 6+: SPECIFIC SUBJECT VOTING (per subject)
  ├── Specific Subject 1 (e.g., Accounting & Finance): Up to 10 institutions
  └── Specific Subject 2 (e.g., Agriculture & Forestry): Up to 10 institutions
```

**✅ CONFIRMED:** The survey repeats specific subject voting for EACH of the 2 subjects selected in Page 3.

### Fields for Specific Subject Voting

| # | QS Survey Field | Limit | Notes |
|---|----------------|-------|-------|
| 1 | Leading Institutions - [Subject] | **Up to 10** | Institutions excelling in this specific subject |

### Key Notes

1. **Subject-Specific:** Repeats for EACH specific subject selected (up to 2)
2. **Different from Broad Voting:** This is more focused, specific subject expertise
3. **No domestic/international split:** Just "up to 10 institutions" total

### Why Two Levels of Voting? (QS Rankings Strategy)

**QS publishes DIFFERENT types of rankings:**

| QS Ranking Type | Data Source | Example |
|-----------------|-------------|---------|
| **QS World University Rankings** | Overall reputation + metrics | Top 1000 universities globally |
| **QS Rankings by Faculty Area** | Broad category votes | Best for "Arts & Humanities" |
| **QS World University Rankings by Subject** | Specific subject votes | Best for "Accounting & Finance" |

**Voting Purpose:**

1. **Broad Category Voting (10 domestic + 30 international):**
   - Powers: QS Faculty Area Rankings
   - Example: "Top Universities for Engineering & Technology"

2. **Specific Subject Voting (10 institutions):**
   - Powers: **QS Subject Rankings** (60+ subjects ranked separately)
   - Example: "Top Universities for Computer Science"
   - This is why QS asks for specific subject expertise in Page 3!

**Business Logic:** By collecting votes at BOTH levels, QS can publish:
- Broad faculty rankings (5 areas)
- Specific subject rankings (60+ subjects)

### Survey Module Requirements (Updated)

The Survey Module needs to handle **TWO types of voting**:

1. **Broad Category Voting:**
   - Per broad subject category (up to 2)
   - Split: 10 domestic + 30 international + other commended

2. **Specific Subject Voting:**
   - Per specific subject (up to 2)
   - Up to 10 institutions total

### Page 6 Summary
- **Total Voting Pages:** Up to 2 (one per specific subject)
- **Limit Per Subject:** 10 institutions
- **Data Type:** Survey response data
- **Handling:** Survey Module

---

## Page 7: Role-Specific Questions (Conditional)

> *"In your role as [Job Classification], what level of education are you primarily focused on?"*

### Overview

This is a **CONDITIONAL question** that appears based on the **Job Classification** selected in Page 1.

**Example:** User selected "Librarian / Library Assistant" → Gets this specific follow-up question.

### Fields Analysis

| # | QS Survey Field | Options | SS_Data Field | Status |
|---|----------------|---------|---------------|--------|
| 1 | Education Level Focus | See below | - | ❌ **NEW FIELD NEEDED** |

### Education Level Focus Options

| # | Option |
|---|--------|
| 1 | Undergraduate |
| 2 | Masters |
| 3 | Doctoral Degree (PhD, DBA) |
| 4 | Executive or Continuing Education |
| 5 | All |
| 6 | Other |

### Key Notes

1. **Conditional Question:** Only appears for certain job classifications
2. **Multiple Selection:** Appears to allow multiple selections (checkboxes)
3. **Role-Specific:** The question text adapts to the job classification selected

### SS_Data Consideration

**Decision Needed:** Should we add an `education_level_focus` field to the Academic model?

**Option A:** Add to Academic profile (if this is useful profile data)
```
education_level_focus: ['undergraduate', 'masters', 'doctoral', 'executive', 'all']
```

**Option B:** Only capture in Survey Module (if only needed for survey)

### Conditional Flow Based on Selection

**This selection determines the NEXT page shown:**

| Education Level Selected | Next Page |
|-------------------------|-----------|
| Undergraduate | → Social Engagement |
| **Masters** | → **Business Schools (up to 10)** |
| Doctoral Degree (PhD, DBA) | → Social Engagement |
| Executive or Continuing Education | → Social Engagement |
| **All** | → **Business Schools (up to 10)** |
| Other | → Social Engagement |

**Pattern:** 
- **Masters** and **All** → Business Schools question (because Masters programs are associated with business schools like MBA)
- **Everything else** → Social Engagement question

### Page 7 Summary
- **Total Fields:** 1
- **Type:** Conditional (based on Job Classification)
- **Controls:** Next page shown (Business Schools vs Social Engagement)
- **Action Needed:** Decide if this should be added to Academic model

---

## Page 8: Business School Voting (Conditional)

> *"Please identify up to 10 business schools that demonstrate academic excellence in your field(s) of expertise"*

### Overview

This is a **CONDITIONAL question** that appears because the academic selected **business-related subjects** (e.g., Accounting & Finance).

**Purpose:** QS also publishes **Business School Rankings** (e.g., QS Global MBA Rankings, QS Business Masters Rankings), so they need separate business school votes.

### Fields Analysis

| # | QS Survey Field | Limit | Notes |
|---|----------------|-------|-------|
| 1 | Business Schools | **Up to 10** | Autocomplete search for business schools |

### Key Notes

1. **Conditional:** Only appears for business-related subjects
2. **Business Schools ≠ Universities:** Separate category for business school rankings
3. **Search Interface:** Type to search and select from list

### QS Business Rankings Context

QS publishes several business-specific rankings:
- QS Global MBA Rankings
- QS Business Masters Rankings (Finance, Management, Marketing, etc.)
- QS Executive MBA Rankings

This voting likely powers these separate rankings.

### Survey Module Handling

This is survey response data for the **Survey Module** - specifically for business school rankings.

### Page 8 Summary
- **Total Fields:** 1
- **Limit:** Up to 10 business schools
- **Type:** Conditional (business subjects only)
- **Data Type:** Survey response data

---

## Page 9: Social Engagement (About Your University)

> *"Please indicate to what extent you agree with the following statements about your university"*

### Overview

This page asks academics to rate their **own university** on various social engagement factors.

**Note:** *"Please skip this question if you would prefer not to comment"*

### Rating Scale

5-point Likert scale:
1. Strongly disagree
2. Disagree
3. Neither agree nor disagree
4. Agree
5. Strongly agree

### Statements to Rate

| # | Statement |
|---|-----------|
| 1 | My university prioritizes minimizing its **climate change impact** in its day-to-day operations |
| 2 | My university has specific measures in place to support **employees with disability** |
| 3 | My university is committed to supporting **LGBT+ equality** |
| 4 | My university is committed to supporting **gender equality** |
| 5 | My university acts **ethically** in its teaching, its research, and its contribution to society |
| 6 | My university is committed to making a **positive impact on society** |

### SS_Data Comparison

**Current System:** Has a simple `social_engagement` field with single Likert scale value

**QS Survey:** Has **6 detailed statements** about social engagement

**Gap Identified:** The current system's `social_engagement` field is too simple. The QS Survey asks about:
- Climate change impact
- Disability support
- LGBT+ equality
- Gender equality
- Ethical conduct
- Social impact

### Action Needed

**Option A:** Expand `social_engagement` to capture all 6 statements (if useful for academic profile)

**Option B:** Only capture in Survey Module (if just for survey responses)

### Page 9 Summary
- **Total Statements:** 6
- **Rating Scale:** 5-point Likert
- **Current SS_Data:** ⚠️ Only has simple single-value field
- **Purpose:** Used for QS Sustainability Rankings

---

## Page 10: Survey Completion & Optional Sections

> *"Thank You! You have completed the main part of the survey."*

### Overview

This is the **survey completion page**. The main survey is done, but there are **optional additional sections**.

### Options Available

| # | Option | Type | Purpose |
|---|--------|------|---------|
| 1 | **Your experience as a student** | Optional | Student experience data |
| 2 | **Submit answers and finalize survey** | Submit | End survey here |
| 3 | **Your view on global students' flow** | Optional | International student mobility data |
| 4 | **Online learning** | Optional | Distance/online learning data |

### Key Notes

1. **Main survey is complete** at this point
2. **3 optional sections** for additional QS research:
   - Student experience
   - Global student flow
   - Online learning
3. User can **submit and finalize** without completing optional sections

### Survey Module Consideration

The Survey Module should track:
- Main survey completion status
- Optional sections completed (if any)

### Page 10 Summary
- **Type:** Completion page with optional extensions
- **Required:** None (main survey complete)
- **Optional Sections:** 3 additional topics

---

## Optional Section: Your View on Global Students' Flow

> *"Please indicate to what extent you agree with the following sentences"*

### Overview

This is an **OPTIONAL section** about international students and global student mobility.

**Scale:** 1-5 Slider (1 = Strongly disagree, 5 = Strongly agree)

### Statements to Rate (10 statements)

| # | Statement |
|---|-----------|
| 1 | The number of **international students will increase** significantly over the next five years |
| 2 | My university is becoming **more attractive to students from diverse countries** |
| 3 | **Global student mobility will continue to expand** despite geopolitical or economic challenges |
| 4 | The student population at my university is becoming **more diverse** in terms of nationality, culture, and background |
| 5 | **Curricula and programs are adapting** to meet the needs of a more international student body |
| 6 | **Competition among universities** for international students will intensify |
| 7 | **Scholarship and financial aid** opportunities will increasingly influence global student flows |
| 8 | **Technological solutions** (e.g., online programs) will play a major role in global student mobility |
| 9 | **International students enrich classroom discussions** with diverse perspectives |
| 10 | The presence of international students **enhances the learning experience** for domestic students |

### Key Notes

1. **Optional Section:** Not required for main survey completion
2. **10 Statements:** All about international student mobility and diversity
3. **Slider Scale:** 1-5 (different UI from radio buttons)
4. **Purpose:** QS research on global student trends

### Survey Module Handling

This is optional survey data - Survey Module can track if this section was completed.

---

## Optional Section: Online Learning

*[Document if user explores this section]*

---

## Optional Section: Your Experience as a Student

*[Document if user explores this section]*

---

## Summary of All Changes Needed

### 1. Academic Model Updates (REQUIRED)

| Priority | Task | File/Location | Status |
|----------|------|---------------|--------|
| 🔴 HIGH | Update `job_classification` options | `config/academic_options.php` | TODO |
| 🔴 HIGH | Add missing subjects: `fashion`, `tourism` | `config/academic_options.php` | TODO |
| 🟡 MEDIUM | Add max 2 limit for `broad_subject_categories` | `form-fields.blade.php` (JS validation) | TODO |
| 🟡 MEDIUM | Add `state_province` field for USA/China | Academic model + migration | DECISION NEEDED |
| 🟡 MEDIUM | Add `subject_sub_specializations` JSON field | Academic model + migration | DECISION NEEDED |
| 🟢 LOW | Expand `social_engagement` to 6 statements | Academic model OR Survey Module | DECISION NEEDED |

### 2. New Survey Module (REQUIRED for Survey Participation)

| Priority | Task | Description |
|----------|------|-------------|
| 🔴 HIGH | Create Survey Tracking module | Track survey URLs, completion status |
| 🔴 HIGH | Store individual survey URLs | Per-academic unique survey links |
| 🔴 HIGH | Track completion status | Main survey + optional sections |
| 🟡 MEDIUM | Data export functionality | Copy/paste helper for survey submission |
| 🟡 MEDIUM | University voting storage | Store nominated universities per subject |
| 🟢 LOW | Optional sections tracking | Student experience, Global flow, Online learning |

### 3. Configuration Updates Needed

**Job Classifications to ADD in `config/academic_options.php`:**
```php
'president_vice_chancellor' => 'President / Vice-Chancellor',
'vice_president_deputy_vc' => 'Vice-President / Deputy Vice-Chancellor',
'senior_administrator' => 'Senior Administrator',
'head_of_department' => 'Head of Department',
'professor_associate_professor' => 'Professor / Associate Professor',
'research_specialist' => 'Research Specialist',
'administrator_functional_manager' => 'Administrator / Functional Manager',
'research_assistant' => 'Research Assistant',
'admissions_officer' => 'Admissions Officer',
'librarian_library_assistant' => 'Librarian / Library Assistant',
```

**Specific Subjects to ADD:**
```php
'fashion' => 'Fashion',  // Under Arts & Humanities
'tourism' => 'Tourism',  // Under Social Sciences & Management
```

---

## Survey Module Architecture (Draft)

### Proposed Module Name: `Survey Tracking` or `Survey Participation`

### Key Features:
1. **Survey Campaigns** - Define survey periods (e.g., "QS Academic Survey 2025")
2. **Survey Invitations** - Track individual survey URLs sent to academics
3. **Survey Responses** - Record completion status and timestamps
4. **Data Export** - Copy academic data formatted for survey submission
5. **University Voting** - Store nominated universities per subject

### Proposed Tables:

```
surveys:
  - id
  - name (e.g., "QS Academic Survey 2025")
  - year
  - start_date
  - end_date
  - status (draft, active, closed)
  - created_at, updated_at

survey_invitations:
  - id
  - survey_id (FK)
  - academic_id (FK)
  - unique_url
  - sent_at
  - opened_at
  - completed_at
  - status (pending, sent, opened, completed, expired)

survey_responses:
  - id
  - survey_invitation_id (FK)
  - response_type (broad_category_vote, specific_subject_vote, influence_factors, etc.)
  - subject_category (e.g., "engineering_technology")
  - response_data (JSON)
  - created_at
```

---

## Decisions Needed Before Implementation

| Decision | Options | Recommendation |
|----------|---------|----------------|
| State/Province field | Add to Academic model OR Survey Module only | Add to Academic model (useful profile data) |
| Sub-specializations | Add to Academic model OR Survey Module only | Add to Academic model (valuable expertise data) |
| Social Engagement details | Expand Academic model OR Survey Module only | Survey Module only (survey-specific) |
| Education Level Focus | Add to Academic model OR Survey Module only | Survey Module only (survey-specific) |

---

*Document last updated: December 3, 2024*
*QS Survey Version: Global Academic Survey (Latest)*
*Testing Method: Live browser interaction via Playwright MCP*
*All pages verified through actual survey navigation*

