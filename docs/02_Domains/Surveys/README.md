# Surveys Domain

> Survey campaign management, multi-page wizards, participant tracking, and response logging.

---

## 1. Overview

The **Surveys** domain is the operational heart of SS Data. It manages the lifecycle of QS surveys, from campaign creation through participant tracking, the survey wizard experience, and response data capture.

**Key Responsibilities:**
- Managing survey campaigns (e.g., "QS Academic Survey 2025")
- Tracking individual participation status (pending → in_progress → completed)
- Hosting the survey wizard that simulates actual QS voting interface
- Managing unique survey URLs for each participant
- Logging detailed activity for audit trails
- Integrating spotlight universities into voting pages

---

## 2. Key Concepts

| Term | Definition |
|------|------------|
| **QS Survey** | A survey campaign with a name, type, year, and status |
| **Participation** | An individual's journey through a survey |
| **Survey Wizard** | Multi-page form experience (14 pages academic, 23 pages employer) |
| **Voting Data** | JSON field storing in-progress responses |
| **Survey URL** | Unique URL generated for each participant |
| **Spotlight** | Priority universities injected into voting pages |
| **Response Snapshot** | Immutable audit log of responses at each step |

---

## 3. Data Model

### Models

| Model | Table | Purpose |
|-------|-------|---------|
| `QsSurvey` | `qs_surveys` | Survey campaign definition |
| `QsSurveyParticipation` | `qs_survey_participations` | Participant's survey journey |
| `ParticipationSurveyUrl` | `participation_survey_urls` | Unique URLs per participant |
| `SurveyResponseSnapshot` | `survey_response_snapshots` | Immutable response audit log |
| `SurveyUniversityVote` | `survey_university_votes` | Individual vote records |
| `SurveyDisplayedUniversity` | `survey_displayed_universities` | Universities shown on pages |
| `SurveySocialResponse` | `survey_social_responses` | Social engagement answers |
| `SurveyActivityLog` | `survey_activity_logs` | Detailed event logging |

### Key Fields - QsSurvey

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

### Key Fields - QsSurveyParticipation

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
| `device_type` | string | Device category |
| `session_id` | string | Session identifier |
| `started_at` | datetime | When survey started |
| `completed_at` | datetime | When survey completed |
| `total_duration_seconds` | integer | Time to complete |
| `conducted_by_user_id` | bigint | User who administered |

### Relationships

```
QsSurvey
├── hasMany → QsSurveyParticipation
├── hasMany → SpotlightUniversity
└── hasOne → QsPlan

QsSurveyParticipation
├── belongsTo → QsSurvey
├── morphTo → participant (Academic or EmployerContact)
├── hasMany → ParticipationSurveyUrl
├── hasMany → SurveyResponseSnapshot
└── belongsTo → User (conducted_by)
```

---

## 4. Features

### Survey Types

| Type | Pages | Participants |
|------|-------|--------------|
| **Academic** | 14 pages | Academics |
| **Employer** | 23 pages | EmployerContacts |

### Participation Lifecycle

```
pending ──► in_progress ──► completed
   │              │
   │              └── User progresses through wizard
   └── Participant added, URL generated
```

### Survey URLs

Multiple URLs can exist per participant (e.g., replacement links).

**Statuses:**
- `active` - Currently valid link
- `used` - Successfully completed survey
- `broken` - Reported as not working
- `expired` - Time limit exceeded

**Features:**
- Sequence number tracks URL versions
- Admins can generate replacement URLs
- Full history maintained

### Dual Response Storage

| Storage | Purpose | When Updated |
|---------|---------|--------------|
| `voting_data` (JSON) | In-progress state, wizard resume | Every page save |
| Relational tables | Final analytics, reporting | On page submission |

**Relational Tables:**
- `survey_university_votes` - Individual university votes
- `survey_displayed_universities` - Universities shown (bias analysis)
- `survey_social_responses` - Social engagement answers

### Response Snapshots

Immutable audit log created at key steps.

**Captures:**
- Full academic/contact profile at that moment
- Complete voting_data state
- Timestamp and page number

### IP & Security Logging

- IP address tracking
- User agent fingerprinting
- Device type detection
- Session ID tracking
- Fraud prevention checks

### Spotlight Integration

Voting pages integrate with SpotlightService:
1. Get eligible spotlights for participant
2. Inject into university list
3. Log exposure when page submitted
4. Track selections

---

## 5. Routes

