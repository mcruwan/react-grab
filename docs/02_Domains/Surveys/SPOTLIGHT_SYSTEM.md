# Spotlight System

> Priority university injection into survey voting pages.

---

## Overview

The Spotlight System allows specific universities to be prioritized and injected into survey voting pages, ensuring they are seen by participants.

**Purpose:**
- Guarantee visibility for specific universities
- Track exposure and selection rates
- Control quota-based exposure limits
- Analyze spotlight effectiveness

---

## How It Works

```
┌─────────────────────────────────────────────────────────────────┐
│                    SPOTLIGHT FLOW                                │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  1. CONFIGURATION                                                │
│     Admin creates SpotlightUniversity for a survey              │
│     Sets: university, target_exposures, participant_type        │
│                                                                   │
│  2. SURVEY WIZARD                                                │
│     Participant reaches voting page                              │
│     SpotlightService.getEligibleSpotlights() called             │
│                                                                   │
│  3. ELIGIBILITY CHECK                                            │
│     ├── Is spotlight active?                                     │
│     ├── Target exposures not reached?                           │
│     ├── Not participant's own university?                       │
│     └── Not already seen by this participant?                   │
│                                                                   │
│  4. INJECTION                                                    │
│     Eligible spotlights added to university list                │
│     Classified as Domestic or International                     │
│                                                                   │
│  5. LOGGING (on page submission)                                 │
│     SpotlightExposureLog created                                │
│     current_exposures incremented                               │
│     Auto-complete if quota reached                              │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## Data Model

### SpotlightUniversity

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `qs_survey_id` | bigint | FK to survey |
| `university_id` | bigint | FK to university |
| `participant_type` | string | academic/employer/both |
| `target_exposures` | integer | Quota to reach |
| `current_exposures` | integer | Current count |
| `status` | string | active/paused/completed |
| `priority` | integer | Display priority |
| `notes` | text | Admin notes |

### SpotlightExposureLog

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `spotlight_university_id` | bigint | FK to spotlight |
| `participant_type` | string | Polymorphic type |
| `participant_id` | bigint | Polymorphic ID |
| `shown_as` | string | domestic/international |
| `was_selected` | boolean | Did participant vote for it |
| `created_at` | timestamp | Exposure time |

---

## Eligibility Rules

A spotlight is eligible for a participant if:

1. **Active**: `status = 'active'`
2. **Quota Available**: `current_exposures < target_exposures`
3. **Not Own University**: `university_id != participant.university_id`
4. **Not Already Seen**: No existing `SpotlightExposureLog` for this participant
5. **Participant Type Match**: Matches `participant_type` (academic/employer/both)

---

## Domestic vs International Classification

Spotlights are classified based on participant's country:

```php
// SpotlightService::isDomesticForAcademic()
public function isDomesticForAcademic(University $university, Academic $academic): bool
{
    $countryCode = $academic->country;
    $countryName = academic_options('countries')[$countryCode] ?? $countryCode;
    
    return $university->country === $countryCode 
        || $university->country === $countryName;
}
```

---

## Service Methods

### SpotlightService

| Method | Purpose |
|--------|---------|
| `getEligibleSpotlightsForAcademic()` | Get spotlights valid for participant |
| `getSpotlightUniversitiesForAcademic()` | Get classified as domestic/international |
| `logSpotlightExposuresForAcademic()` | Log exposures on page submission |
| `logExposure()` | Log single exposure |
| `isDomesticForAcademic()` | Classify as domestic/international |
| `getDashboardStats()` | Get analytics data |

---

## Integration with Survey Wizard

### On Voting Page Load

```php
// In QsSurveyController
$spotlightData = $this->spotlightService
    ->getSpotlightUniversitiesForAcademic($survey, $academic);

$domesticUniversities = $regularDomestic
    ->merge($spotlightData['domestic']);

$internationalUniversities = $regularInternational
    ->merge($spotlightData['international']);
```

### On Page Submission

```php
// Log exposures when user submits voting page
$this->spotlightService->logSpotlightExposuresForAcademic(
    $spotlightData['spotlights'],
    $academic
);
```

---

## Deduplication

If a spotlight university is already in the regular list:
- It appears only once (as spotlight)
- Regular entry is removed
- Spotlight gets priority positioning

---

## Auto-Completion

When `current_exposures >= target_exposures`:
- Status automatically set to `completed`
- Spotlight no longer shown to new participants
- Existing exposures remain logged

---

## Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/settings/spotlight` | List spotlights |
| GET | `/settings/spotlight/create` | Create form |
| POST | `/settings/spotlight` | Create spotlight |
| GET | `/settings/spotlight/{id}` | View details |
| GET | `/settings/spotlight/{id}/edit` | Edit form |
| PUT | `/settings/spotlight/{id}` | Update |
| DELETE | `/settings/spotlight/{id}` | Delete |
| GET | `/settings/spotlight/api/live-stats` | Live stats |
| GET | `/settings/spotlight/{id}/stats` | Spotlight stats |
| POST | `/settings/spotlight/bulk/status` | Bulk status update |

---

## Analytics

### Dashboard Stats

```php
$stats = $spotlightService->getDashboardStats($surveyId);
// Returns:
// - total_spotlights
// - active_spotlights
// - total_exposures
// - total_selections
// - selection_rate
// - completion_rate
```

### Per-Spotlight Stats

- Exposure count
- Selection count
- Selection rate (%)
- Domestic vs International breakdown
- Time-based trends

---

## Files Reference

| Type | Path |
|------|------|
| Model | `app/Models/SpotlightUniversity.php` |
| Model | `app/Models/SpotlightExposureLog.php` |
| Service | `app/Services/SpotlightService.php` |
| Controller | `app/Http/Controllers/SpotlightUniversityController.php` |
| Views | `resources/views/settings/spotlight/` |
