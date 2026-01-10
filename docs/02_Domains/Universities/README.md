# Universities Domain

> Central registry for all academic institutions, handling profiles, rankings, spotlight visibility, and data completeness.

---

## 1. Overview

The **Universities** domain is the foundational data registry for all academic institutions in SS Data. It serves as the primary entity that other domains (Academics, Surveys, Planning) link against.

**Key Responsibilities:**
- Store and manage university profile data
- Handle multi-provider rankings (QS, THE, ARWU)
- Manage "Spotlight" universities for survey exposure
- Calculate and track data completeness scoring
- Provide AI-assisted data enrichment and duplicate management

---

## 2. Key Concepts

| Term | Definition |
|------|------------|
| **Data Completeness** | Calculated score (minimal → complete) indicating profile completeness |
| **Spotlight** | Priority university injected into survey voting pages |
| **Ranking Provider** | Organization providing rankings (QS, THE, ARWU) |
| **Metrics Data** | Provider-specific ranking scores stored as JSON |
| **Subject Tagging** | Universities tagged with academic subjects via pivot table |

---

## 3. Data Model

### Models

| Model | Table | Purpose |
|-------|-------|---------|
| `University` | `universities` | Central institution record |
| `UniversityRanking` | `university_rankings` | Ranking data per provider/year |
| `RankingProvider` | `ranking_providers` | Ranking organizations (QS, THE, ARWU) |
| `SpotlightUniversity` | `spotlight_universities` | Survey spotlight configuration |
| `SpotlightExposureLog` | `spotlight_exposure_logs` | Immutable exposure audit log |
| `UniversityStatus` | `university_statuses` | Status options |
| `UniversityType` | `university_types` | Type options |
| `UniversityDataSource` | `university_data_sources` | Data source options |

### Key Fields - University

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Institution name (indexed, fulltext search) |
| `country` | string | Country name (standardized) |
| `city` | string | City location |
| `established_year` | integer | Year founded |
| `website_url` | string | Official website |
| `type` | string | Public/Private/etc |
| `status` | string | active/inactive |
| `data_source` | string | manual/import/ai |
| `total_students` | integer | Student count |
| `total_faculty` | integer | Faculty count |
| `international_students_count` | integer | International students |
| `international_faculty_count` | integer | International faculty |
| `research_output` | string | Research description |
| `subject_strengths` | text | Strong subject areas (legacy) |
| `description` | text | General description |
| `data_completeness` | enum | minimal/basic/partial/complete |
| `deleted_at` | timestamp | Soft delete |

### Relationships

```
University
├── hasMany → Academic
├── hasMany → UniversityRanking
├── hasMany → SpotlightUniversity
├── belongsToMany → Subject (pivot: university_subjects)
└── morphMany → ActivityLog
```

---

## 4. Features

### Data Completeness

Automatically calculated score indicating how complete a university profile is.

| Level | Criteria |
|-------|----------|
| `minimal` | Only name |
| `basic` | Name + country + 1 basic field |
| `partial` | Basic + 3 additional fields |
| `complete` | Basic + statistics + 4+ additional fields |

**Implementation:**
- Calculated in `University::calculateDataCompleteness()`
- Auto-updated on `save()` via model boot event
- Batch recalculation: `php artisan universities:calculate-completeness`

### Multi-Provider Rankings

Rankings stored separately from university, supporting multiple providers.

**Providers:**
- QS World University Rankings
- Times Higher Education (THE)
- Academic Ranking of World Universities (ARWU)

**Storage:**
- `university_rankings` table with `metrics_data` JSON column
- Provider-specific metrics validated against `RankingProvider.metrics_config`

### Spotlight System

Priority universities injected into survey voting pages.

**How it works:**
1. Configure spotlight in Settings → Spotlight
2. Set target exposures and participant type
3. During survey, `SpotlightService` injects eligible spotlights
4. Exposures logged immutably
5. Auto-completes when target reached

**Rules:**
- Academic never sees their own university
- Same spotlight not shown twice to same participant
- Classified as Domestic/International based on participant region

### Subject Tagging

Universities tagged with academic subjects for filtering.

**Implementation:**
- Pivot table: `university_subjects`
- Stores: `strength`, `source`, `confidence`
- AI-assisted tagging via `UniversitySubjectTaggerService`

### AI Integration

| Feature | Method | Purpose |
|---------|--------|---------|
| Data Lookup | `aiLookup()` | Fetch verified university data |
| QS Ranking Lookup | `aiLookupQs()` | Fetch QS ranking metrics |
| Duplicate Detection | `findDuplicates()` | Find similar universities |

---

## 5. Routes

### University Management