### Survey Management

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/qs-surveys` | List campaigns |
| GET | `/qs-surveys/create` | Create form |
| POST | `/qs-surveys` | Create campaign |
| GET | `/qs-surveys/{id}` | View details |
| GET | `/qs-surveys/{id}/edit` | Edit form |
| PUT | `/qs-surveys/{id}` | Update campaign |
| DELETE | `/qs-surveys/{id}` | Delete campaign |

### Participant Management

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/qs-surveys/{id}/participants` | List participants |
| GET | `/qs-surveys/{id}/participants/add-academics` | Add academic participants form |
| POST | `/qs-surveys/{id}/participants/store-academics` | Store academic participants |
| GET | `/qs-surveys/{id}/participants/add-employers` | Add employer participants form |
| POST | `/qs-surveys/{id}/participants/store-employers` | Store employer participants |
| DELETE | `/qs-surveys/{id}/participants/{participation}` | Remove participant |

### Survey URL Management

| Method | Route | Purpose |
|--------|-------|---------|
| POST | `/qs-surveys/{id}/participants/{p}/urls` | Add new URL |
| PATCH | `/qs-surveys/{id}/participants/{p}/urls/{url}` | Update URL status |
| DELETE | `/qs-surveys/{id}/participants/{p}/urls/{url}` | Delete URL |

### Academic Survey Wizard

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/qs-surveys/academic/{academic}/start` | Start survey |
| POST | `/qs-surveys/academic/{academic}/start-with-ip` | Start with IP logging |
| GET | `/qs-surveys/academic/{academic}/page/{page}` | Render wizard page |
| POST | `/qs-surveys/academic/{academic}/save-voting` | Save page data |
| POST | `/qs-surveys/academic/{academic}/complete` | Complete survey |

### Employer Survey Wizard

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/qs-surveys/employer/{contact}/start` | Start survey |
| GET | `/qs-surveys/employer/{contact}/page/{page}` | Render wizard page |
| POST | `/qs-surveys/employer/{contact}/save` | Save page data |
| POST | `/qs-surveys/employer/{contact}/complete` | Complete survey |

### Analytics

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/qs-surveys/{id}/analytics/email-statistics` | Email stats |
| GET | `/qs-surveys/{id}/analytics/universities` | University analytics |

---

## 6. Survey Wizard Workflow

### Academic Survey (14 Pages)

1. **Start**: Validate URL, create/update participation, set `in_progress`
2. **Page 1-3**: Profile & Subject Selection
3. **Pages 4-5**: Broad Category Voting (domestic + international)
4. **Page 6**: Influence Factors Rating
5. **Pages 7-8**: Subject-Specific Voting
6. **Page 9**: Education Level Focus
7. **Pages 10A/10B**: Social Engagement / Business Schools (conditional)
8. **Pages 11-13**: Contact Preferences
9. **Page 14**: Thank You (completion)

### Employer Survey (23 Pages)

Complex conditional flow - see [EMPLOYER_SURVEY.md](./EMPLOYER_SURVEY.md)

---

## 7. Services

| Service | Purpose |
|---------|---------|
| `SurveyResponseLogger` | Log responses to relational tables |
| `SurveyActivityLogger` | Centralized event logging |
| `SpotlightService` | Spotlight university integration |

---

## 8. Connections to Other Domains

| Domain | Relationship |
|--------|--------------|
| **Universities** | Universities appear in voting pages; spotlights injected |
| **Academics** | Academics are survey participants (polymorphic) |
| **Employers** | Employer contacts are survey participants (polymorphic) |
| **Planning** | QsPlan sets quotas for surveys |
| **Settings** | Survey options from database |

---

## 9. Files Reference

| Type | Path |
|------|------|
| Model | `app/Models/QsSurvey.php` |
| Model | `app/Models/QsSurveyParticipation.php` |
| Model | `app/Models/ParticipationSurveyUrl.php` |
| Model | `app/Models/SurveyResponseSnapshot.php` |
| Controller | `app/Http/Controllers/QsSurveyController.php` (~2000 lines) |
| Service | `app/Services/SurveyResponseLogger.php` |
| Service | `app/Services/SurveyActivityLogger.php` |
| Service | `app/Services/SpotlightService.php` |
| Views | `resources/views/qs-surveys/` (~63 files) |

---

## 10. Permissions

| Action | Manager | Admin | Super Admin |
|--------|---------|-------|-------------|
| View Surveys | ✓ | ✓ | ✓ |
| Create/Edit Surveys | ✗ | ✓ | ✓ |
| Delete Surveys | ✗ | ✗ | ✓ |
| Manage Participants | ✗ | ✓ | ✓ |
| Conduct Surveys | ✗ | ✓ | ✓ |
| View Analytics | ✓ | ✓ | ✓ |

---

## 11. Related Documentation

- **[Academic Survey](./ACADEMIC_SURVEY.md)** - Complete 14-page wizard reference
- **[Employer Survey](./EMPLOYER_SURVEY.md)** - Complete 23-page wizard reference
- **[Spotlight System](./SPOTLIGHT_SYSTEM.md)** - Priority university injection

For detailed page-by-page documentation, see:
- `docs/02_Domains/Academic Survey/` - Academic survey pages
- `docs/02_Domains/Employer Survey/` - Employer survey pages
