# QS Global Academic Survey - Overview

> **📋 DOCUMENT STATUS:** This is the complete and verified documentation of the QS Global Academic Survey
> 
> **Documentation Date:** December 25, 2025
> **Documentation Method:** Page-by-page cross-checking against live Qualtrics survey
> **Status:** In Progress - Page-by-page verification

---

## Document Metadata

**Survey Type:** Academic Reputation Survey  
**Total Pages:** 13 (variable due to conditional branching)  
**Survey Purpose:** Contributes to QS World University Rankings® (30% weight)  
**Conditional Logic:** Yes - Multiple branching paths based on selections  
**Platform:** Qualtrics  
**Documentation Date:** December 25, 2025

---

## Survey Flow Overview

The Academic Survey contains multiple conditional branches and dynamic content.

📊 **For complete flow diagrams and visual representations of all conditional logic, see:**  
**[SURVEY_FLOW_DIAGRAMS.md](./SURVEY_FLOW_DIAGRAMS.md)**

This includes:
- Complete 13-page survey flow diagram
- Detailed conditional logic diagrams for all branching paths
- Dynamic filtering flow explanations

---

## Quick Navigation - Survey Pages

### Profile & Subject Selection (Pages 1-3)

1. [Page 1: Welcome & Personal Details](./PAGE_01_WELCOME_PERSONAL_DETAILS.md)
2. [Page 2: Knowledge Specification](./PAGE_02_KNOWLEDGE_SPECIFICATION.md)
3. [Page 3: Specific Subjects](./PAGE_03_SPECIFIC_SUBJECTS.md)

### Broad Category Voting (Pages 4-5, Conditional)

4-5. [Pages 4-5: Broad Category Voting (Conditional)](./PAGES_04_05_BROAD_CATEGORY_VOTING.md)

### Influence Factors (Page 6)

6. [Page 6: Influence Factors Rating](./PAGE_06_INFLUENCE_FACTORS.md)

### Subject-Specific Voting (Pages 7-8, Conditional)

7-8. [Pages 7-8: Subject-Specific Voting (Conditional)](./PAGES_07_08_SUBJECT_SPECIFIC_VOTING.md)

### Education Level & Engagement (Pages 9-10)

9. [Page 9: Education Level Focus](./PAGE_09_EDUCATION_LEVEL_FOCUS.md)
10A. [Page 10A: Social Engagement](./PAGE_10A_SOCIAL_ENGAGEMENT.md)
10B. [Page 10B: Business Schools (Conditional)](./PAGE_10B_BUSINESS_SCHOOLS.md)

### Survey Completion (Pages 11-13)

11. [Page 11: Survey Completion & Optional Sections](./PAGE_11_SURVEY_COMPLETION.md)
12. [Page 12: Contact Preferences](./PAGE_12_CONTACT_PREFERENCES.md)
13. [Page 13: Final Thank You](./PAGE_13_THANK_YOU.md)

---

## Survey Summary

### Total Pages: 13 (variable)

**Pages 1-3: Profile & Subject Selection**
- Personal details, demographics, job classification
- Regional knowledge and broad subject categories (up to 2)
- Specific subjects with conditional specializations (up to 2)

**Pages 4-5: Broad Category Voting (Conditional)**
- 0-2 voting pages based on Page 2 selections
- 10 domestic + 30 international universities per category
- Contributes 30% to QS World University Rankings

**Page 6: Influence Factors**
- 13 factors rated on 5-point scale
- Research purposes only (not used in rankings)

**Pages 7-8: Subject-Specific Voting (Conditional)**
- 0-2 voting pages based on Page 3 selections
- Up to 10 leading institutions per subject
- Contributes to QS Subject Rankings

**Pages 9-10: Education Level & Engagement**
- Education level focus (determines Page 10B visibility)
- Page 10B: Business Schools (conditional - Masters/All only)
- Page 10A: Social Engagement (all paths converge here)

**Pages 11-13: Completion**
- Survey completion with optional sections
- Contact preferences and consent
- Final thank you

---

## Key Conditional Logic Points

1. **Page 1 → Location-based fields** (USA → States, China → Provinces)
2. **Page 2 → Pages 4-5** (Broad categories determine voting pages)
3. **Page 3 → Pages 7-8** (Specific subjects determine voting pages)
4. **Page 3 → Specializations** (4 subjects trigger sub-field selections)
5. **Page 9 → Page 10B** (Masters/All only show Business Schools)

---

## Version History

### Version 2 (December 25, 2025)
- Created verified version based on live survey cross-checking
- Documented all 13 pages with conditional logic
- Split into multiple files for easier AI processing
- Separated flow diagrams into dedicated file

### Version 1 (Original)
- Initial documentation created from survey observation
- Preserved for reference

---

**Documentation Status:** In Progress - Page-by-page verification ongoing

