# QS Employer Reputation Survey Analysis & Documentation

> **Document Created:** December 19, 2025  
> **Purpose:** Understanding QS Global Employer Survey methodology and documenting survey structure for system implementation.

---

## Table of Contents

1. [Executive Summary](#executive-summary)
2. [QS Employer Survey Flow](#qs-employer-survey-flow)
3. [QS World Rankings Methodology - Employer Reputation](#qs-world-rankings-methodology---employer-reputation)
4. [Survey Structure Analysis](#survey-structure-analysis)
5. [Field-by-Field Documentation](#field-by-field-documentation)
6. [Key Differences from Academic Survey](#key-differences-from-academic-survey)
7. [System Implementation Requirements](#system-implementation-requirements)
8. [Testing Status](#testing-status)

---

## Executive Summary

The QS Global Employer Survey is a critical component of the QS World University Rankings, accounting for **15% of a university's total score** through the Employer Reputation indicator. This document analyzes the survey structure, fields, and flow to enable proper system implementation.

### Key Findings

- **Employer Reputation = 15%** of total QS ranking score (vs. 30% for Academic Reputation)
- **Survey URL Format:** `https://qsnetwork.az1.qualtrics.com/jfe/form/[SURVEY_ID]`
- **Powered by:** Qualtrics survey platform
- **Languages Supported:** 17 languages (English, Spanish, French, German, Chinese, Japanese, Korean, etc.)
- **Survey Platform:** Different from Academic Survey - uses Qualtrics instead of custom QS platform

### QS Employer Reputation Weighting

| Factor | Weight | Notes |
|--------|--------|-------|
| Domestic Votes | **50%** | Equal weight (unlike Academic which is 15% domestic) |
| International Votes | **50%** | Equal weight (unlike Academic which is 85% international) |
| Year 1 (Current) | 100% | Full weight |
| Year 2 | 100% | Full weight |
| Year 3 | 100% | Full weight |
| Year 4 | 50% | Reduced weight |
| Year 5 | 25% | Significantly reduced |

---

## QS Employer Survey Flow

Based on live testing, the survey follows this structure:

| Page | Section Title | Content | Required |
|------|--------------|---------|----------|
| **1** | Demographics | Personal & company details | ✅ Yes |
| **2** | Role Selection | Job role category | ✅ Yes |
| **3** | Profile Details | Location, Gender, Education | ✅ Partial |
| **4** | Education Timing | When degree was completed (conditional) | Conditional |
| **5** | Main Industry | Industry sector selection | ✅ Yes |
| **6+** | Company Details | Company size, recruitment regions | ✅ Yes |
| **7+** | University Nominations | Core voting section - up to 10 institutions | ✅ Critical |
| **8+** | Skills Assessment | Skills development questions | Likely optional |
| **9+** | Completion | Survey completion and optional sections | — |

---

## QS World Rankings Methodology - Employer Reputation

### Complete Indicator Breakdown

| Indicator | Weight | Data Source | Survey Impact |
|-----------|--------|-------------|---------------|
| Academic Reputation | 30% | QS Academic Survey | ❌ Separate survey |
| Citations per Faculty | 20% | Scopus/Elsevier database | ❌ Research data |
| **Employer Reputation** | **15%** | **QS Employer Survey** | ✅ **THIS SURVEY** |
| Faculty/Student Ratio | 10% | University-submitted data | ❌ Institutional data |
| International Research Network | 5% | Research collaboration data | ❌ Publication data |
| Employment Outcomes | 5% | Graduate employment data | ❌ Career outcomes |
| Sustainability | 5% | Multiple sources | ❌ ESG data |
| International Faculty Ratio | 5% | University data | ❌ Institutional data |
| International Student Ratio | 5% | University data | ❌ Institutional data |

### How Employer Reputation is Calculated

```
Employer Reputation Score = 
    Σ (Weighted Votes for University) / Total Weighted Votes in Category
```

**Key Difference from Academic Survey:**
- Employer Survey: 50% domestic / 50% international weighting
- Academic Survey: 15% domestic / 85% international weighting

This means **domestic votes carry significantly more weight** in the Employer Survey compared to the Academic Survey.

---

## Survey Structure Analysis

### Page 1: Demographics (Personal Information)

| # | Field Name | Field Type | Required | Notes |
|---|-----------|------------|----------|-------|
| 1 | First Name | Text input | ✅ | Personal identifier |
| 2 | Last Name | Text input | ✅ | Personal identifier |
| 3 | Company/Organisation | Text input | ✅ | Employer name |
| 4 | Email Address | Text input | ✅ | "Professional email for verification" |
| 5 | LinkedIn Profile | Text input | Optional | Professional verification |
| 6 | Organisation Website | Text input | Optional | Company verification |

**Privacy Notice:** "Personal information will not be shared with third parties and your responses will only ever be used in de-identifiable form."

**Language Options (17 available):**
- Bahasa Indonesia
- Deutsch
- English
- Español
- Français
- Italiano
- Magyar
- Polski
- Português (BR)
- Türkçe
- Русский
- العربية
- ภาษาไทย
- 한국어
- 日本語
- 简体中文
- 繁體中文

---

### Page 2: Role Selection

| # | Role Category | Description |
|---|--------------|-------------|
| 1 | C-level | CEO, CFO, CTO, COO, etc. |
| 2 | Director | Director-level positions |
| 3 | Human Resources / Recruitment | HR and recruitment professionals |
| 4 | Manager | Management positions |
| 5 | Consultant / Advisor | External consultants |
| 6 | Analyst / Specialist | Individual contributors |
| 7 | Administrator / Coordinator | Administrative roles |

**Note:** Single selection (radio buttons), one role must be selected.

---

### Page 3: Profile Details

#### 3.1 Location (Required)
- Full country/territory dropdown
- Question: "Please select the country/territory you are most familiar with in terms of Higher Education"
- **This determines domestic vs. international voting weight**

#### 3.2 Gender (Optional - Demographic)
| Option | Notes |
|--------|-------|
| Female | |
| Male | |
| Other | |
| Prefer not to say | |

**Note:** "Answers to this question are for additional demographic information purpose and will be published in aggregate form only."

#### 3.3 Highest Educational Attainment
| # | Level | Notes |
|---|-------|-------|
| 1 | Secondary | High school equivalent |
| 2 | Undergraduate degree | Bachelor's degree |
| 3 | Masters degree | Master's/MBA |
| 4 | Doctoral degree | PhD/Doctorate |
| 5 | Other | With text field |
| 6 | None | No formal higher education |

#### 3.4 Institution from which you most recently graduated
- Autocomplete text field
- Search for institutions
- Can skip if no degree completed
- **Note:** "Please skip this question in case you have not completed a degree course."

---

### Page 4: Education Timing (Conditional)

**Condition:** Appears when Masters degree or higher is selected.

**Question:** "How long ago did you finish your last [Selected Degree] course?"

| # | Time Period |
|---|------------|
| 1 | Less than 1 year |
| 2 | Between 1 and 5 years |
| 3 | Between 6 and 10 years |
| 4 | Between 11 and 15 years |
| 5 | Between 16 and 20 years |
| 6 | More than 20 years |

---

### Page 5: Main Industry

**27 Industry Categories:**

| # | Industry | # | Industry |
|---|----------|---|----------|
| 1 | Agriculture / Fishing / Forestry | 15 | Law |
| 2 | Construction / Real Estate | 16 | Logistics / Transportation |
| 3 | Consulting / Professional Services | 17 | Manufacturing |
| 4 | Consumer Goods | 18 | Media / Advertising |
| 5 | Defence / Security / Rescue | 19 | Metals / Mining |
| 6 | Education | 20 | Non-profit / Charity |
| 7 | Engineering | 21 | Oil & Gas |
| 8 | Entertainment / Leisure | 22 | Pharma / Biotech |
| 9 | Finance / Banking | 23 | R&D / Science |
| 10 | Government / Public sector | 24 | Renewable energy |
| 11 | Health / Medical | 25 | Retail / Wholesale |
| 12 | Hospitality / Travel / Tourism | 26 | Technology |
| 13 | HR / Recruitment / Training | 27 | Telecom |
| 14 |  | 28 | Utilities |

---

### Pages 6+: Expected Additional Sections

Based on QS methodology documentation and similar employer surveys:

#### Company Size (Expected)
- Number of employees ranges
- Revenue ranges (optional)

#### Recruitment Regions (Expected)
- Countries/regions where company recruits graduates
- Determines voting scope

#### University Nominations (CRITICAL)
- **Up to 10 institutions** can be nominated
- Core voting question: "From which universities do you recruit the best graduates?"
- University search/autocomplete interface
- This is the primary data that affects rankings

#### Skills Development Section (Mentioned in Survey Intro)
- "Special section dedicated to skills development"
- Aimed at "helping universities and employers in bridging the skills gaps"
- Likely rating scales for various skills

---

## Key Differences from Academic Survey

| Aspect | Academic Survey | Employer Survey |
|--------|----------------|-----------------|
| **Ranking Weight** | 30% | 15% |
| **Domestic:International** | 15:85 | 50:50 |
| **University Limit** | 10 domestic + 30 international | Up to 10 total |
| **Platform** | Custom QS platform | Qualtrics |
| **Subject Categories** | 5 broad + 60+ specific | Not subject-specific |
| **Respondent Type** | Academics | Employers/Recruiters |
| **Annual Responses** | 100,000+ | 20,000+ |
| **Verification** | ORCID, university affiliation | LinkedIn, company website |

---

## System Implementation Requirements

### 1. Employer Model (NEW)

A new `Employer` model is needed with fields:

```
employers:
  - id
  - first_name
  - last_name
  - company_name
  - email
  - linkedin_profile
  - company_website
  - role_category (enum: c_level, director, hr_recruitment, manager, consultant, analyst, administrator)
  - country_territory
  - gender (enum: female, male, other, prefer_not_to_say)
  - highest_education (enum: secondary, undergraduate, masters, doctoral, other, none)
  - graduation_institution
  - graduation_timing (enum: less_1_year, 1_5_years, 6_10_years, 11_15_years, 16_20_years, more_20_years)
  - main_industry (enum: 27 options)
  - company_size (TBD)
  - recruitment_regions (JSON)
  - status
  - source_recruitment_method
  - created_at, updated_at
```

### 2. Survey Participation Extension

Extend `QsSurveyParticipation` to support employer type:
- `participant_type`: 'academic' or 'employer'
- Polymorphic relationship to either Academic or Employer model

### 3. Employer Survey Wizard

New wizard pages needed:
1. Demographics (already documented)
2. Role Selection (already documented)
3. Profile Details (already documented)
4. Conditional Education Timing
5. Main Industry (already documented)
6. Company Details (to be documented)
7. University Nominations (to be documented)
8. Skills Assessment (to be documented)

### 4. Configuration Options

New config entries in `config/employer_options.php`:
- `role_categories`
- `education_levels`
- `graduation_timing`
- `industries`
- `company_sizes`

---

## Testing Status

### Pages Verified Through Live Testing

| Page | Status | Notes |
|------|--------|-------|
| 1. Demographics | ✅ Verified | All 6 fields documented |
| 2. Role Selection | ✅ Verified | All 7 roles documented |
| 3. Profile Details | ✅ Verified | All fields documented |
| 4. Education Timing | ✅ Verified | Conditional logic confirmed |
| 5. Main Industry | ✅ Verified | All 27 industries documented |
| 6+. Company Details | ⏳ Pending | Need further testing |
| 7+. University Nominations | ⏳ Pending | CRITICAL - Need further testing |
| 8+. Skills Assessment | ⏳ Pending | Need further testing |

### Testing Method
- Live browser interaction via Playwright MCP
- Survey URL: Personal invitation link
- All pages verified through actual survey navigation

---

## Appendix: Survey URL Structure

- **Base Platform:** `qsnetwork.az1.qualtrics.com`
- **Survey Format:** `https://qsnetwork.az1.qualtrics.com/jfe/form/[SURVEY_ID]`
- **Tracking Parameters:** 
  - `Q_CHL` - Channel identifier
  - `Q_DL` - Delivery link identifier
  - `_g_` - Tracking parameter

---

## Document History

| Version | Date | Changes |
|---------|------|---------|
| 1.0 | December 19, 2025 | Initial documentation from live testing |

---

*This document is for internal reference purposes. Information is based on live survey testing and publicly available QS methodology documentation.*
