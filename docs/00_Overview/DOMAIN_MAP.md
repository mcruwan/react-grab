# Domain Map

> How the domains in SS Data connect and interact with each other.

---

## Domain Overview

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                              SS DATA DOMAINS                                 │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                               │
│   PRIMARY DOMAINS (Core Business Logic)                                      │
│   ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐        │
│   │ Universities│  │  Academics  │  │  Employers  │  │   Surveys   │        │
│   │             │  │             │  │             │  │             │        │
│   │ Institution │  │   Faculty   │  │  Employer   │  │  Campaign   │        │
│   │  Registry   │  │  Profiles   │  │  Contacts   │  │  & Wizard   │        │
│   └──────┬──────┘  └──────┬──────┘  └──────┬──────┘  └──────┬──────┘        │
│          │                │                │                │                │
│          └────────────────┴────────────────┴────────────────┘                │
│                                    │                                         │
│                                    ▼                                         │
│   SUPPORTING DOMAINS                                                         │
│   ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐        │
│   │  Settings   │  │  Planning   │  │    Auth     │  │  Utilities  │        │
│   │             │  │             │  │             │  │             │        │
│   │   Config    │  │   Quotas    │  │   Users     │  │  Dashboard  │        │
│   │   Options   │  │   Targets   │  │   Roles     │  │   Logging   │        │
│   └─────────────┘  └─────────────┘  └─────────────┘  └─────────────┘        │
│                                                                               │
└─────────────────────────────────────────────────────────────────────────────┘
```

---

## Domain Interactions

### Universities → Other Domains

```
Universities
    │
    ├──► Academics
    │    • Academics belong to a University
    │    • University provides institutional context
    │
    ├──► Surveys
    │    • Universities appear in voting pages
    │    • SpotlightUniversity links surveys to priority universities
    │    • Votes are cast FOR universities
    │
    ├──► Rankings
    │    • UniversityRanking stores provider rankings
    │    • Multiple providers (QS, THE, ARWU) per university
    │
    └──► Planning
         • QsPlanUniversity pre-selects universities for quotas
```

### Academics → Other Domains

```
Academics
    │
    ├──► Universities
    │    • Each Academic belongs to one University
    │    • university_id foreign key
    │
    ├──► Surveys
    │    • Academics become survey participants
    │    • QsSurveyParticipation (polymorphic)
    │    • Progress through 14-page wizard
    │
    └──► Settings
         • Job classifications from options
         • Regions from options
         • Subjects from options
```

### Employers → Other Domains

```
Employers
    │
    ├──► EmployerContacts
    │    • Each Employer has many contacts
    │    • Contact inherits country from Employer
    │
    ├──► Surveys
    │    • Contacts become survey participants
    │    • QsSurveyParticipation (polymorphic)
    │    • Progress through 23-page wizard
    │
    └──► Settings
         • Industries from options
         • Company sizes from options
```

### Surveys → Other Domains

```
Surveys
    │
    ├──► Universities
    │    • Voting is FOR universities
    │    • Spotlight system injects priority universities
    │    • SpotlightExposureLog tracks views
    │
    ├──► Academics / Employers
    │    • Polymorphic participants
    │    • Participation tracks survey progress
    │
    ├──► Planning
    │    • QsPlan sets quotas for survey
    │    • Regional and country targets
    │
    ├──► Settings
    │    • Survey options from database
    │    • AI prompts for suggestions
    │
    └──► Auth
         • conducted_by_user_id tracks who ran survey
         • Role-based access to survey management
```

### Settings → Other Domains

```
Settings
    │
    ├──► ALL DOMAINS
    │    • OptionsService provides dropdown values
    │    • Countries, regions, subjects, etc.
    │
    ├──► AI Features
    │    • AiPrompt stores prompt templates
    │    • AiPromptService renders prompts
    │
    └──► Names Database
         • PersonName for AI profile generation
         • Cultural name accuracy
```

---

## Data Flow: Creating a Survey Participant

```
1. University exists (or is created)
   └── UniversityController::store()

2. Academic is created, linked to University
   └── AcademicController::store()
   └── academic.university_id = university.id

3. Survey campaign is created
   └── QsSurveyController::store()

4. Academic is added as participant
   └── QsSurveyController::addParticipants()
   └── Creates QsSurveyParticipation record
   └── participant_type = "App\Models\Academic"
   └── participant_id = academic.id

5. Survey URL is generated
   └── ParticipationSurveyUrl created
   └── Unique URL for this participation

6. Survey is conducted
   └── Participant accesses URL
   └── Wizard pages are rendered
   └── voting_data JSON updated per page
   └── Status: pending → in_progress → completed
```

---

## Data Flow: Survey Voting Page

```
1. Participant reaches voting page (e.g., Page 4)

