# Academic Survey Wizard

> Complete reference for the 14-page QS Academic Reputation Survey wizard.

---

## Overview

| Property | Value |
|----------|-------|
| **Survey Type** | Academic |
| **Total Pages** | 14 |
| **Participant Type** | `Academic` model |
| **Model Constant** | `QsSurveyParticipation::TOTAL_ACADEMIC_SURVEY_PAGES` |

---

## Page Structure

```
┌─────────────────────────────────────────────────────────────────┐
│                    ACADEMIC SURVEY FLOW                          │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  PROFILE & SUBJECT (Pages 1-3)                                   │
│  ├── Page 1: Welcome & Personal Details                          │
│  ├── Page 2: Knowledge Specification (Region)                    │
│  └── Page 3: Specific Subjects                                   │
│                                                                   │
│  BROAD CATEGORY VOTING (Pages 4-5)                               │
│  ├── Page 4: Domestic Universities (by broad category)          │
│  └── Page 5: International Universities (by broad category)     │
│                                                                   │
│  INFLUENCE & SUBJECT VOTING (Pages 6-8)                          │
│  ├── Page 6: Influence Factors Rating                            │
│  ├── Page 7: Subject-Specific Domestic Voting                    │
│  └── Page 8: Subject-Specific International Voting               │
│                                                                   │
│  EDUCATION & SOCIAL (Pages 9-11)                                 │
│  ├── Page 9: Education Level Focus                               │
│  ├── Page 10A: Social Engagement Statements                      │
│  └── Page 10B: Business Schools (conditional)                    │
│                                                                   │
│  COMPLETION (Pages 11-14)                                        │
│  ├── Page 11: Optional Sections                                  │
│  ├── Page 12: Contact Preferences                                │
│  ├── Page 13: Final Comments                                     │
│  └── Page 14: Thank You                                          │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## Page Details

### Page 1: Welcome & Personal Details

**Purpose**: Confirm/update academic's personal information.

**Fields Captured**:
| Field | Source | Notes |
|-------|--------|-------|
| Title | Academic model | Dr, Prof, etc. |
| Given Name | Academic model | Required |
| Family Name | Academic model | Required |
| Gender | Academic model | |
| Country | Academic model | |
| State/Province | Academic model | For USA/China only |
| Job Title | Academic model | |
| Job Classification | Academic model | Affects vote weight |
| Years in Academia | Academic model | Affects vote weight |

**Flow**: Always shown → Page 2

---

### Page 2: Knowledge Specification

**Purpose**: Define academic's regional expertise for voting.

**Fields Captured**:
| Field | Source | Notes |
|-------|--------|-------|
| Regional Knowledge Main | Academic model | Primary region |
| Regional Knowledge Sub | Academic model | Sub-region |

**Options**: 
- Main regions: Africa, Americas, Asia, Europe, Oceania, All Regions
- Sub-regions: Filtered by main region selection

**Flow**: Always shown → Page 3

---

### Page 3: Specific Subjects

**Purpose**: Select academic's subject expertise.

**Fields Captured**:
| Field | Source | Notes |
|-------|--------|-------|
| Broad Subject Categories | Academic model | Max 2 categories |
| Specific Subject 1 | Academic model | Primary subject |
| Specific Subject 2 | Academic model | Secondary subject |

**Options**:
- 5 Broad Categories: Arts & Humanities, Engineering & Technology, Life Sciences & Medicine, Natural Sciences, Social Sciences & Management
- Specific subjects filtered by selected broad categories

**Flow**: Always shown → Page 4

---

### Page 4: Broad Category Voting - Domestic

**Purpose**: Vote for top domestic universities in each selected broad category.

**Features**:
- Shows universities from academic's country
- Filtered by selected broad subject categories
- Spotlight universities injected
- Up to 10 universities per category

**Data Stored**:
```json
{
  "page_4": {
    "broad_category_1": {
      "votes": [1, 5, 23, 45],
      "displayed": [1, 5, 23, 45, 67, 89, ...]
    },
    "broad_category_2": { ... }
  }
}
```

**Flow**: Always shown → Page 5

---

### Page 5: Broad Category Voting - International

**Purpose**: Vote for top international universities in each selected broad category.

**Features**:
- Shows universities from other countries
- Filtered by regional knowledge
- Spotlight universities injected
- Up to 10 universities per category

**Flow**: Always shown → Page 6

---

### Page 6: Influence Factors Rating

**Purpose**: Rate importance of various factors in university reputation.

**Factors Rated** (5-point Likert scale):
- Quality of research
- Quality of graduates
- Quality of teaching
- Employer connections
- International diversity
- Innovation
- Specialist expertise
- Social engagement

**Flow**: Always shown → Page 7

---

### Page 7: Subject-Specific Voting - Domestic

**Purpose**: Vote for top domestic universities in specific subjects.

**Features**:
- Shows universities strong in specific subjects
- Based on `specific_subject_1` and `specific_subject_2`
- Spotlight universities injected

**Flow**: Always shown → Page 8

---

### Page 8: Subject-Specific Voting - International

**Purpose**: Vote for top international universities in specific subjects.

**Features**:
- Same as Page 7 but for international universities
- Filtered by regional knowledge

**Flow**: Always shown → Page 9

---

### Page 9: Education Level Focus

**Purpose**: Indicate focus on undergraduate vs postgraduate education.

**Fields Captured**:
| Field | Options |
|-------|---------|
| Education Level Focus | Undergraduate, Postgraduate, Both equally |
| Research Activity | Boolean |
| Teaching Activity | Boolean |

**Flow**: Always shown → Page 10A (or 10B if business subject)

---

### Page 10A: Social Engagement

**Purpose**: Rate agreement with social engagement statements.

**Statements** (5-point Likert scale):
- Universities should prioritize social impact
- Environmental sustainability is important
- Diversity and inclusion matter
- Community engagement is essential
- Ethical leadership should be taught

**Flow**: Most academics → Page 11

---

### Page 10B: Business Schools (Conditional)

**Purpose**: Rate business schools specifically.

**Condition**: Only shown if:
- `broad_subject_categories` includes "Social Sciences & Management"
- OR `specific_subject` is business-related

**Fields**:
- Top business schools (domestic)
- Top business schools (international)
- MBA program quality ratings

**Flow**: Conditional → Page 11

---

### Page 11: Optional Sections

**Purpose**: Allow participation in optional follow-up sections.

**Options**:
- Sustainability survey
- Rankings feedback
- Follow-up interview

**Flow**: Always shown → Page 12

---

### Page 12: Contact Preferences

**Purpose**: Capture communication preferences.

**Fields**:
| Field | Type |
|-------|------|
| Email updates consent | Boolean |
| Research participation consent | Boolean |
| Preferred contact method | Dropdown |

**Flow**: Always shown → Page 13

---

### Page 13: Final Comments

**Purpose**: Open-ended feedback.

**Fields**:
| Field | Type |
|-------|------|
| Comments | Textarea |
| How did you hear about this survey | Dropdown |

**Flow**: Always shown → Page 14

---

### Page 14: Thank You

**Purpose**: Survey completion confirmation.

**Actions**:
- Status set to `completed`
- `completed_at` timestamp recorded
- `total_duration_seconds` calculated
- Final response snapshot created

---

## Conditional Logic Summary

| Condition | Effect |
|-----------|--------|
| Country = USA or China | Show State/Province on Page 1 |
| Business subject selected | Show Page 10B instead of/after 10A |
| Regional Knowledge = "All Regions" | Show all international universities |

---

## Vote Weight Factors

Fields captured that affect QS vote weighting:

| Field | Impact |
|-------|--------|
| Job Classification | Senior roles = higher weight |
| Years in Academia | 10+ years = higher weight |
| Research Activity | Active researchers = higher weight |
| Regional Knowledge | Determines domestic/international scope |

---

## Related Files

| Type | Path |
|------|------|
| Controller | `app/Http/Controllers/QsSurveyController.php` |
| Views | `resources/views/qs-surveys/academic-wizard/` |
| Model | `app/Models/QsSurveyParticipation.php` |

---

## Page-by-Page Documentation

For detailed field specifications, see:
- `docs/02_Domains/Academic Survey/PAGE_01_*.md` through `PAGE_14_*.md`
- `docs/02_Domains/Academic Survey/SURVEY_FLOW_DIAGRAMS.md`
