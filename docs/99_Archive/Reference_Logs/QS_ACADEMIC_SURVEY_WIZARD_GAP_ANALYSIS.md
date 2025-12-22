# QS Academic Survey Wizard - Gap Analysis

## Document Metadata

**Analysis Date:** December 19, 2025  
**Last Updated:** December 20, 2025  
**Reference Document:** `QS_ACADEMIC_SURVEY_COMPLETE.md`  
**Implementation Location:** `resources/views/qs-surveys/academic-wizard/`  
**Controller:** `app/Http/Controllers/QsSurveyController.php`

---

## Executive Summary

The Survey Wizard is a **copy-paste assistant** that guides users through filling out the actual QS Survey. Each wizard page:

1. **Mirrors the exact QS Survey page** being filled
2. **Provides exact data to copy and paste** into the QS Survey
3. **Guides the user 100%** - they just copy, no thinking required

### Current Status (After Refactoring)

| Metric | Count |
|--------|-------|
| QS Survey Pages | 13 |
| Wizard Pages | 13 ✅ |
| **Copy-Paste Pages (Working)** | 6 |
| **Guidance Pages (Working)** | 6 |
| **Summary Page** | 1 |
| Critical Bugs | 0 ✅ |

---

## Implementation Status

### ✅ All Critical Issues Resolved

1. **expertise_region Bug** - Fixed by using `$academic->country` with fallback to `$academic->university->country`
2. **Subject Voting Pages** - Now provide 10 domestic + 30 international universities to copy
3. **Business Schools Page** - Now provides university list and uses correct trigger (education_level_focus)
4. **Page Count** - Updated from 10 to 13 pages to match QS Survey structure
5. **Conditional Navigation** - Pages 5, 8, 10 are skipped when not applicable

---

## Page Structure (13 Pages)

| Page | Title | Type | Content | Status |
|------|-------|------|---------|--------|
| 1 | Personal Details | Copy-Paste | Profile fields to copy | ✅ Working |
| 2 | Knowledge Specification | Guidance | Region + categories to select | ✅ Working |
| 3 | Specific Subjects | Guidance | Subjects to select | ✅ Working |
| 4 | Broad Category Voting #1 | Copy-Paste | 10 domestic + 30 international universities | ✅ Working |
| 5 | Broad Category Voting #2 | Copy-Paste | Universities for 2nd category (conditional) | ✅ Working |
| 6 | Influence Factors | Guidance | 13 factors to rate | ✅ Working |
| 7 | Subject Voting #1 | Copy-Paste | 10 domestic + 30 international universities | ✅ Working |
| 8 | Subject Voting #2 | Copy-Paste | Universities for 2nd subject (conditional) | ✅ Working |
| 9 | Education Level Focus | Guidance | Education level options | ✅ Working |
| 10 | Business Schools | Copy-Paste | Business schools to nominate (conditional) | ✅ Working |
| 11 | Social Engagement | Guidance | 6 statements to rate | ✅ Working |
| 12 | Contact Preferences | Guidance | 3 contact options | ✅ Working |
| 13 | Survey Complete | Summary | Completion summary | ✅ Working |

---

## Conditional Pages

Three pages are conditionally skipped based on academic's profile:

| Page | Condition | Skip When |
|------|-----------|-----------|
| 5 | Broad Category #2 | Only 1 broad category selected |
| 8 | Subject Voting #2 | Only 1 specific subject selected |
| 10 | Business Schools | education_level_focus is not 'masters' or 'all' |

The navigation automatically skips these pages and shows a visual indicator (dashed circle) in the progress bar.

---

## Page-by-Page Details

### Page 1: Personal Details (Copy-Paste)

**QS Survey Action**: User types personal information into text fields

**Our Wizard**: Shows each field with value and Copy button

| QS Field | Our Wizard | Status |
|----------|------------|--------|
| Given Name | Copy button | ✅ |
| Family Name | Copy button | ✅ |
| Email Address | Copy button | ✅ |
| Department | Copy button | ✅ |
| Job Title | Copy button | ✅ |
| ORCID iD | Copy button | ✅ |
| Gender | Copy button | ✅ |
| Job Classification | Copy button | ✅ |
| Country/Territory | Copy button | ✅ Fixed |
| State/Province | Copy button | ✅ Fixed |
| Your Institution | Copy button | ✅ |
| Years in Academia | Copy button | ✅ |

---

### Pages 4-5: Broad Category Voting (Copy-Paste)

**QS Survey Action**: Type university names into autocomplete search fields

**Our Wizard**: Shows list of 10 domestic + 30 international universities per category

| Feature | Status |
|---------|--------|
| Domestic universities (10) | ✅ Working |
| International universities (30) | ✅ Working |
| Copy All functionality | ✅ Working |
| Progress tracking | ✅ Working |
| Excludes own institution | ✅ Working |
| Randomized order | ✅ Working |
| Spotlight university integration | ✅ Working |
| Split by category | ✅ Working |
| Conditional Page 5 | ✅ Working |

---

### Pages 7-8: Subject Voting (Copy-Paste)

**QS Survey Action**: Type university names into autocomplete search (up to 10 per subject)

