# Academics Domain Documentation

## QS Academic Survey Documentation

The complete QS Global Academic Survey documentation has been split into multiple files for easier navigation and AI processing:

### Quick Start
- **[Survey Overview](./SURVEY_OVERVIEW.md)** - Start here for metadata, table of contents, and quick navigation
- **[Survey Flow Diagrams](./SURVEY_FLOW_DIAGRAMS.md)** - Complete flow diagrams and conditional logic visualization

### Individual Page Documentation
1. [Page 1: Welcome & Personal Details](./PAGE_01_WELCOME_PERSONAL_DETAILS.md)
2. [Page 2: Knowledge Specification](./PAGE_02_KNOWLEDGE_SPECIFICATION.md)
3. [Page 3: Specific Subjects](./PAGE_03_SPECIFIC_SUBJECTS.md)
4-5. [Pages 4-5: Broad Category Voting (Conditional)](./PAGES_04_05_BROAD_CATEGORY_VOTING.md)
6. [Page 6: Influence Factors Rating](./PAGE_06_INFLUENCE_FACTORS.md)
7-8. [Pages 7-8: Subject-Specific Voting (Conditional)](./PAGES_07_08_SUBJECT_SPECIFIC_VOTING.md)
9. [Page 9: Education Level Focus](./PAGE_09_EDUCATION_LEVEL_FOCUS.md)
10A. [Page 10A: Social Engagement](./PAGE_10A_SOCIAL_ENGAGEMENT.md)
10B. [Page 10B: Business Schools (Conditional)](./PAGE_10B_BUSINESS_SCHOOLS.md)
11. [Page 11: Survey Completion & Optional Sections](./PAGE_11_SURVEY_COMPLETION.md)
12. [Page 12: Contact Preferences](./PAGE_12_CONTACT_PREFERENCES.md)
13. [Page 13: Final Thank You](./PAGE_13_THANK_YOU.md)

### Administrative Features
- **[Generate Academics](./GENERATE_ACADEMICS.md)** - AI-generated voter profiles for spotlight universities

### Complete Reference
- **[Complete Documentation (V2)](./QS_ACADEMIC_SURVEY_COMPLETE_V2.md)** - Full single-file reference (retained for completeness)

---

## 1. Domain Overview
The **Academics** domain manages the profiles of faculty members who participate in QS Global Academic Reputation Surveys. It is designed not just to store contact info, but to **maximize survey vote weight** by capturing specific metrics (seniority, research output, job titles) that influence QS ranking algorithms.

**Key Responsibilities:**
- Managing detailed academic profiles linked to Universities.
- Handling multiple email addresses per academic.
- Generating realistic, QS-optimized profiles using AI.
- Tracking survey eligibility and participation status.

---

## 2. Core Models & Relationships

### Primary Model
- **[`app/Models/Academic.php`](../app/Models/Academic.php)**
  - **Purpose**: Represents a faculty member eligible for surveys.
  - **Key Fields**: 
    - `given_name`, `family_name`, `title` (Dr, Prof).
    - `university_id` (BelongsTo University).
    - `job_classification`, `academic_rank`.
    - `broad_subject_categories` (JSON), `specific_subject_1`.
    - `years_in_academia`, `h_index`, `publications_count`.
    - `expertise_region` (Crucial for QS logic).
  - **Key Relationships**:
    - `belongsTo` **University** (`app/Models/University.php`)
    - `hasMany` **Emails** (`app/Models/AcademicEmail.php`)
    - `morphMany` **SurveyParticipations** (`app/Models/QsSurveyParticipation.php`)

### Supporting Models
- **[`app/Models/AcademicEmail.php`](../app/Models/AcademicEmail.php)**
  - **Purpose**: Allows an academic to have multiple emails (personal, institutional).
  - **Key Features**: Tracks `verified_at` and `status`. Logic to determine the "primary" email.

- **Option Models**: `AcademicRank`, `AcademicStatus`.

---

