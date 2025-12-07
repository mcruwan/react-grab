# Universities Domain Documentation

## 1. Domain Overview
The **Universities** domain is the central data registry for all academic institutions in the system. It handles the storage, management, ranking, and display of universities. It serves as the primary entity for other domains (Academics, Surveys) to link against.

**Key Responsibilities:**
- Storing university profile data (metadata, statistics, metrics).
- Managing multi-provider rankings (QS, THE, ARWU).
- Handling "Spotlight" universities for survey exposure.
- Providing data completeness scoring.
- AI-assisted data enrichment and duplicate management.

---

## 2. Core Models & Relationships

### Primary Model
- **[`app/Models/University.php`](../app/Models/University.php)**
  - **Purpose**: The central entity representing a university.
  - **Key Fields**: `name`, `country`, `city`, `website_url`, `data_completeness`, `data_source`.
  - **Key Relationships**:
    - `hasMany` **Academics** (`app/Models/Academic.php`)
    - `hasMany` **Rankings** (`app/Models/UniversityRanking.php`)
    - `morphMany` **ActivityLogs** (`app/Models/ActivityLog.php`)

### Ranking Models
- **[`app/Models/UniversityRanking.php`](../app/Models/UniversityRanking.php)**
  - **Purpose**: Stores ranking data for a specific provider and year.
  - **Key Fields**: `year`, `world_ranking`, `regional_ranking`, `overall_score`, `metrics_data` (JSON).
  
- **[`app/Models/RankingProvider.php`](../app/Models/RankingProvider.php)**
  - **Purpose**: Defines ranking organizations (e.g., QS, THE, ARWU).
  - **Key Fields**: `code` (qs, the, arwu), `metrics_config` (JSON definition of provider-specific metrics).

### Spotlight Models
- **[`app/Models/SpotlightUniversity.php`](../app/Models/SpotlightUniversity.php)**
  - **Purpose**: Configures a university to be "spotlighted" in a survey to specific participants.
  - **Key Fields**: `target_exposures`, `current_exposures`, `participant_type`, `status`.

- **[`app/Models/SpotlightExposureLog.php`](../app/Models/SpotlightExposureLog.php)**
  - **Purpose**: Immutable log of every time a spotlight university is shown to a user.
  - **Key Fields**: `shown_as` (domestic/international), `participant_id`.

### Option Models
- **[`app/Models/UniversityStatus.php`](../app/Models/UniversityStatus.php)**
- **[`app/Models/UniversityType.php`](../app/Models/UniversityType.php)**
- **[`app/Models/UniversityDataSource.php`](../app/Models/UniversityDataSource.php)**

---

## 3. Key Features

### Data Completeness
- **Logic**: Calculated in `University::calculateDataCompleteness()`.
- **Levels**: 
  - `minimal`: Name only.
  - `basic`: Name + Country + 1 basic field.
  - `partial`: Basic info + 3 additional fields.
  - `complete`: Basic + Statistics + Additional info.
- **Trigger**: Automatically updated on `save()` via model boot events.
- **Batch Processing**: The command `php artisan universities:calculate-completeness` can recalculate scores for all universities in bulk.

### Multi-Provider Rankings
- Rankings are stored in a separate table (`university_rankings`) rather than on the university model.
- Supports arbitrary providers via `RankingProvider` configuration.
- `metrics_data` JSON column stores provider-specific scores (e.g., "Academic Reputation" for QS).
- **Default Providers**: The system is seeded with QS, THE, and ARWU providers.
- **Validation**: Ranking data is validated against the provider's `metrics_config` (stored in JSON) to ensure data integrity.

### Spotlight System
- Allows specific universities to be prioritized in surveys.
- **Logic**: Active spotlights are shown until `target_exposures` is reached.
- **Exposure Control**: Ensures academics don't see their own university or the same spotlight twice.
- **Classification**: Automatically injects as "Domestic" or "International" based on the participant's region.
- **Deduplication**: If a spotlight university is already in the standard organic list, it is only shown once (as a spotlight).

### AI Integration
- **Lookup**: `UniversityController::aiLookup` uses OpenRouter to fetch verified university data.
- **Rankings**: `UniversityController::aiLookupQs` fetches specific ranking metrics.
- **Duplicates**: `UniversityController::findDuplicates` uses similarity scoring to find duplicates.

---

## 4. Services & Business Logic

### Spotlight Service
**File**: [`app/Services/SpotlightService.php`](../app/Services/SpotlightService.php)
- `getEligibleSpotlightsForAcademic()`: Returns spotlights valid for a user (filters out own university, already seen).
- `getSpotlightUniversitiesForAcademic()`: Classifies spotlights as Domestic/International based on academic's region.
- `logSpotlightExposuresForAcademic()`: Transactional logging of views; increments counters and auto-completes spotlights if quota met.
- `getDashboardStats()`: Aggregates real-time performance metrics.

---

## 5. Controllers & Routes

### University Management
**File**: [`app/Http/Controllers/UniversityController.php`](../app/Http/Controllers/UniversityController.php)
- `index`: List with advanced filtering (Region, Country, Completeness, Ranking).
- `show`: Detailed view with relationship data.
- `merge`: **Super Admin** only. Merges duplicate universities, reassigning academics and rankings.
- `aiLookup`: Endpoint for AI data enrichment.

### Ranking Management
**File**: [`app/Http/Controllers/UniversityRankingController.php`](../app/Http/Controllers/UniversityRankingController.php)
- CRUD operations for rankings attached to a university.
- Validates data against `RankingProvider` configuration.

### Spotlight Management
**File**: [`app/Http/Controllers/SpotlightUniversityController.php`](../app/Http/Controllers/SpotlightUniversityController.php)
- Dashboard for managing spotlight campaigns.
- Real-time stats via AJAX.

---

## 6. Data Flow & Workflows

### Creating a University
1. User/Import creates `University`.
2. `UniversityObserver` logs activity.
3. `calculateDataCompleteness` runs on save.
4. Cache tags `university_countries` are invalidated.

### Spotlight Exposure Flow
1. **Academic Survey Start**: `SpotlightService` queries eligible universities.
2. **Classification**: Service checks if university matches academic's `expertise_region` -> marks as Domestic/International.
3. **Display**: User sees list.
4. **Submission/Next Page**: `logSpotlightExposuresForAcademic` records `SpotlightExposureLog`.
5. **Update**: `SpotlightUniversity` increments `current_exposures`. If `current >= target`, status becomes `completed`.

---

## 7. Database Schema Summary

### `universities`
| Field | Type | Note |
|-------|------|------|
| `id` | bigint | PK |
| `name` | string | Indexed, Fulltext search |
| `country` | string | Standardized country name |
| `data_completeness` | enum | Cached calculation |
| `data_source` | string | 'manual', 'import', 'ai' |

### `university_rankings`
| Field | Type | Note |
|-------|------|------|
| `university_id` | FK | |
| `ranking_provider_id` | FK | |
| `year` | int | |
| `metrics_data` | json | Flexible storage for scores |

---

## 8. Important Notes

- **Caching**: `university_countries` and dashboard stats are cached. Cleared by `UniversityObserver`.
- **Permissions**: 
  - `Manager`: View-only access.
  - `Super Admin`: Can delete and merge universities.
- **Legacy Compatibility**: Some older scopes (e.g., `scopeByRanking`) on the University model are deprecated but kept for backward compatibility; prefer the `rankings()` relationship.

