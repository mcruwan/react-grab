# Data Model

> Complete entity relationships and database structure for SS Data.

---

## Entity Relationship Overview

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                            CORE ENTITIES                                     │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                               │
│   ┌──────────────┐         ┌──────────────┐         ┌──────────────┐        │
│   │  University  │◄────────│   Academic   │         │   Employer   │        │
│   └──────────────┘         └──────────────┘         └──────────────┘        │
│          │                        │                        │                 │
│          │                        │                        │                 │
│          ▼                        ▼                        ▼                 │
│   ┌──────────────┐         ┌──────────────┐         ┌──────────────┐        │
│   │  University  │         │   Academic   │         │   Employer   │        │
│   │   Ranking    │         │    Email     │         │   Contact    │        │
│   └──────────────┘         └──────────────┘         └──────────────┘        │
│                                   │                        │                 │
│                                   │                        │                 │
│                                   ▼                        ▼                 │
│                            ┌─────────────────────────────────┐              │
│                            │     QsSurveyParticipation       │              │
│                            │      (polymorphic: Academic     │              │
│                            │       OR EmployerContact)       │              │
│                            └─────────────────────────────────┘              │
│                                          │                                   │
│                                          │                                   │
│                            ┌─────────────┴─────────────┐                    │
│                            ▼                           ▼                    │
│                     ┌──────────────┐           ┌──────────────┐            │
│                     │   QsSurvey   │           │ Participation │            │
│                     │  (Campaign)  │           │  SurveyUrl    │            │
│                     └──────────────┘           └──────────────┘            │
│                                                                               │
└─────────────────────────────────────────────────────────────────────────────┘
```

---

## Core Models

### University

Central institution record.

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Institution name |
| `country` | string | Country name |
| `city` | string | City location |
| `established_year` | integer | Year founded |
| `website_url` | string | Official website |
| `type` | string | Public/Private/etc |
| `status` | string | active/inactive |
| `data_source` | string | How record was created |
| `total_students` | integer | Student count |
| `total_faculty` | integer | Faculty count |
| `international_students_count` | integer | International students |
| `international_faculty_count` | integer | International faculty |
| `research_output` | string | Research description |
| `subject_strengths` | text | Strong subject areas |
| `description` | text | General description |
| `data_completeness` | enum | minimal/basic/partial/complete |
| `deleted_at` | timestamp | Soft delete |

**Relationships:**
```
University
├── hasMany → Academic
├── hasMany → UniversityRanking
├── hasMany → ActivityLog (polymorphic)
├── belongsToMany → Subject (pivot: university_subjects)
└── hasMany → SpotlightUniversity
```

---

### Academic

Faculty member profile for academic surveys.

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `given_name` | string | First name |
| `family_name` | string | Last name |
| `gender` | string | Gender |
| `country` | string | Country of residence |
| `state_province` | string | State (for USA/China) |
| `department` | string | Academic department |
| `job_title` | string | Position title |
| `job_classification` | string | Classification for vote weight |
| `university_id` | bigint | FK to universities |
| `years_in_academia` | integer | Years of experience |
| `education_level_focus` | string | Undergrad/Postgrad focus |
| `regional_knowledge_main` | string | Primary expertise region |
| `regional_knowledge_sub` | string | Sub-region expertise |
| `broad_subject_categories` | json | Array of broad subjects |
| `specific_subject_1` | string | Primary specific subject |
| `specific_subject_2` | string | Secondary specific subject |
| `research` | boolean | Active researcher |
| `teaching` | boolean | Active teacher |
| `status` | string | Status |
| `consent_status` | string | Consent for surveys |
| `deleted_at` | timestamp | Soft delete |

**Relationships:**
```
Academic
├── belongsTo → University
├── hasMany → AcademicEmail
├── morphMany → QsSurveyParticipation (as participant)
└── morphMany → ActivityLog
```

---

### Employer & EmployerContact

Employer organization and contacts for employer surveys.

**Employer:**
| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Company name |
| `country` | string | HQ country |
| `industry` | string | Industry sector |
| `size` | string | Company size |
| `website` | string | Company website |

**EmployerContact:**
| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `employer_id` | bigint | FK to employers |
| `given_name` | string | First name |
| `family_name` | string | Last name |
| `job_title` | string | Position |
| `country` | string | Auto-inherited from employer |
| `status` | string | Contact status |

**Relationships:**
```
Employer
├── hasMany → EmployerContact
└── morphMany → ActivityLog