**Our Wizard**: Shows 10 domestic + 30 international universities per subject

| Feature | Status |
|---------|--------|
| Universities to nominate | ✅ Provided |
| Copy buttons | ✅ Working |
| Progress tracking | ✅ Working |
| Split by subject | ✅ Working |
| Conditional Page 8 | ✅ Working |

---

### Page 10: Business Schools (Copy-Paste)

**QS Survey Action**: Type business school names into autocomplete search (up to 10)

**Our Wizard**: Shows universities to nominate as business schools

| Feature | Status |
|---------|--------|
| Business schools to nominate | ✅ Provided |
| Copy buttons | ✅ Working |
| Correct trigger | ✅ education_level_focus = 'masters' or 'all' |
| Conditional visibility | ✅ Working |

---

## Files Modified

### Controller
- `app/Http/Controllers/QsSurveyController.php`
  - ✅ Fixed expertise_region → country (with university fallback)
  - ✅ Restructured getPageData() for 13 pages
  - ✅ Added getPage4Data() through getPage13Data() methods
  - ✅ Added getBroadCategoryVotingData() helper
  - ✅ Added getSubjectVotingData() helper
  - ✅ Added getSkippablePages() for conditional navigation
  - ✅ Added findNextValidPage() for navigation
  - ✅ Added getAcademicCountryCode() helper
  - ✅ Added getAcademicCountryLabel() helper
  - ✅ Fixed Business Schools trigger condition

### Model
- `app/Models/QsSurveyParticipation.php`
  - ✅ Updated ACADEMIC_TOTAL_PAGES from 10 to 13
  - ✅ Added documentation for page structure

### Views
- `resources/views/qs-surveys/academic-wizard/layout.blade.php`
  - ✅ Added conditional page navigation
  - ✅ Added skip page indicators in progress bar
  - ✅ Updated keyboard shortcuts

- `resources/views/qs-surveys/academic-wizard/page4.blade.php`
  - ✅ Updated for single broad category voting

- `resources/views/qs-surveys/academic-wizard/page5.blade.php`
  - ✅ Created - Broad Category Voting #2

- `resources/views/qs-surveys/academic-wizard/page6.blade.php`
  - ✅ Updated - Influence Factors (moved from old page5)

- `resources/views/qs-surveys/academic-wizard/page7.blade.php`
  - ✅ Created - Subject Voting #1 with university list

- `resources/views/qs-surveys/academic-wizard/page8.blade.php`
  - ✅ Created - Subject Voting #2 with university list

- `resources/views/qs-surveys/academic-wizard/page9.blade.php`
  - ✅ Updated - Education Level Focus (moved from old page7)

- `resources/views/qs-surveys/academic-wizard/page10.blade.php`
  - ✅ Updated - Business Schools with university list

- `resources/views/qs-surveys/academic-wizard/page11.blade.php`
  - ✅ Created - Social Engagement (moved from old page9)

- `resources/views/qs-surveys/academic-wizard/page12.blade.php`
  - ✅ Created - Contact Preferences

- `resources/views/qs-surveys/academic-wizard/page13.blade.php`
  - ✅ Created - Survey Complete (moved from old page10)

---

## QS Survey vs Wizard Mapping

```
QS SURVEY PAGE                    OUR WIZARD PAGE
─────────────────────────────────────────────────────
Page 1:  Personal Details    →    Page 1  (Copy-Paste)
Page 2:  Knowledge Spec      →    Page 2  (Guidance)
Page 3:  Specific Subjects   →    Page 3  (Guidance)
Page 4:  Broad Voting #1     →    Page 4  (Copy-Paste)
Page 5:  Broad Voting #2     →    Page 5  (Copy-Paste) [Conditional]
Page 6:  Influence Factors   →    Page 6  (Guidance)
Page 7:  Subject Voting #1   →    Page 7  (Copy-Paste)
Page 8:  Subject Voting #2   →    Page 8  (Copy-Paste) [Conditional]
Page 9:  Education Level     →    Page 9  (Guidance)
Page 10: Business Schools    →    Page 10 (Copy-Paste) [Conditional]
Page 11: Social Engagement   →    Page 11 (Guidance)
Page 12: Contact Prefs       →    Page 12 (Guidance)
Page 13: Completion          →    Page 13 (Summary)
```

---

## Future Enhancements (Phase 2)

### University Subject Tagging

For more accurate subject voting, universities can be tagged with subject strengths:

1. Create `university_subjects` pivot table
2. Add AI-assisted tagging based on university name/description
3. Filter subject voting pages by tagged subjects

This is documented in the refactoring plan: `c:\Users\mcruw\.cursor\plans\qs_survey_wizard_refactoring_8a7c5328.plan.md`

---

## Testing Checklist

- [x] Page 1: Personal details display correctly with country field
- [x] Pages 4-5: Broad category voting splits correctly
- [x] Page 5 skips if only 1 category selected
- [x] Pages 7-8: Subject voting shows universities to copy
- [x] Page 8 skips if only 1 subject selected
- [x] Page 10: Business schools shows based on education level
- [x] Page 10 skips if education level not masters/all
- [x] All navigation works with conditional page skipping
- [x] Progress bar shows skipped pages with dashed indicator