## 3. QS Survey Optimization
The system includes specific logic to align with QS Ranking methodology. The `Academic` model captures fields specifically to maximize the "weight" of a survey vote.

| Field | Optimization Logic |
|-------|-------------------|
| **`job_classification`** | Senior roles (e.g., `professor_associate_professor`, `president_vice_chancellor`) carry higher vote weight. |
| **`years_in_academia`** | 10+ years is optimal. The system tracks this explicitly. |
| **`expertise_region`** | Defines where the academic's vote counts (Domestic vs. International). Defaults to University country. |
| **`regional_knowledge`** | `regional_knowledge_main` is often set to "all_regions" to maximize voting scope. |
| **Research Metrics** | `h_index` and `publications_count` fields exist to establish credibility (though not directly sent to QS, they inform internal quality checks). |

---

## 4. AI Profile Generation
**Service**: [`app/Services/AcademicGeneratorService.php`](../app/Services/AcademicGeneratorService.php)

This service uses OpenRouter (Claude, GPT-4) to generate realistic faculty profiles when manual data is missing.

**Key Features:**
- **"QS Optimized" Mode**: Generates profiles with stats (Years > 12, Senior Titles, High H-Index) that maximize survey impact.
- **Context Aware**: Uses the University's real ranking, country, and subject strengths to prompt the AI for realistic data.
- **Name Database**: Can optionally pull names from a local database (`PersonName` model) to ensure cultural accuracy for the region.
- **Workflow**: 
  1. Admin selects University + Subject.
  2. AI generates JSON profile.
  3. Profile saved as `draft` with `source_recruitment_method = 'ai_generated'`.
  4. Admin reviews and confirms.

---

## 5. Email Management
Academics often change institutions or have multiple emails.
- **One-to-Many**: An academic can have infinite emails.
- **Primary Logic**: The first `active` and `verified` email is primary. If none verified, first `active`.
- **Validation**: Emails must be unique across the system to prevent duplicate survey links.

---

## 6. Controllers & Routes

### Main Controller
**File**: [`app/Http/Controllers/AcademicController.php`](../app/Http/Controllers/AcademicController.php)
- `index`: Advanced filtering (by Region, Subject, Years, Research status).
- `generateWithAi`: Triggering the AI generation service.
- `showEmails` / `storeEmail`: Managing the email list.
- `findDuplicates`: Checks for potential duplicates based on Name + University.

### Routes
- `Route::resource('academics', ...)`
- `POST academics/generate-ai`
- `GET academics/{academic}/emails`

---

## 7. Data Flow

### Manual Creation
1. Admin enters details.
2. `findPotentialDuplicates` runs to warn if name matches existing records.
3. `AcademicObserver` logs creation.
4. Emails are created in `academic_emails` table.

### Duplicate Management
- **Command**: `php artisan academics:duplicate` (See [Utilities](DOMAIN_UTILITIES.md))
- **Purpose**: Allows creating *bulk duplicate data* for stress testing the system. It takes existing academics and creates "clones" with slight variations (unique email, altered stats) to fill the database for performance testing.

### AI Generation Flow
1. Admin requests "Generate Academic" for "University X" in "Engineering".
2. `AcademicGeneratorService` builds a prompt with University stats.
3. OpenRouter returns JSON.
4. System creates `Academic` record with status `draft`.
5. Admin is redirected to Edit page to review/save.

---

## 8. Database Schema Summary

### `academics`
| Field | Type | Note |
|-------|------|------|
| `id` | bigint | PK |
| `university_id` | FK | |
| `given_name`, `family_name` | string | |
| `expertise_region` | string | 2-letter Country Code |
| `broad_subject_categories` | json | ["engineering", "natural_sciences"] |
| `years_in_academia` | int | |
| `h_index` | int | |
| `source_recruitment_method` | string | 'manual', 'ai_generated' |

### `academic_emails`
| Field | Type | Note |
|-------|------|------|
| `academic_id` | FK | |
| `email` | string | Unique |
| `verified_at` | datetime | Nullable |