2. System determines which universities to show
   ├── Based on participant's regional expertise
   ├── Based on subject category
   └── Filtered by active status

3. Spotlight universities are injected
   ├── SpotlightService::getEligibleSpotlights()
   ├── Priority universities added to list
   └── SpotlightExposureLog created

4. Participant makes selections
   ├── Up to 10 domestic universities
   └── Up to 10 international universities

5. Votes are stored
   ├── voting_data JSON updated (in-progress)
   └── SurveyUniversityVote records (on completion)
```

---

## Cross-Domain Queries

### Finding all participants for a university

```php
// Get all academics from a university who have participated in surveys
$university = University::find($id);
$participations = QsSurveyParticipation::whereHasMorph(
    'participant',
    Academic::class,
    fn($q) => $q->where('university_id', $university->id)
)->get();
```

### Finding spotlight exposure for a survey

```php
// Get all spotlight exposures for a survey
$exposures = SpotlightExposureLog::whereHas('spotlightUniversity', function($q) use ($surveyId) {
    $q->where('qs_survey_id', $surveyId);
})->with(['spotlightUniversity.university'])->get();
```

### Getting options for a dropdown

```php
// Get all active countries for a dropdown
$countries = app(OptionsService::class)->getCountries();

// Get job classifications
$classifications = app(OptionsService::class)->getJobClassifications();
```

---

## Shared Patterns Across Domains

### 1. Activity Logging

All primary domains log changes to `activity_logs`:

```php
// In Model Observer
public function updated(University $university)
{
    ActivityLog::create([
        'subject_type' => University::class,
        'subject_id' => $university->id,
        'causer_id' => auth()->id(),
        'description' => 'Updated university',
        'properties' => ['old' => $original, 'new' => $changes]
    ]);
}
```

### 2. Options Pattern

All domains use `OptionsService` for dropdowns:

```php
// Controller
$data = [
    'countries' => $this->optionsService->getCountries(),
    'regions' => $this->optionsService->getRegions(),
    'subjects' => $this->optionsService->getBroadSubjects(),
];
return view('form', $data);
```

### 3. Soft Deletes

Primary entities use soft deletes:

```php
// Models use SoftDeletes trait
use Illuminate\Database\Eloquent\SoftDeletes;

class University extends Model
{
    use SoftDeletes;
}
```

### 4. Search Scopes

Most models have search scopes:

```php
// University model
public function scopeSearch($query, $search)
{
    return $query->where('name', 'like', "%{$search}%")
                 ->orWhere('country', 'like', "%{$search}%");
}

// Usage
University::search($request->search)->paginate(25);
```

---

## Domain Responsibility Matrix

| Domain | Creates | Reads | Updates | Deletes |
|--------|---------|-------|---------|---------|
| Universities | Universities, Rankings | All | Universities, Rankings | Universities (soft) |
| Academics | Academics, Emails | Universities, Options | Academics, Emails | Academics (soft) |
| Employers | Employers, Contacts, Emails | Options | Employers, Contacts | Employers (soft) |
| Surveys | Surveys, Participations, URLs | Universities, Academics, Employers | Participations, Votes | - |
| Settings | Options, Names, Prompts | All | Options, Settings | Options |
| Planning | Plans, Quotas | Surveys, Universities | Plans, Quotas | Plans |
| Auth | Users | - | Users, Passwords | - |

---

## Key Integration Points

### 1. OptionsService (Settings → All)

The central hub for all dropdown data:

```
┌─────────────────┐
│  OptionsService │
├─────────────────┤
│ getCountries()  │──► University, Academic, Employer forms
│ getRegions()    │──► Academic, Survey wizard
│ getSubjects()   │──► Academic, Survey wizard
│ getJobClassifications() │──► Academic form
│ getIndustries() │──► Employer form
│ ... 15+ more    │
└─────────────────┘
```

### 2. SpotlightService (Surveys ↔ Universities)

Manages spotlight university injection:

```
┌─────────────────────┐
│   SpotlightService  │
├─────────────────────┤
│ getEligibleSpotlights() │──► Called during survey wizard
│ logExposure()           │──► Creates SpotlightExposureLog
│ getExposureStats()      │──► Analytics
└─────────────────────────┘
```

### 3. AiPromptService (Settings → AI Features)

Manages AI prompts used across domains:

```
┌─────────────────────┐
│   AiPromptService   │
├─────────────────────┤
│ render('key', vars) │──► University lookup, Academic generation
│ getDefaultModelId() │──► Get preferred AI model
│ createVersion()     │──► Version tracking
└─────────────────────┘
```

---

## Next Steps

- **[Data Model](./DATA_MODEL.md)**: Detailed entity definitions
- **[Glossary](./GLOSSARY.md)**: Term definitions
- **[System Architecture](../01_System/ARCHITECTURE.md)**: Technical details
