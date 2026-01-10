# Models Reference

> All Eloquent models with relationships, scopes, and key methods.

---

## Primary Models

### University

**File**: `app/Models/University.php`

| Property | Value |
|----------|-------|
| Table | `universities` |
| Traits | `HasFactory`, `SoftDeletes` |
| Observer | `UniversityObserver` |

**Relationships:**
```
├── hasMany → Academic
├── hasMany → UniversityRanking
├── hasMany → SpotlightUniversity
├── belongsToMany → Subject (pivot: university_subjects)
└── morphMany → ActivityLog
```

**Key Scopes:**
| Scope | Purpose |
|-------|---------|
| `active()` | Where status = 'active' |
| `byCountry($country)` | Filter by country |
| `byDataCompleteness($levels)` | Filter by completeness |
| `search($term)` | Search name, city, country |

**Key Methods:**
| Method | Purpose |
|--------|---------|
| `calculateDataCompleteness()` | Calculate completeness level |
| `getLatestRanking($provider)` | Get latest ranking |
| `getRankingsByProvider($provider)` | Get all rankings by provider |

---

### Academic

**File**: `app/Models/Academic.php`

| Property | Value |
|----------|-------|
| Table | `academics` |
| Traits | `HasFactory`, `SoftDeletes` |
| Observer | `AcademicObserver` |

**Relationships:**
```
├── belongsTo → University
├── hasMany → AcademicEmail
├── morphMany → QsSurveyParticipation (as participant)
└── morphMany → ActivityLog
```

**Key Scopes:**
| Scope | Purpose |
|-------|---------|
| `byUniversity($id)` | Filter by university |
| `byRegion($region)` | Filter by regional knowledge |
| `bySubject($subject)` | Filter by subject category |
| `byStatus($status)` | Filter by status |
| `search($term)` | Search name, email |

**Key Accessors:**
| Accessor | Returns |
|----------|---------|
| `full_name` | Combined given + family name |
| `primary_email` | First active verified email |

---

### Employer

**File**: `app/Models/Employer.php`

| Property | Value |
|----------|-------|
| Table | `employers` |
| Traits | `HasFactory`, `SoftDeletes` |
| Observer | `EmployerObserver` |

**Relationships:**
```
├── hasMany → EmployerContact
└── morphMany → ActivityLog
```

**Key Scopes:**
| Scope | Purpose |
|-------|---------|
| `active()` | Where status = 'active' |
| `search($term)` | Search by name |

---

### EmployerContact

**File**: `app/Models/EmployerContact.php`

| Property | Value |
|----------|-------|
| Table | `employer_contacts` |
| Traits | `HasFactory`, `SoftDeletes` |
| Observer | `EmployerContactObserver` |

**Relationships:**
```
├── belongsTo → Employer
├── belongsTo → University (graduated_from)
├── belongsTo → University (primary_recruitment)
├── hasMany → EmployerContactEmail
└── morphMany → QsSurveyParticipation (as participant)
```

**Key Accessors:**
| Accessor | Returns |
|----------|---------|
| `full_name` | Combined name |
| `primary_email` | First active email or main email |
| `country_label` | Country display name |

---

### QsSurvey

**File**: `app/Models/QsSurvey.php`

| Property | Value |
|----------|-------|
| Table | `qs_surveys` |
| Traits | `HasFactory` |

**Relationships:**
```
├── hasMany → QsSurveyParticipation
├── hasMany → SpotlightUniversity
└── hasOne → QsPlan
```

**Key Scopes:**
| Scope | Purpose |
|-------|---------|
| `active()` | Where status = 'active' |
| `academic()` | Where type = 'academic' |
| `employer()` | Where type = 'employer' |
| `forYear($year)` | Filter by year |

---

### QsSurveyParticipation

**File**: `app/Models/QsSurveyParticipation.php`

| Property | Value |
|----------|-------|
| Table | `qs_survey_participations` |
| Traits | `HasFactory` |

**Constants:**
```php
TOTAL_ACADEMIC_SURVEY_PAGES = 14
TOTAL_EMPLOYER_SURVEY_PAGES = 23
```

**Relationships:**
```
├── belongsTo → QsSurvey
├── morphTo → participant (Academic or EmployerContact)
├── belongsTo → AcademicEmail
├── hasMany → ParticipationSurveyUrl
├── hasMany → SurveyResponseSnapshot
└── belongsTo → User (conducted_by)
```

**Key Methods:**
| Method | Purpose |
|--------|---------|
| `start()` | Start the survey |
| `goToPage($page)` | Move to page |
| `complete()` | Mark completed |
| `isCompleted()` | Check if completed |
| `isInProgress()` | Check if in progress |
| `getProgressPercentage()` | Calculate % complete |

---

## Supporting Models

### AcademicEmail

**File**: `app/Models/AcademicEmail.php`

| Property | Value |
|----------|-------|
| Table | `academic_emails` |
| Traits | `HasFactory`, `SoftDeletes` |

**Relationships:**
```
└── belongsTo → Academic
```

---

### UniversityRanking