EmployerContact
├── belongsTo → Employer
├── hasMany → EmployerContactEmail
├── morphMany → QsSurveyParticipation (as participant)
└── morphMany → ActivityLog
```

---

### QsSurvey

Survey campaign definition.

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Campaign name |
| `survey_type` | string | academic/employer |
| `year` | integer | Survey year |
| `status` | string | draft/active/closed |
| `start_date` | date | Campaign start |
| `end_date` | date | Campaign end |
| `description` | text | Campaign description |

**Relationships:**
```
QsSurvey
├── hasMany → QsSurveyParticipation
├── hasMany → SpotlightUniversity
└── hasOne → QsPlan
```

---

### QsSurveyParticipation

An individual's journey through a survey.

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `qs_survey_id` | bigint | FK to qs_surveys |
| `participant_type` | string | Polymorphic type (Academic/EmployerContact) |
| `participant_id` | bigint | Polymorphic ID |
| `status` | string | pending/in_progress/completed |
| `current_page` | integer | Current wizard page |
| `voting_data` | json | In-progress response data |
| `ip_address` | string | Respondent IP |
| `user_agent` | string | Browser info |
| `started_at` | datetime | When survey started |
| `completed_at` | datetime | When survey completed |
| `total_duration_seconds` | integer | Time to complete |

**Relationships:**
```
QsSurveyParticipation
├── belongsTo → QsSurvey
├── morphTo → participant (Academic or EmployerContact)
├── hasMany → ParticipationSurveyUrl
├── hasMany → SurveyResponseSnapshot
└── belongsTo → User (conducted_by)
```

---

### ParticipationSurveyUrl

Unique survey URLs for participants.

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `qs_survey_participation_id` | bigint | FK to participations |
| `url` | string | Unique survey URL |
| `sequence` | integer | URL version number |
| `status` | string | active/expired/used |
| `created_at` | timestamp | When generated |

---

### SpotlightUniversity

Priority universities for survey voting pages.

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `qs_survey_id` | bigint | FK to qs_surveys |
| `university_id` | bigint | FK to universities |
| `priority` | integer | Display priority |
| `is_active` | boolean | Currently active |

---

### Response Logging Tables

| Table | Purpose |
|-------|---------|
| `survey_response_snapshots` | Immutable audit log of responses at each step |
| `survey_university_votes` | Individual university votes (normalized) |
| `survey_displayed_universities` | Universities shown on voting pages |
| `survey_social_responses` | Social engagement statement responses |
| `survey_activity_logs` | Detailed event logging |
| `spotlight_exposure_logs` | Spotlight university exposure tracking |

---

## Supporting Models

### Settings & Configuration

| Model | Table | Purpose |
|-------|-------|---------|
| `AppSetting` | `app_settings` | Key-value configuration store |
| `AiPrompt` | `ai_prompts` | AI prompt templates |
| `AiPromptCategory` | `ai_prompt_categories` | Prompt categorization |
| `AiPromptVersion` | `ai_prompt_versions` | Prompt version history |
| `PersonName` | `person_names` | Names database for AI generation |

### Rankings

| Model | Table | Purpose |
|-------|-------|---------|
| `UniversityRanking` | `university_rankings` | Ranking records |
| `RankingProvider` | `ranking_providers` | QS, THE, ARWU, etc |
| `RankingMethodology` | `ranking_methodologies` | Ranking year/methodology |

### Options (Dropdown Values)

All option tables share this structure:

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Display name |
| `slug` | string | URL-safe identifier |
| `sort_order` | integer | Display order |
| `is_active` | boolean | Show in dropdowns |

**Option Tables:**
- `countries`, `regions`, `sub_regions`
- `academic_ranks`, `job_classifications`
- `broad_subject_categories`, `specific_subjects`
- `consent_statuses`, `academic_statuses`
- `employer_industries`, `company_sizes`
- And ~10 more...

---

## Planning Models

| Model | Table | Purpose |
|-------|-------|---------|
| `QsPlan` | `qs_plans` | Survey plan with quotas |
| `QsPlanRegion` | `qs_plan_regions` | Regional quotas |
| `QsPlanCountry` | `qs_plan_countries` | Country quotas |
| `QsPlanUniversity` | `qs_plan_universities` | Pre-selected universities |

---

## User & Auth

| Model | Table | Purpose |
|-------|-------|---------|
| `User` | `users` | System users |
| `ActivityLog` | `activity_logs` | Polymorphic action logging |

---

## Key Relationships Summary

```
University ─────────────────────────────────────────────┐
    │                                                    │
    ├── hasMany ─► Academic ─► hasMany ─► AcademicEmail │
    │                  │                                 │
    │                  └── morphMany ─► QsSurveyParticipation
    │                                          │
    ├── hasMany ─► UniversityRanking           │
    │                                          │
    └── hasMany ─► SpotlightUniversity         │
                        │                      │
                        └───────► QsSurvey ◄───┘
                                     │
                                     └── hasOne ─► QsPlan
                                              │
                                              ├── hasMany ─► QsPlanRegion
                                              └── hasMany ─► QsPlanCountry

Employer ──► hasMany ──► EmployerContact ──► morphMany ──► QsSurveyParticipation
```

---

## Polymorphic Relationships

### QsSurveyParticipation.participant

```php
// Can be either Academic or EmployerContact
$participation->participant; // Returns Academic or EmployerContact model

// In database:
// participant_type = "App\Models\Academic" or "App\Models\EmployerContact"
// participant_id = ID of the related model
```

### ActivityLog.subject

```php
// Can be any model that is being logged
$log->subject; // Returns University, Academic, etc.

// In database:
// subject_type = "App\Models\University"
// subject_id = ID of the related model
```

---

## Soft Deletes

These models use soft deletes (`deleted_at` column):
- `University`
- `Academic`
- `AcademicEmail`
- `Employer`
- `EmployerContact`

---

## Next Steps

- **[Domain Map](./DOMAIN_MAP.md)**: See how domains interact
- **[Database Schema](../03_Reference/DATABASE_SCHEMA.md)**: Full table definitions
- **[Models Reference](../03_Reference/MODELS.md)**: All model methods and scopes
