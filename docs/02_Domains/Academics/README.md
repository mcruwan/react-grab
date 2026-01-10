# Academics Domain

> Faculty member profiles optimized for QS Academic Reputation Surveys, with AI-powered profile generation.

---

## 1. Overview

The **Academics** domain manages faculty member profiles who participate in QS Global Academic Reputation Surveys. It is designed not just to store contact information, but to **maximize survey vote weight** by capturing specific metrics (seniority, research output, job titles) that influence QS ranking algorithms.

**Key Responsibilities:**
- Managing detailed academic profiles linked to Universities
- Handling multiple email addresses per academic
- Generating realistic, QS-optimized profiles using AI
- Tracking survey eligibility and participation status

---

## 2. Key Concepts

| Term | Definition |
|------|------------|
| **Vote Weight** | QS applies different weights to votes based on respondent seniority and experience |
| **Job Classification** | Academic's role category that affects vote weight |
| **Expertise Region** | Geographic area where academic's vote counts (determines domestic vs international) |
| **Broad Subject Category** | High-level subject area (up to 2 per academic) |
| **Primary Email** | First active verified email, or first active email if none verified |
| **QS Optimized** | Profile with characteristics that maximize survey impact |

---

## 3. Data Model

### Models

| Model | Table | Purpose |
|-------|-------|---------|
| `Academic` | `academics` | Faculty member profile |
| `AcademicEmail` | `academic_emails` | Multiple emails per academic |
| `AcademicRank` | `academic_ranks` | Rank options |
| `AcademicStatus` | `academic_statuses` | Status options |
| `JobClassification` | `job_classifications` | Job classification options |

### Key Fields - Academic

| Field | Type | Description | QS Impact |
|-------|------|-------------|-----------|
| `id` | bigint | Primary key | - |
| `given_name` | string | First name | - |
| `family_name` | string | Last name | - |
| `gender` | string | Gender | - |
| `country` | string | Country of residence | - |
| `state_province` | string | For USA/China academics | - |
| `university_id` | bigint | FK to universities | - |
| `department` | string | Academic department | - |
| `job_title` | string | Position title | - |
| `job_classification` | string | Classification category | **High** - Senior = higher weight |
| `years_in_academia` | integer | Years of experience | **High** - 10+ years optimal |
| `education_level_focus` | string | Undergrad/Postgrad focus | - |
| `regional_knowledge_main` | string | Primary expertise region | **High** - Voting scope |
| `regional_knowledge_sub` | string | Sub-region expertise | - |
| `broad_subject_categories` | json | Array of broad subjects (max 2) | **Medium** - Voting categories |
| `specific_subject_1` | string | Primary specific subject | - |
| `specific_subject_2` | string | Secondary specific subject | - |
| `research` | boolean | Active researcher | **Medium** - Research activity |
| `teaching` | boolean | Active teacher | - |
| `status` | string | Profile status | - |
| `consent_status` | string | Survey consent | - |
| `source_recruitment_method` | string | manual/ai_generated | - |
| `deleted_at` | timestamp | Soft delete | - |

### Key Fields - AcademicEmail

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `academic_id` | bigint | FK to academics |
| `email` | string | Email address (unique) |
| `status` | string | active/inactive/bounced |
| `verified_at` | datetime | Verification timestamp |

### Relationships

```
Academic
├── belongsTo → University
├── hasMany → AcademicEmail
├── morphMany → QsSurveyParticipation (as participant)
└── morphMany → ActivityLog
```

---

## 4. Features

### QS Survey Optimization

The system captures fields specifically to maximize vote weight in QS surveys.

| Factor | Optimization |
|--------|-------------|
| **Job Classification** | Senior roles (Professor, Department Head, Dean) = higher weight |
| **Years in Academia** | 10+ years is optimal |
| **Expertise Region** | Determines Domestic vs International voting |
| **Regional Knowledge** | Often set to "all_regions" to maximize voting scope |
| **Research Activity** | Active researchers carry more weight |

### AI Profile Generation

**Service**: `AcademicGeneratorService` (72KB)

Generates realistic, QS-optimized faculty profiles using OpenRouter.

**Features:**
- **QS Optimized Mode**: Generates profiles with senior titles, 12+ years experience, high metrics
- **Context Aware**: Uses university's ranking, country, and subjects for realistic data
- **Name Database**: Uses `PersonName` model for culturally accurate names
- **Draft Workflow**: AI profiles saved as `draft` for admin review

**Flow:**
1. Admin selects University + Subject
2. AI generates JSON profile via OpenRouter
3. Profile saved with `source_recruitment_method = 'ai_generated'`
4. Admin reviews on Edit page
5. Admin confirms to finalize

### Email Management

Academics can have multiple email addresses.

**Features:**
- One-to-many relationship
- Primary email logic: first `active` + `verified`, else first `active`
- Unique constraint prevents duplicate survey links
- Verification tracking