**File**: `app/Models/UniversityRanking.php`

| Property | Value |
|----------|-------|
| Table | `university_rankings` |
| Traits | `HasFactory` |

**Relationships:**
```
├── belongsTo → University
└── belongsTo → RankingProvider
```

---

### SpotlightUniversity

**File**: `app/Models/SpotlightUniversity.php`

| Property | Value |
|----------|-------|
| Table | `spotlight_universities` |
| Traits | `HasFactory` |

**Relationships:**
```
├── belongsTo → QsSurvey
├── belongsTo → University
└── hasMany → SpotlightExposureLog
```

**Key Methods:**
| Method | Purpose |
|--------|---------|
| `incrementExposure()` | Increment count, auto-complete if quota met |

---

### ParticipationSurveyUrl

**File**: `app/Models/ParticipationSurveyUrl.php`

| Property | Value |
|----------|-------|
| Table | `participation_survey_urls` |
| Traits | `HasFactory` |

**Relationships:**
```
└── belongsTo → QsSurveyParticipation
```

---

### SurveyResponseSnapshot

**File**: `app/Models/SurveyResponseSnapshot.php`

| Property | Value |
|----------|-------|
| Table | `survey_response_snapshots` |
| Traits | `HasFactory` |

**Relationships:**
```
└── belongsTo → QsSurveyParticipation
```

---

## Planning Models

### QsPlan

**File**: `app/Models/QsPlan.php`

**Relationships:**
```
├── belongsTo → QsSurvey
├── belongsTo → QsPlan (copied_from)
├── hasMany → QsPlanRegion
├── hasMany → QsPlanCountry
└── hasMany → QsPlanUniversity
```

**Key Methods:**
| Method | Purpose |
|--------|---------|
| `calculateProgress()` | Calculate current vs target |
| `copyToSurvey($survey)` | Copy plan to another survey |
| `getProgressByRegion()` | Progress breakdown by region |

---

### QsPlanCountry

**File**: `app/Models/QsPlanCountry.php`

**Relationships:**
```
├── belongsTo → QsPlan
├── belongsTo → QsPlanRegion
└── hasMany → QsPlanUniversity
```

---

## Configuration Models

### AppSetting

**File**: `app/Models/AppSetting.php`

| Property | Value |
|----------|-------|
| Table | `app_settings` |
| Traits | `HasFactory` |

**Static Methods:**
| Method | Purpose |
|--------|---------|
| `getValue($key, $default)` | Get setting value |
| `setValue($key, $value, $type)` | Set setting value |

---

### AiPrompt

**File**: `app/Models/AiPrompt.php`

**Relationships:**
```
├── belongsTo → AiPromptCategory
└── hasMany → AiPromptVersion
```

**Key Methods:**
| Method | Purpose |
|--------|---------|
| `render($variables)` | Render with variable substitution |
| `validateVariables($vars)` | Validate required variables |
| `clearCache()` | Clear prompt cache |

---

### PersonName

**File**: `app/Models/PersonName.php`

| Property | Value |
|----------|-------|
| Table | `person_names` |
| Traits | `HasFactory` |

---

## Option Models

All option models use the `OptionModel` trait.

| Model | Table |
|-------|-------|
| `Country` | `countries` |
| `Region` | `regions` |
| `Language` | `languages` |
| `AcademicRank` | `academic_ranks` |
| `JobClassification` | `job_classifications` |
| `SubjectCategory` | `subject_categories` |
| `Subject` | `subjects` |
| `UniversityType` | `university_types` |
| `UniversityStatus` | `university_statuses` |
| `AcademicStatus` | `academic_statuses` |
| `ConsentStatus` | `consent_statuses` |
| `EmailStatus` | `email_statuses` |
| `Industry` | `industries` |
| `OrganizationSize` | `organization_sizes` |
| `HiringDecisionLevel` | `hiring_decision_levels` |
| `OccupationalCategory` | `occupational_categories` |

**Common Methods (via OptionModel trait):**
| Method | Purpose |
|--------|---------|
| `scopeActive()` | Filter active only |
| `scopeOrdered()` | Order by sort_order |
| `getOptions()` | Get as key-value array |

---

## Logging Models

### ActivityLog

**File**: `app/Models/ActivityLog.php`

| Property | Value |
|----------|-------|
| Table | `activity_logs` |
| Traits | `HasFactory` |

**Relationships:**
```
├── belongsTo → User
└── morphTo → subject
```

---

### SpotlightExposureLog

**File**: `app/Models/SpotlightExposureLog.php`

**Relationships:**
```
├── belongsTo → SpotlightUniversity
└── morphTo → participant
```

---

## User Model

### User

**File**: `app/Models/User.php`

| Property | Value |
|----------|-------|
| Table | `users` |
| Traits | `HasFactory`, `Notifiable` |

**Role Methods:**
| Method | Returns |
|--------|---------|
| `isManager()` | `role === 'manager'` |
| `isAdmin()` | `role === 'admin'` |
| `isSuperAdmin()` | `role === 'super_admin'` |
