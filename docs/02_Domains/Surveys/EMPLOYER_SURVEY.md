# Employer Survey Wizard

> Complete reference for the 23-page QS Employer Reputation Survey wizard.

---

## Overview

| Property | Value |
|----------|-------|
| **Survey Type** | Employer |
| **Total Pages** | 23 |
| **Participant Type** | `EmployerContact` model |
| **Model Constant** | `QsSurveyParticipation::TOTAL_EMPLOYER_SURVEY_PAGES` |

---

## Page Structure

```
┌─────────────────────────────────────────────────────────────────┐
│                    EMPLOYER SURVEY FLOW                          │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  PERSONAL & COMPANY (Pages 1-6)                                  │
│  ├── Page 1: Welcome & Demographics                              │
│  ├── Page 2: Role Category                                       │
│  ├── Page 3: Management, Location & Education (conditional)     │
│  ├── Page 4: Graduation Timing (conditional)                    │
│  ├── Page 5: Main Industry                                       │
│  └── Page 6: Organisation Size                                   │
│                                                                   │
│  HIRING DECISIONS (Pages 7-9)                                    │
│  ├── Page 7: Hiring Decision Levels ★ CRITICAL BRANCHING        │
│  ├── Page 8: MBA Experience (conditional)                        │
│  └── Page 9: Regional Experience (conditional)                   │
│                                                                   │
│  UNIVERSITY NOMINATIONS (Page 10)                                │
│  └── Page 10: Top Universities (Domestic + International)       │
│                                                                   │
│  SKILLS & FUNCTIONS (Pages 11-17)                                │
│  ├── Page 11: Disciplines with Specializations                  │
│  ├── Page 12: Hiring Functions                                   │
│  ├── Page 13: Skills Importance (19 core skills)                │
│  ├── Page 14: Skills Satisfaction by Country                    │
│  ├── Page 15: Most Active Recruitment University                │
│  ├── Page 16: Skills Satisfaction by University                 │
│  └── Page 17: International Experience Value                    │
│                                                                   │
│  OCCUPATIONAL FOCUS (Pages 18-21)                                │
│  ├── Page 18: Occupational Categories (41+ options)             │
│  ├── Page 19: Occupation-Specific Skills (200+ filtered)        │
│  ├── Page 20: Skills Satisfaction by Country (filtered)         │
│  └── Page 21: Skills Satisfaction by University (filtered)      │
│                                                                   │
│  COMPLETION (Pages 22-23)                                        │
│  ├── Page 22: Contact Preferences & Consent                     │
│  └── Page 23: Thank You                                          │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## Critical Branching Points

### Page 7: Hiring Decision Levels

This page determines which subsequent pages are shown:

| Selection | Effect |
|-----------|--------|
| National level | Show Page 9 (Regional Experience) |
| International level | Show Page 9 with international options |
| Entry level only | Skip Pages 8-9 |

### Page 3-4: Education Conditional

| Condition | Effect |
|-----------|--------|
| Masters/MBA education | Show Page 4 (Graduation Timing) |
| Non-masters education | Skip Page 4 |

### Page 8: MBA Track

| Condition | Effect |
|-----------|--------|
| MBA-related role/education | Show MBA-specific questions |
| Non-MBA background | Skip MBA section |

---

## Page Summary

| Page | Title | Required | Key Fields |
|------|-------|----------|------------|
| 1 | Welcome & Demographics | Yes | Name, Gender, Country |
| 2 | Role Category | Yes | Role type selection |
| 3 | Management & Education | Conditional | Manages staff, Education level |
| 4 | Graduation Timing | Conditional | When completed masters |
| 5 | Main Industry | Yes | Industry selection |
| 6 | Organisation Size | Yes | Company size |
| 7 | Hiring Decision Levels | Yes | ★ Branching point |
| 8 | MBA Experience | Conditional | MBA programs considered |
| 9 | Regional Experience | Conditional | Recruitment regions |
| 10 | Top Universities | Yes | Domestic + International votes |
| 11 | Disciplines | Yes | With specializations |
| 12 | Hiring Functions | Yes | Functions they hire for |
| 13 | Skills Importance | Yes | 19 core skills rating |
| 14 | Skills Satisfaction (Country) | Yes | Satisfaction by country |
| 15 | Most Active University | Yes | Primary recruitment uni |
| 16 | Skills Satisfaction (Uni) | Yes | Satisfaction by university |
| 17 | International Experience | Yes | Value of intl study |
| 18 | Occupational Categories | Yes | 41+ occupation types |
| 19 | Occupation Skills | Yes | 200+ skills filtered |
| 20 | Occ Skills Sat (Country) | Yes | Filtered satisfaction |
| 21 | Occ Skills Sat (Uni) | Yes | Filtered satisfaction |
| 22 | Contact Preferences | Yes | Consent, preferences |
| 23 | Thank You | Yes | Completion |

---

## Data Storage

Unlike Academic surveys, Employer surveys store many fields directly on the `EmployerContact` model:

```php
// Fields stored on EmployerContact
'hiring_decision_levels' => 'array',
'recruitment_regions' => 'array',
'graduate_business_programs' => 'array',
'preferred_disciplines' => 'array',
'hiring_functions' => 'array',
'occupational_categories' => 'array',
'skills_importance_ratings' => 'array',
'domestic_university_votes' => 'array',
'international_university_votes' => 'array',
'skills_satisfaction_domestic' => 'array',
'occupation_skills_selected' => 'array',
```

Plus `voting_data` JSON for in-progress state.

---

## Skills Assessment (Pages 13-17)

### 19 Core Skills (Page 13)

Employers rate importance of:
1. Analytical/quantitative skills
2. Communication skills
3. Creativity/innovation
4. Critical thinking
5. Emotional intelligence
6. Entrepreneurial skills
7. Ethical awareness
8. Flexibility/adaptability
9. Foreign language proficiency
10. Industry knowledge
11. Interpersonal skills
12. Leadership
13. Problem-solving
14. Project management
15. Self-motivation
16. Strategic thinking
17. Teamwork
18. Technical skills
19. Digital/technology skills

---

## Occupational Categories (Page 18)

41+ occupation types including:
- Accounting & Finance
- Administration
- Consulting
- Data Science & Analytics
- Engineering (multiple types)
- Healthcare
- Human Resources
- IT/Technology
- Legal
- Marketing
- Operations
- Research & Development
- Sales
- And more...

---

## Related Files

| Type | Path |
|------|------|
| Controller | `app/Http/Controllers/QsSurveyController.php` |
| Views | `resources/views/qs-surveys/employer-wizard/` |
| Model | `app/Models/EmployerContact.php` |

---

## Page-by-Page Documentation

For detailed field specifications, see:
- `docs/02_Domains/Employer Survey/PAGE_01_*.md` through `PAGE_23_*.md`
- `docs/02_Domains/Employer Survey/SURVEY_FLOW_DIAGRAMS.md`
- `docs/02_Domains/Employer Survey/QS_EMPLOYER_SURVEY_COMPLETE_V2.md`
