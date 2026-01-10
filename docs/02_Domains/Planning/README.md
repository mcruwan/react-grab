# Planning Domain

> Survey quotas, regional targets, and university pre-selection for QS surveys.

---

## 1. Overview

The **Planning** domain manages survey quotas and targets. Each QS Survey can have an associated plan that defines:
- Regional quotas (how many responses needed per region)
- Country quotas (how many responses needed per country)
- Pre-selected universities (which universities to target)

**Key Responsibilities:**
- Defining target quotas by region and country
- Pre-selecting universities for survey participation
- Tracking progress against quotas
- Copying plans between surveys

---

## 2. Key Concepts

| Term | Definition |
|------|------------|
| **QS Plan** | A planning document attached to a QS Survey |
| **Region** | Geographic region (Americas, Europe, Asia, etc.) with quota |
| **Country** | Individual country within a region with quota |
| **Pre-selected University** | University specifically targeted for participants |
| **Quota** | Target number of survey responses |
| **Progress** | Current count of participants from planned universities |

---

## 3. Data Model

### Models

| Model | Table | Purpose |
|-------|-------|---------|
| `QsPlan` | `qs_plans` | Plan linked to a survey |
| `QsPlanRegion` | `qs_plan_regions` | Regional quotas |
| `QsPlanCountry` | `qs_plan_countries` | Country quotas |
| `QsPlanUniversity` | `qs_plan_universities` | Pre-selected universities |

### Key Fields - QsPlan

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `qs_survey_id` | bigint | FK to qs_surveys |
| `name` | string | Plan name |
| `status` | string | draft/active/completed |
| `description` | text | Plan description |
| `notes` | text | Admin notes |
| `copied_from_id` | bigint | FK if copied from another plan |

### Key Fields - QsPlanRegion

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `qs_plan_id` | bigint | FK to qs_plans |
| `region_slug` | string | Region identifier |
| `region_name` | string | Display name |
| `target_quota` | integer | Target responses for region |

### Key Fields - QsPlanCountry

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `qs_plan_id` | bigint | FK to qs_plans |
| `qs_plan_region_id` | bigint | FK to region |
| `country_code` | string | Country code |
| `target_quota` | integer | Target responses for country |
| `is_accepted` | boolean | Suggestion accepted flag |
| `notes` | text | Notes |

### Key Fields - QsPlanUniversity

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `qs_plan_id` | bigint | FK to qs_plans |
| `qs_plan_country_id` | bigint | FK to country |
| `university_id` | bigint | FK to universities |
| `is_preselected` | boolean | Pre-selected flag |

### Relationships

```
QsPlan
├── belongsTo → QsSurvey
├── belongsTo → QsPlan (copied_from)
├── hasMany → QsPlanRegion
├── hasMany → QsPlanCountry
└── hasMany → QsPlanUniversity

QsPlanRegion
├── belongsTo → QsPlan
└── hasMany → QsPlanCountry

QsPlanCountry
├── belongsTo → QsPlan
├── belongsTo → QsPlanRegion
└── hasMany → QsPlanUniversity

QsPlanUniversity
├── belongsTo → QsPlan
├── belongsTo → QsPlanCountry
└── belongsTo → University
```

---

## 4. Features

### Plan Initialization

Plans are initialized from a QS Survey with default regional structure.

**Flow:**
1. Admin goes to survey's plan page
2. Clicks "Initialize Plan"
3. System creates QsPlan with regions
4. Admin sets quotas and adds countries

### Regional Structure

Three QS regions:
- **Americas** (North + South America)
- **Europe, Middle East & Africa**
- **Asia, Australia & New Zealand**

### Country Quotas

Countries are added to regions with individual quotas.

**Features:**
- Accept/reset suggestion workflow
- AJAX quota updates
- Progress tracking per country

### University Pre-selection

Universities can be pre-selected for targeting.

**Features:**
- Add universities to countries
- Mark as preselected
- Auto-add from university creation flow
- Search available universities

### Progress Tracking

Real-time progress calculation against quotas.

