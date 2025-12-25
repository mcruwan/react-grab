# Page 20: Skills Satisfaction by Country (Filtered)

**Survey:** QS Global Employer Survey  
**Page Number:** 20 of 23  
**Navigation:** [← Page 19](./PAGE_19_OCCUPATION_SKILLS_SELECTION.md) | [Page 21 →](./PAGE_21_SKILLS_SATISFACTION_BY_UNIVERSITY.md)

---

## Conditional Logic

⚠️ **IMPORTANT:** The skills shown on this page are dynamically filtered based on the skills selected on Page 19. Only the skills chosen on Page 19 are displayed for satisfaction rating.

---

## Context Text

"For graduates of universities in **[COUNTRY]** that you nominated in the previous section, please rate your satisfaction level with each of the skills below:"

**Note:** [COUNTRY] is dynamically populated based on the location selected on Page 3.

---

## Field Structure

**Question:** Skills Satisfaction Matrix (for selected skills)  
**Field Type:** Matrix (N skills × 3 satisfaction levels)  
**Required:** Yes (All displayed skills must be rated)  
**Layout:** Table format with skills in rows and satisfaction levels in columns

### Satisfaction Levels (Columns)

1. Not satisfied
2. Satisfied
3. Very satisfied

### Skills Display Logic

- Only skills selected on Page 19 are shown
- Skills appear in the same order as selected/displayed on Page 19
- Number of rows varies based on Page 19 selections (can be 1 to 200+ skills)

### Example (when "Account Management" and "Financial Management" are selected)

1. Account Management
2. Financial Management

**Note:** Each skill has 3 radio button options (Not satisfied, Satisfied, Very satisfied). Only one option can be selected per skill.

---

## Navigation

- **Previous:** [Page 19: Occupation-Specific Skills Selection](./PAGE_19_OCCUPATION_SKILLS_SELECTION.md)
- **Next:** [Page 21: Skills Satisfaction by University](./PAGE_21_SKILLS_SATISFACTION_BY_UNIVERSITY.md)
- **Back to Overview:** [Survey Overview](./SURVEY_OVERVIEW.md)