### Duplicate Detection

Finds potential duplicates based on name and university similarity.

**Command**: `php artisan academics:duplicate`

---

## 5. Routes

### Academic Management

| Method | Route | Controller@Method | Purpose |
|--------|-------|-------------------|---------|
| GET | `/academics` | `index` | List with filters |
| GET | `/academics/create` | `create` | Create form |
| POST | `/academics` | `store` | Create academic |
| GET | `/academics/{id}` | `show` | View details |
| GET | `/academics/{id}/edit` | `edit` | Edit form |
| PUT | `/academics/{id}` | `update` | Update academic |
| DELETE | `/academics/{id}` | `destroy` | Soft delete |
| POST | `/academics/{id}/restore` | `restore` | Restore deleted |

### Additional Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/academics/{id}/quick-view` | AJAX modal view |
| GET | `/academics/{id}/edit/metadata` | Metadata edit tab |
| GET | `/academics/{id}/participation` | Survey participation history |
| GET | `/academics-duplicates` | Find duplicates |
| POST | `/academics/generate-ai` | Generate with AI |
| DELETE | `/academics/{id}/discard-ai` | Discard AI-generated profile |
| GET | `/academics/{id}/analyze-profile` | Analyze profile quality |
| POST | `/academics/{id}/complete-with-ai` | Complete missing fields with AI |

### Email Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/academics/{id}/emails` | List emails |
| POST | `/academics/{id}/emails` | Add email |
| PUT | `/academics/{id}/emails/{email}` | Update email |
| DELETE | `/academics/{id}/emails/{email}` | Delete email |
| POST | `/academics/{id}/emails/{email}/set-primary` | Set as primary |
| POST | `/academics/{id}/emails/{email}/verify` | Mark verified |

---

## 6. Common Operations

### Creating an Academic

```php
$validated = $request->validate([
    'given_name' => 'required|string|max:100',
    'family_name' => 'required|string|max:100',
    'university_id' => 'required|exists:universities,id',
    'job_classification' => 'required|string',
    'years_in_academia' => 'nullable|integer|min:0',
    'broad_subject_categories' => 'nullable|array|max:2',
    // ...
]);

$academic = Academic::create($validated);

// Add email
$academic->emails()->create([
    'email' => $request->email,
    'status' => 'active',
]);
```

### Filtering Academics

```php
$academics = Academic::with('university', 'emails')
    ->byUniversity($universityId)
    ->byRegion($region)
    ->bySubject($broadCategory)
    ->byStatus('active')
    ->search($searchTerm)
    ->paginate(25);
```

### AI Generation

```php
// In controller
$result = app(AcademicGeneratorService::class)->generate([
    'university_id' => $university->id,
    'subject' => 'engineering',
    'optimize_for_qs' => true,
]);

$academic = Academic::create($result + [
    'source_recruitment_method' => 'ai_generated',
    'status' => 'draft',
]);
```

---

## 7. Connections to Other Domains

| Domain | Relationship |
|--------|--------------|
| **Universities** | Academics belong to universities |
| **Surveys** | Academics become survey participants via polymorphic relationship |
| **Settings** | Options for ranks, statuses, job classifications, regions, subjects |

---

## 8. Files Reference

| Type | Path |
|------|------|
| Model | `app/Models/Academic.php` |
| Model | `app/Models/AcademicEmail.php` |
| Controller | `app/Http/Controllers/AcademicController.php` |
| Service | `app/Services/AcademicGeneratorService.php` |
| Observer | `app/Observers/AcademicObserver.php` |
| Views | `resources/views/academics/` |
| Command | `app/Console/Commands/DuplicateAcademics.php` |

---

## 9. Permissions

| Action | Manager | Admin | Super Admin |
|--------|---------|-------|-------------|
| View | ✓ | ✓ | ✓ |
| Create | ✗ | ✓ | ✓ |
| Edit | ✗ | ✓ | ✓ |
| Delete | ✗ | ✓ | ✓ |
| AI Generate | ✗ | ✓ | ✓ |
| Manage Emails | ✗ | ✓ | ✓ |

---

## 10. Related Survey Documentation

The Academic Survey wizard documentation is located in the Surveys domain:

- **[Academic Survey Overview](../Surveys/ACADEMIC_SURVEY.md)** - Complete 14-page wizard reference
- **[Survey Flow Diagrams](./SURVEY_FLOW_DIAGRAMS.md)** - Visual flow diagrams

### Individual Page Documentation (Legacy)

For detailed page-by-page documentation, see the `Academic Survey/` folder:
- Page 1: Welcome & Personal Details
- Page 2: Knowledge Specification
- Pages 4-5: Broad Category Voting
- Pages 7-8: Subject-Specific Voting
- Page 9: Education Level Focus
- Pages 10A/10B: Social Engagement / Business Schools
- Pages 11-13: Completion & Contact Preferences
