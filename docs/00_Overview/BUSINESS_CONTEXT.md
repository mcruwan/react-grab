# Business Context

> Understanding QS Rankings, survey methodology, and why SS Data is designed the way it is.

---

## QS World University Rankings

### What Are They?

The **QS World University Rankings** are annual university rankings published by Quacquarelli Symonds (QS). They rank universities globally based on several metrics, with **academic and employer reputation** being significant components.

### Ranking Methodology

| Indicator | Weight | Source |
|-----------|--------|--------|
| Academic Reputation | 30% | Academic Survey |
| Employer Reputation | 15% | Employer Survey |
| Faculty/Student Ratio | 10% | Data submission |
| Citations per Faculty | 20% | Scopus data |
| International Faculty Ratio | 5% | Data submission |
| International Student Ratio | 5% | Data submission |
| International Research Network | 5% | Data |
| Employment Outcomes | 5% | Data |
| Sustainability | 5% | Data |

**SS Data focuses on the reputation surveys** (Academic 30% + Employer 15% = 45% of total ranking).

---

## Academic Reputation Survey

### Purpose
Collect opinions from academics worldwide about which universities excel in their field of expertise.

### Survey Structure (14 Pages)

| Pages | Section | Content |
|-------|---------|---------|
| 1-3 | Profile & Subject | Personal details, regional expertise, subject selection |
| 4-5 | Broad Category Voting | Vote for universities in broad subject areas |
| 6-8 | Influence & Subject Voting | Rate influence factors, vote in specific subjects |
| 9-11 | Education & Social | Education focus, social engagement statements |
| 12-14 | Completion | Contact preferences, optional sections, thank you |

### Vote Weighting Factors

Not all votes are equal. QS weights votes based on respondent characteristics:

| Factor | Higher Weight | Lower Weight |
|--------|---------------|--------------|
| **Job Classification** | Senior Professor, Department Head | Junior Researcher, Student |
| **Years in Academia** | 10+ years | Less than 5 years |
| **Research Activity** | Active researcher | Non-researcher |
| **Expertise Region** | Voting in known region | Voting outside expertise |

### Domestic vs International Votes

- **Domestic Vote**: Academic votes for university in their own country
- **International Vote**: Academic votes for university in another country

Both contribute to rankings but are tracked separately.

---

## Employer Reputation Survey

### Purpose
Collect opinions from employers about which universities produce the best graduates.

### Survey Structure (23 Pages)

| Section | Pages | Content |
|---------|-------|---------|
| Personal & Company | 1-4 | Demographics, education, company details |
| Hiring Decisions | 5-6 | Decision levels, recruitment regions |
| Business Programs | 7-9 | MBA-specific questions (conditional) |
| University Nominations | 10 | Top domestic and international universities |
| Skills & Functions | 11-16 | Disciplines, skills importance, satisfaction |
| Occupational Focus | 17-21 | Occupation-specific skills and ratings |
| Completion | 22-23 | Contact preferences, thank you |

### Key Conditional Logic

The employer survey has complex branching:
- MBA-track questions appear only for specific education levels
- Regional experience pages depend on hiring decision levels
- Skills satisfaction filtered by selected occupations

---

## How SS Data Supports This

### 1. Profile Optimization

SS Data captures the exact fields that affect vote weighting:

```
Academic Model Fields for QS Optimization:
├── job_classification      → Senior roles = higher weight
├── years_in_academia       → 10+ years optimal
├── regional_knowledge_main → Determines domestic/international
├── regional_knowledge_sub  → Sub-region expertise
├── broad_subject_categories → Up to 2 categories (JSON)
├── specific_subject_1      → Primary subject
├── specific_subject_2      → Secondary subject
├── research                → Boolean: active researcher
└── teaching                → Boolean: active teacher
```

### 2. Survey Simulation

The survey wizard replicates the exact QS survey experience:
- Same page structure and flow
- Same conditional logic
- Same field types and options

This allows:
- Training and familiarization
- Data collection in controlled environment
- Response validation

### 3. Spotlight System

Universities can be "spotlighted" to appear in voting pages:

```
Survey Voting Page:
├── Regular universities (from database)
├── Spotlight universities (prioritized, always shown)
└── User can vote for any displayed university
```

Spotlight exposure is logged for analytics.

### 4. Response Tracking

Every survey response is captured:

| Storage | Purpose | Example |
|---------|---------|---------|
| `voting_data` (JSON) | In-progress flexibility | `{"page_4": {"votes": [...]}}` |
| `survey_university_votes` | Completed analytics | Individual vote records |
| `survey_response_snapshots` | Audit trail | Immutable snapshots |

---

## Key Terminology

| Term | Definition |
|------|------------|
| **QS Survey** | A survey campaign (e.g., "Academic Survey 2025") |
| **Participation** | An academic/employer's journey through a survey |
| **Voting Page** | Survey page where universities are voted on |
| **Spotlight** | Priority universities shown in voting pages |
| **Domestic Vote** | Vote for university in respondent's country |
| **International Vote** | Vote for university outside respondent's country |
| **Vote Weight** | Multiplier applied based on respondent profile |
| **Broad Category** | High-level subject area (5 categories) |
| **Specific Subject** | Detailed subject within broad category |

---

## Broad Subject Categories

The QS survey uses 5 broad subject categories:

| Category | Example Subjects |
|----------|------------------|
| **Arts & Humanities** | Philosophy, History, Languages |
| **Engineering & Technology** | Computer Science, Electrical, Mechanical |
| **Life Sciences & Medicine** | Biology, Medicine, Pharmacy |
| **Natural Sciences** | Physics, Chemistry, Mathematics |
| **Social Sciences & Management** | Business, Economics, Law |

Academics select up to 2 broad categories and then specific subjects within those.

---

## Regional Structure

Expertise regions are hierarchical:

```
Regions:
├── Africa
│   ├── North Africa
│   ├── Sub-Saharan Africa
│   └── ...
├── Asia
│   ├── East Asia
│   ├── Southeast Asia
│   ├── South Asia
│   └── ...
├── Europe
│   ├── Western Europe
│   ├── Eastern Europe
│   └── ...
├── Americas
│   ├── North America
│   ├── Latin America
│   └── ...
├── Oceania
│   └── ...
└── All Regions (special case)
```

This affects which universities appear in voting pages.

---

## Why This Matters for Development

When working on SS Data, keep in mind:

1. **Field names matter**: Database fields map directly to QS survey questions
2. **Conditional logic is complex**: Survey wizard has many if/then branches
3. **Vote weight is implicit**: The system doesn't calculate weight, but stores the factors
4. **Audit is critical**: Every action must be logged for traceability
5. **Options are database-driven**: Dropdown values come from option tables, not hardcoded

---

## Next Steps

- **[Domain Map](./DOMAIN_MAP.md)**: See how system components connect
- **[Data Model](./DATA_MODEL.md)**: Explore the database structure
- **[Surveys Domain](../02_Domains/Surveys/README.md)**: Deep dive into survey mechanics
