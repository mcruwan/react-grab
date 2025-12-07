# Surveys Domain Documentation

## 1. Domain Overview
The **Surveys** domain is the operational heart of the application. It manages the lifecycle of QS Academic Reputation Surveys, from defining a survey campaign to tracking individual academic participation, simulating the voting process, and capturing response data.

**Key Responsibilities:**
- Managing survey campaigns (e.g., "QS Global Academic Survey 2024").
- Tracking individual participation status (Pending -> In Progress -> Completed).
- Hosting the "Survey Wizard" that simulates the actual QS voting interface.
- Logging detailed activity (IPs, time taken, snapshots) for audit trails.
- Managing unique survey URLs for each participant.

---

## 2. Core Models & Relationships

### Primary Models
- **[`app/Models/QsSurvey.php`](../app/Models/QsSurvey.php)**
  - **Purpose**: Defines a survey campaign.
  - **Key Fields**: `name`, `type` (academic/employer), `year`, `status` (active/closed).
  - **Key Relationships**: `hasMany` Participations.

- **[`app/Models/QsSurveyParticipation.php`](../app/Models/QsSurveyParticipation.php)**
  - **Purpose**: Tracks a specific academic's journey through a survey.
  - **Key Fields**: 
    - `status`: `pending`, `in_progress`, `completed`.
    - `current_page`: Tracks wizard progress (1-10).
    - `voting_data`: JSON field storing temporary voting selections.
    - `ip_address`, `user_agent`, `started_at`, `completed_at`.
  - **Key Relationships**: 
    - `belongsTo` **Academic** (polymorphic `participant`).
    - `hasMany` **SurveyUrls**.
    - `hasMany` **ResponseSnapshots**.

### Supporting Models
- **[`app/Models/ParticipationSurveyUrl.php`](../app/Models/ParticipationSurveyUrl.php)**
  - **Purpose**: Manages the specific URLs emailed to participants.
  - **Features**: Tracks status (`active`, `used`, `broken`) and sequence.

- **[`app/Models/SurveyResponseSnapshot.php`](../app/Models/SurveyResponseSnapshot.php)**
  - **Purpose**: Immutable audit log created at key steps (e.g., page submission). Captures the state of the response to prevent data tampering disputes.

---

## 3. The Survey Wizard Workflow
The application simulates the actual QS survey experience to collect realistic data.

1.  **Start**: 
    - Route: `startAcademicSurvey` or `startAcademicSurveyWithIp`.
    - Action: Validates URL/Participant, creates `QsSurveyParticipation` if needed, sets status to `in_progress`.
    
2.  **Progression**:
    - Route: `academicWizardPage`.
    - Logic: Renders specific wizard steps (Demographics -> Regional Knowledge -> Voting -> Social Engagement).
    - **Spotlight Integration**: The "Voting" step uses `SpotlightService` to inject spotlight universities.

3.  **Completion**:
    - Route: `completeAcademicSurvey`.
    - Action: Sets status to `completed`, records `total_duration_seconds`, logs final snapshot.

---

## 4. Key Features

### IP & Security Logging
- **IP Check**: The controller includes logic (`checkIpAddress`) to verify if an IP has been used recently to prevent fraud/spam.
- **Fingerprinting**: `SurveyActivityLogger` tracks User Agent, Device Type, and Session ID.

### Survey URLs (Detailed)
The system supports **multiple survey URLs per participant** (e.g., if an original link expires or is broken).

- **Model**: `ParticipationSurveyUrl`
- **Statuses**:
  - `active`: Currently valid link.
  - `broken`: Reported as not working.
  - `expired`: Time limit exceeded.
  - `used`: Successfully used to complete the survey.
- **Sequence**: URLs have a `sequence` number; the system always identifies the "latest" URL.
- **Management**: Admins can add replacement URLs, mark old ones as broken, and track the history of all links sent to an academic.

### SurveyResponseSnapshot & Relational Data
- **Dual-Storage Strategy**:
  - **JSON (`voting_data`)**: Stores the raw, "in-progress" state of the wizard. Used for resuming sessions.
  - **Relational (`survey_university_votes`)**: Created *immediately* upon page submission via `SurveyResponseLogger`.
    - **Purpose**: Analytics and "final" data.
    - **Trigger**: When `QsSurveyController::saveVotingData` is called, it triggers `logVotingResponse()`.
    - **Models**:
      - `SurveyUniversityVote`: Individual votes for universities.
      - `SurveyDisplayedUniversity`: Which universities were shown (for bias analysis).
      - `SurveySocialResponse`: Answers to social engagement questions.

### Response Snapshots
- **Trigger**: Created whenever a wizard page is saved.
- **Data**: Stores a full copy of the `academic` profile and `voting_data` at that moment.
- **Use Case**: Auditing exactly what data was submitted and when.

---

## 5. Controllers & Routes

### Main Controller
**File**: [`app/Http/Controllers/QsSurveyController.php`](../app/Http/Controllers/QsSurveyController.php)
- **Huge Controller (~2000 lines)**: Handles both the Admin management UI and the public-facing Survey Wizard.
- **Management Methods**: `index`, `create`, `addParticipantsForm`, `participants`.
- **Wizard Methods**: `startAcademicSurvey`, `academicWizardPage`, `saveVotingData`.

### Services
- **[`app/Services/SurveyResponseLogger.php`](../app/Services/SurveyResponseLogger.php)**: Handles the logic for creating snapshots.
- **[`app/Services/SurveyActivityLogger.php`](../app/Services/SurveyActivityLogger.php)**: centralized logging for survey events.

---

## 6. Data Flow

### Adding Participants
1. Admin selects a Survey.
2. Admin selects Academics (filtering by University, Country, etc.).
3. System creates `QsSurveyParticipation` records (status: `pending`).
4. System generates `ParticipationSurveyUrl` for each.

### Taking the Survey
1. User clicks unique URL.
2. Controller validates URL -> loads Participation.
3. **Wizard Step 1**: Confirm details (updates Academic model).
4. **Wizard Step 2-N**: Voting (updates `voting_data` JSON in participation).
5. **Spotlights**: As user votes, `SpotlightExposureLog` records views.
6. **Finish**: Participation marked `completed`.

---

## 7. Database Schema Summary

### `qs_surveys`
| Field | Type | Note |
|-------|------|------|
| `id` | bigint | PK |
| `year` | int | |
| `status` | enum | active, closed, draft |

### `qs_survey_participations`
| Field | Type | Note |
|-------|------|------|
| `qs_survey_id` | FK | |
| `participant_id` | FK | Polymorphic (Academic) |
| `status` | enum | pending, in_progress, completed |
| `voting_data` | json | Temporary storage of votes |
| `current_page` | int | Progress tracking |

### `participation_survey_urls`
| Field | Type | Note |
|-------|------|------|
| `qs_survey_participation_id` | FK | |
| `url` | string | |
| `status` | enum | active, used, broken |