**Metrics:**
- Total quota vs current participants
- Per-region progress
- Per-country progress
- Percentage completion

### Plan Copying

Plans can be copied to other surveys.

```php
$newPlan = $existingPlan->copyToSurvey($targetSurvey, 'New Plan Name');
```

**Copies:**
- Regions with quotas
- Countries with quotas
- University selections

---

## 5. Routes

All routes are nested under `/qs-surveys/{qsSurvey}/plan/`:

### Plan Management

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/` | Show plan |
| POST | `/initialize` | Create plan |
| GET | `/edit` | Edit form |
| PUT | `/` | Update plan |
| DELETE | `/` | Delete plan |
| PATCH | `/notes` | Update notes |

### Countries Management

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/countries` | List countries |
| POST | `/countries` | Add country |
| PATCH | `/countries/{id}` | Update country |
| DELETE | `/countries/{id}` | Remove country |
| POST | `/countries/{id}/accept` | Accept suggestion |
| POST | `/countries/{id}/reset` | Reset acceptance |
| POST | `/countries/{id}/quota` | Update quota (AJAX) |

### Regions Management

| Method | Route | Purpose |
|--------|-------|---------|
| PATCH | `/regions/{id}` | Update region |
| POST | `/regions/{id}/accept-suggestions` | Accept all suggestions |
| GET | `/regions/{id}/quota-data` | Get quota data (AJAX) |

### Universities Management

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/universities` | List universities |
| GET | `/universities/search` | Search available |
| POST | `/universities` | Add university |
| PATCH | `/universities/{id}` | Update university |
| DELETE | `/universities/{id}` | Remove university |

### Progress

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/progress` | Progress dashboard |

---

## 6. Common Operations

### Initialize a Plan

```php
$plan = QsPlan::create([
    'qs_survey_id' => $survey->id,
    'name' => "Plan for {$survey->name}",
    'status' => 'draft',
]);

// Add regions
foreach (['americas', 'europe_middle_east_africa', 'asia_australia_new_zealand'] as $slug) {
    $plan->regions()->create([
        'region_slug' => $slug,
        'region_name' => get_qs_regions()[$slug],
        'target_quota' => 0,
    ]);
}
```

### Add Country to Plan

```php
$country = $plan->countries()->create([
    'qs_plan_region_id' => $region->id,
    'country_code' => 'US',
    'target_quota' => 100,
]);
```

### Add University to Plan

```php
$planUniversity = $plan->universities()->create([
    'qs_plan_country_id' => $country->id,
    'university_id' => $university->id,
    'is_preselected' => true,
]);
```

### Calculate Progress

```php
// Plan-level progress
$progress = $plan->calculateProgress();
$percentage = $plan->progress_percentage;

// Region-level progress
$regionProgress = $plan->getProgressByRegion();

// Country-level progress
$countryProgress = $country->calculateProgress();
```

---

## 7. Connections to Other Domains

| Domain | Relationship |
|--------|--------------|
| **Surveys** | Plans belong to QsSurvey (one-to-one) |
| **Universities** | Pre-selected via QsPlanUniversity |
| **Academics** | Progress calculated from academics at plan universities |
| **Employers** | Progress calculated from employer contacts in plan countries |

---

## 8. Files Reference

| Type | Path |
|------|------|
| Model | `app/Models/QsPlan.php` |
| Model | `app/Models/QsPlanRegion.php` |
| Model | `app/Models/QsPlanCountry.php` |
| Model | `app/Models/QsPlanUniversity.php` |
| Controller | `app/Http/Controllers/QsSurveyPlanController.php` |
| Views | `resources/views/qs-surveys/plan/` |

---

## 9. Permissions

| Action | Manager | Admin | Super Admin |
|--------|---------|-------|-------------|
| View Plan | ✓ | ✓ | ✓ |
| Create/Edit Plan | ✗ | ✓ | ✓ |
| Delete Plan | ✗ | ✗ | ✓ |
| Manage Quotas | ✗ | ✓ | ✓ |
| Add Universities | ✗ | ✓ | ✓ |
