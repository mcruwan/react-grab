# Glossary

> Terms, abbreviations, and concepts used throughout SS Data.

---

## A

### Academic
A faculty member profile stored in the system. Academics are the primary participants for Academic Reputation Surveys. Each academic belongs to one university.

**Model**: `App\Models\Academic`  
**Table**: `academics`

### Academic Email
An email address associated with an academic. Academics can have multiple emails, with one designated as primary.

**Model**: `App\Models\AcademicEmail`  
**Table**: `academic_emails`

### Academic Survey
The QS Academic Reputation Survey - a 14-page wizard collecting opinions from academics about university quality in their field.

### Activity Log
A polymorphic audit trail recording who did what to which record. Used for tracking changes across all major entities.

**Model**: `App\Models\ActivityLog`  
**Table**: `activity_logs`

### AI Prompt
A stored template for AI requests, managed through the AI Prompt Management System. Prompts have variables, versioning, and default models.

**Model**: `App\Models\AiPrompt`  
**Table**: `ai_prompts`

### Alpine.js
A lightweight JavaScript framework used for frontend interactivity. Used for modals, dropdowns, AJAX calls, and reactive UI components.

---

## B

### Blade
Laravel's templating engine. All frontend views are Blade templates located in `resources/views/`.

### Broad Subject Category
One of 5 high-level academic categories in the QS survey:
1. Arts & Humanities
2. Engineering & Technology
3. Life Sciences & Medicine
4. Natural Sciences
5. Social Sciences & Management

Academics select up to 2 broad categories.

---

## C

### Campaign
See **QS Survey**.

### Completeness
See **Data Completeness**.

### Conducted By
The system user who administered a survey participation. Stored as `conducted_by_user_id` on participations.

### Consent Status
An academic's or employer's consent for survey participation and data usage.

**Values**: `pending`, `granted`, `declined`, `withdrawn`

---

## D

### Data Completeness
A calculated score indicating how complete a university's profile is.

| Level | Criteria |
|-------|----------|
| `minimal` | Only name |
| `basic` | Name + country + 1 other field |
| `partial` | Basic + additional information |
| `complete` | Full profile with statistics |

Automatically calculated on save via `University::boot()`.

### Domestic Vote
A survey vote where the academic votes for a university in their own country.

---

## E

### Employer
An organization that employs graduates and participates in employer surveys.

**Model**: `App\Models\Employer`  
**Table**: `employers`

### Employer Contact
A person at an employer organization who takes the survey. Contacts inherit country from their employer.

**Model**: `App\Models\EmployerContact`  
**Table**: `employer_contacts`

### Employer Survey
The QS Employer Reputation Survey - a 23-page wizard collecting employer opinions about graduate quality.

---

## F

### Fillable
Laravel Eloquent term for fields that can be mass-assigned. Defined in model's `$fillable` array.

---

## G

### Global Academic Survey
The official name for the QS Academic Reputation Survey.

---

## I

### International Vote
A survey vote where the academic votes for a university outside their own country.

---

## J

### Job Classification
A categorization of academic positions that affects vote weight in QS surveys.

**Examples**: `Professor`, `Associate Professor`, `Department Head`, `Researcher`, `Lecturer`

Higher seniority = higher vote weight.

---

## L

### Laravel
The PHP framework SS Data is built on. Version 12.x.

### Legacy Import
A utility for migrating historical survey data from CSV files into the system.

**Model**: `App\Models\LegacySurveyData`  
**Controller**: `LegacyDataController`

---

## M

### Middleware
Laravel components that filter HTTP requests. Key middleware:
- `auth` - Requires authentication
- `super_admin` - Requires Super Admin role

### Morphic / Polymorphic
A relationship type where a model can belong to multiple other model types. Used for:
- `QsSurveyParticipation.participant` (Academic OR EmployerContact)
- `ActivityLog.subject` (Any logged model)

---

## O

### OpenRouter
The AI API gateway used for all AI features. Supports Claude, GPT-4, Gemini, and other models.

**Config**: `config/services.php` → `openrouter`

### Options
Database-driven dropdown values. All options are managed through the Settings domain and cached via `OptionsService`.

**Example tables**: `countries`, `regions`, `job_classifications`, `broad_subject_categories`

### OptionsService
The central service for retrieving all dropdown/option data. Caches results for 24 hours.

**Class**: `App\Services\OptionsService`

---

## P

### Participation
See **QS Survey Participation**.

### Participation Survey URL
A unique URL generated for each survey participation. Participants can have multiple URLs (for replacements).