| Method | Route | Controller@Method | Purpose |
|--------|-------|-------------------|---------|
| GET | `/universities` | `index` | List with filters |
| GET | `/universities/create` | `create` | Create form |
| POST | `/universities` | `store` | Create university |
| GET | `/universities/{id}` | `show` | View details |
| GET | `/universities/{id}/edit` | `edit` | Edit form |
| PUT | `/universities/{id}` | `update` | Update university |
| DELETE | `/universities/{id}` | `destroy` | Soft delete (Super Admin) |
| POST | `/universities/{id}/restore` | `restore` | Restore deleted |

### Additional Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/universities/{id}/quick-view` | AJAX modal view |
| GET | `/universities/{id}/edit/rankings` | Rankings edit tab |
| GET | `/universities/{id}/edit/metadata` | Metadata edit tab |
| POST | `/universities/ai-lookup` | AI data enrichment |
| POST | `/universities/ai-lookup-qs` | AI QS ranking lookup |
| GET | `/universities-duplicates` | Duplicate management |
| POST | `/universities-duplicates/find` | Find duplicates |
| POST | `/universities-merge` | Merge duplicates (Super Admin) |
| GET | `/universities-export` | Export to CSV |

### Import Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/universities-import` | Import hub |
| GET | `/universities-import/csv` | CSV import |
| GET | `/universities-import/text` | Text import |
| GET | `/universities-import/ai` | AI search import |

### Rankings Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/universities/{id}/rankings` | List rankings |
| GET | `/universities/{id}/rankings/analytics` | Ranking analytics |
| GET | `/universities/{id}/rankings/create` | Add ranking form |
| POST | `/universities/{id}/rankings` | Create ranking |
| PUT | `/universities/{id}/rankings/{ranking}` | Update ranking |
| DELETE | `/universities/{id}/rankings/{ranking}` | Delete ranking |

### API Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/api/universities/search` | Dropdown search |
| GET | `/api/universities/instant-search` | List instant search |

---

## 6. Common Operations

### Creating a University

```php
// Controller
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'country' => 'required|string',
    // ... other fields
]);

$university = University::create($validated);
// Observer logs activity
// data_completeness auto-calculated
// Cache cleared
```

### Filtering Universities

```php
// Using scopes
$universities = University::active()
    ->byCountry('United States')
    ->byDataCompleteness(['complete', 'partial'])
    ->search('Harvard')
    ->withCount('academics')
    ->paginate(25);
```

### Adding Rankings

```php
$university->rankings()->create([
    'ranking_provider_id' => $provider->id,
    'year' => 2025,
    'world_ranking' => 1,
    'overall_score' => 100.0,
    'metrics_data' => [
        'academic_reputation' => 100,
        'employer_reputation' => 100,
        // ...
    ],
]);
```

---

## 7. Connections to Other Domains

| Domain | Relationship |
|--------|--------------|
| **Academics** | Academics belong to universities (`university_id` FK) |
| **Surveys** | Universities appear in voting pages; spotlights injected |
| **Planning** | `QsPlanUniversity` pre-selects universities for quotas |
| **Settings** | Options for status, type, data source |

---

## 8. Files Reference

| Type | Path |
|------|------|
| Model | `app/Models/University.php` |
| Model | `app/Models/UniversityRanking.php` |
| Model | `app/Models/RankingProvider.php` |
| Model | `app/Models/SpotlightUniversity.php` |
| Controller | `app/Http/Controllers/UniversityController.php` |
| Controller | `app/Http/Controllers/UniversityRankingController.php` |
| Controller | `app/Http/Controllers/UniversityImportController.php` |
| Controller | `app/Http/Controllers/SpotlightUniversityController.php` |
| Service | `app/Services/SpotlightService.php` |
| Service | `app/Services/UniversitySubjectTaggerService.php` |
| Observer | `app/Observers/UniversityObserver.php` |
| Views | `resources/views/universities/` |
| Command | `app/Console/Commands/CalculateUniversityCompleteness.php` |

---

## 9. Permissions

| Action | Manager | Admin | Super Admin |
|--------|---------|-------|-------------|
| View | ✓ | ✓ | ✓ |
| Create | ✗ | ✓ | ✓ |
| Edit | ✗ | ✓ | ✓ |
| Delete | ✗ | ✗ | ✓ |
| Merge | ✗ | ✗ | ✓ |
| Import | ✗ | ✓ | ✓ |

---

## 10. Caching

| Cache Key | TTL | Cleared By |
|-----------|-----|------------|
| `university_countries` | 1 hour | UniversityObserver |
| `universities_active_count` | 5 min | Natural expiry |
| `universities_qs_ranked_count` | 5 min | Natural expiry |
| `ranking_providers_with_universities` | 1 hour | Natural expiry |

---

## 11. Console Commands

| Command | Purpose |
|---------|---------|
| `php artisan universities:calculate-completeness` | Recalculate all completeness scores |