**Model**: `App\Models\ParticipationSurveyUrl`  
**Table**: `participation_survey_urls`

### Polymorphic
See **Morphic / Polymorphic**.

---

## Q

### QS
Quacquarelli Symonds - the organization that publishes the QS World University Rankings.

### QS Plan
A planning document for a survey campaign with quotas and targets.

**Model**: `App\Models\QsPlan`  
**Table**: `qs_plans`

### QS Survey
A survey campaign (e.g., "Academic Survey 2025"). Contains settings and links to participations.

**Model**: `App\Models\QsSurvey`  
**Table**: `qs_surveys`

### QS Survey Participation
An individual's journey through a survey. Tracks status, current page, responses, and completion.

**Model**: `App\Models\QsSurveyParticipation`  
**Table**: `qs_survey_participations`

### Quota
A target number of survey responses for a region, country, or university. Managed through QS Planning.

---

## R

### Ranking
A university's position in a ranking system (QS, THE, ARWU).

**Model**: `App\Models\UniversityRanking`  
**Table**: `university_rankings`

### Ranking Provider
An organization that publishes university rankings.

**Examples**: `QS`, `THE` (Times Higher Education), `ARWU` (Shanghai Ranking)

**Model**: `App\Models\RankingProvider`  
**Table**: `ranking_providers`

### Regional Knowledge
An academic's area of geographic expertise. Hierarchical: Main Region → Sub-Region.

**Fields**: `regional_knowledge_main`, `regional_knowledge_sub`

### Response Snapshot
An immutable record of survey responses at a point in time. Created for audit purposes.

**Model**: `App\Models\SurveyResponseSnapshot`  
**Table**: `survey_response_snapshots`

---

## S

### Scope
A Laravel Eloquent method for reusable query constraints.

**Example**: `University::active()` filters to `status = 'active'`

### Soft Delete
A deletion method that sets `deleted_at` instead of removing the record. Allows recovery.

**Trait**: `Illuminate\Database\Eloquent\SoftDeletes`

### Specific Subject
A detailed subject within a broad category. Academics select up to 2 specific subjects.

**Examples**: "Computer Science", "Mechanical Engineering", "Philosophy"

### Spotlight
A priority university that is injected into survey voting pages.

**Model**: `App\Models\SpotlightUniversity`  
**Table**: `spotlight_universities`

### Spotlight Exposure
A log entry recording when a spotlight university was displayed to a participant.

**Model**: `App\Models\SpotlightExposureLog`  
**Table**: `spotlight_exposure_logs`

### SpotlightService
The service managing spotlight university logic.

**Class**: `App\Services\SpotlightService`

### Super Admin
The highest user role with full system access including settings, user management, and destructive operations.

### Survey Wizard
The multi-page form experience for completing a survey. Academic surveys have 14 pages; employer surveys have 23 pages.

---

## T

### Tailwind CSS
The utility-first CSS framework used for styling. Version 4.0.

### THE
Times Higher Education - a ranking provider.

---

## U

### University
A higher education institution stored in the system.

**Model**: `App\Models\University`  
**Table**: `universities`

### University Ranking
A specific ranking record for a university from a provider in a given year.

**Model**: `App\Models\UniversityRanking`  
**Table**: `university_rankings`

---

## V

### Vite
The build tool used for frontend assets. Version 7.

### Vote Weight
A multiplier applied to survey votes based on respondent characteristics. Higher seniority, more years in academia, and active research = higher weight.

### Voting Data
JSON field on `QsSurveyParticipation` that stores in-progress survey responses. Flexible structure for wizard state.

### Voting Page
A survey wizard page where participants select/vote for universities.

---

## W

### Wizard
See **Survey Wizard**.

---

## Y

### Years in Academia
An academic's total years of experience in higher education. Affects vote weight.

**Field**: `academics.years_in_academia`

---

## Abbreviations

| Abbrev. | Full Term |
|---------|-----------|
| ARWU | Academic Ranking of World Universities |
| CRUD | Create, Read, Update, Delete |
| FK | Foreign Key |
| JSON | JavaScript Object Notation |
| QS | Quacquarelli Symonds |
| RBAC | Role-Based Access Control |
| THE | Times Higher Education |
| URL | Uniform Resource Locator |

---

## Next Steps

- **[System Overview](./SYSTEM_OVERVIEW.md)**: High-level system understanding
- **[Data Model](./DATA_MODEL.md)**: Entity relationships
- **[Domain Map](./DOMAIN_MAP.md)**: How domains connect
