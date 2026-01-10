# System Architecture

> Technical architecture and design patterns for SS Data.

---

## System Overview

**SS Data** is a Laravel-based Academic Survey Management System that:
1. Manages a centralized registry of universities and their faculty/employer contacts
2. Creates profiles optimized for QS World University Rankings vote weighting
3. Conducts simulated QS surveys with multi-page wizards
4. Tracks and analyzes survey responses with comprehensive logging

---

## Technology Stack

| Component | Technology | Version | Purpose |
|-----------|------------|---------|---------|
| Backend Framework | Laravel | 12.x | MVC architecture, routing, ORM |
| PHP Runtime | PHP | 8.2+ | Server-side processing |
| Database | MySQL/MariaDB | 8.0+ | Primary data storage |
| Frontend Templates | Blade | - | Server-side rendering |
| CSS Framework | Tailwind CSS | 4.0 | Utility-first styling |
| JavaScript | Alpine.js | 3.x | Reactive UI components |
| Build Tool | Vite | 7.x | Asset compilation |
| AI Gateway | OpenRouter API | - | Claude, GPT-4, Gemini access |
| Error Tracking | Sentry | - | Exception monitoring |
| Image Processing | Intervention Image | 3.x | Image manipulation |

---

## Application Architecture

### Request Flow

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                              REQUEST LIFECYCLE                               │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                               │
│  HTTP Request                                                                │
│       │                                                                       │
│       ▼                                                                       │
│  ┌─────────────┐    ┌─────────────┐    ┌─────────────┐                      │
│  │ Middleware  │───►│ Controller  │───►│   Service   │                      │
│  │  (Auth,     │    │  (Request   │    │  (Business  │                      │
│  │   Roles)    │    │  Handling)  │    │   Logic)    │                      │
│  └─────────────┘    └─────────────┘    └─────────────┘                      │
│                            │                  │                              │
│                            │                  ▼                              │
│                            │           ┌─────────────┐                      │
│                            │           │   Model     │◄── Observer          │
│                            │           │  (Eloquent) │    (Logging)         │
│                            │           └─────────────┘                      │
│                            │                  │                              │
│                            ▼                  ▼                              │
│                     ┌─────────────┐    ┌─────────────┐                      │
│                     │    View     │    │  Database   │                      │
│                     │   (Blade)   │    │   (MySQL)   │                      │
│                     └─────────────┘    └─────────────┘                      │
│                            │                                                 │
│                            ▼                                                 │
│                      HTTP Response                                           │
│                                                                               │
└─────────────────────────────────────────────────────────────────────────────┘
```

### Layer Responsibilities

| Layer | Location | Responsibility |
|-------|----------|----------------|
| **Middleware** | `app/Http/Middleware/` | Authentication, role checks, request filtering |
| **Controllers** | `app/Http/Controllers/` | Request validation, orchestration, response |
| **Services** | `app/Services/` | Complex business logic, external API calls |
| **Models** | `app/Models/` | Data access, relationships, scopes, accessors |
| **Observers** | `app/Observers/` | Model event listeners (logging, cache invalidation) |
| **Views** | `resources/views/` | Blade templates with Alpine.js enhancements |

---

## Domain Modules

### Primary Domains

| Domain | Purpose | Key Files |
|--------|---------|-----------|
| **Universities** | Institution registry, rankings, completeness | `UniversityController`, `University` model |
| **Academics** | Faculty profiles for academic surveys | `AcademicController`, `Academic` model |
| **Employers** | Employer contacts for employer surveys | `EmployerController`, `Employer` model |
| **Surveys** | Campaign management, wizard, responses | `QsSurveyController`, `QsSurveyParticipation` model |

### Supporting Domains

| Domain | Purpose | Key Files |
|--------|---------|-----------|
| **Settings** | Configuration, options, AI prompts | `SettingsController`, `OptionsService` |
| **Planning** | Survey quotas and targets | `QsPlanController`, `QsPlan` model |
| **Auth** | User authentication, roles | `User` model, `EnsureSuperAdmin` middleware |
| **Legacy Import** | Historical data migration | `LegacyDataController`, `LegacySurveyData` model |
| **Utilities** | Dashboard, logging, commands | `DashboardController`, Console commands |

---

## Key Design Patterns

### 1. Options Pattern (Database-Driven Dropdowns)

All dropdown values are stored in the database, not hardcoded.

```
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│  OptionsService │────►│  Option Models  │────►│    Database     │
│   (Caching)     │     │  (OptionModel   │     │  (countries,    │
│                 │     │    Trait)       │     │   regions, etc) │
└─────────────────┘     └─────────────────┘     └─────────────────┘
```

**Components:**
- **Service**: `OptionsService` - Cached retrieval of all options (24hr TTL)
- **Trait**: `OptionModel` - Shared scopes (`active()`, `ordered()`, `getOptions()`)
- **Models**: ~25 option models (Country, Region, JobClassification, etc.)
- **Helper**: `academic_options()` - Global function for option access

**Usage:**
```php
// In controller
$countries = app(OptionsService::class)->getCountries();

// In view/anywhere
$countries = academic_options('countries');
```

### 2. AI as Data Source Pattern

AI is used for data generation and enrichment, not conversation.

```
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│  AiPromptService│────►│   OpenRouter    │────►│  AI Response    │
│  (Render prompt │     │   API Call      │     │  (JSON parsed)  │
│   with vars)    │     │                 │     │                 │
└─────────────────┘     └─────────────────┘     └─────────────────┘
```

**Components:**
- **Service**: `AiPromptService` - Prompt retrieval, rendering, versioning
- **Models**: `AiPrompt`, `AiPromptVersion`, `AiPromptCategory`
- **Generator Services**: `AcademicGeneratorService`, `NameGeneratorService`

**Flow:**
1. User triggers AI feature (e.g., "Generate Academic Profile")
2. System loads prompt from database via `AiPromptService::render()`
3. Variables are validated and injected into prompt template
4. Request sent to OpenRouter API with structured JSON prompt
5. Response parsed, validated, and saved to database

### 3. Observer Pattern (Automatic Logging)

Model events trigger automatic logging and cache invalidation.

**Observers:**
| Observer | Model | Actions |
|----------|-------|---------|
| `UniversityObserver` | University | Log CRUD, clear cache |
| `AcademicObserver` | Academic | Log CRUD, track changes |
| `EmployerObserver` | Employer | Log CRUD |
| `EmployerContactObserver` | EmployerContact | Log CRUD, inherit country |

**Registration** (in `AppServiceProvider::boot()`):
```php
University::observe(UniversityObserver::class);
Academic::observe(AcademicObserver::class);
```

### 4. Immutable Logging Pattern

Critical actions logged in append-only tables for audit trail.

| Table | Purpose | Key Fields |
|-------|---------|------------|
| `activity_logs` | General CRUD actions | subject_type, subject_id, action, old_values, new_values |
| `spotlight_exposure_logs` | Spotlight university views | spotlight_university_id, participant_type, shown_as |
| `survey_response_snapshots` | Survey state at submission | participation_id, page_number, snapshot_data |
| `survey_activity_logs` | Detailed survey events | participation_id, event_type, event_data |

### 5. Session-Persistent Filters

List pages maintain filter state across requests using sessions.

```php
// Pattern in controller index methods
$sessionPrefix = 'universities_index_';
$filterKeys = ['search', 'country', 'status', ...];

foreach ($filterKeys as $key) {
    if ($request->query->has($key)) {
        session([$sessionPrefix . $key => $request->query($key)]);
    } elseif (session()->has($sessionPrefix . $key)) {
        $request->query->set($key, session($sessionPrefix . $key));
    }
}
```

---

## Directory Structure

```
SS_Data/
├── app/
│   ├── Console/Commands/      # Artisan commands
│   ├── Http/
│   │   ├── Controllers/       # Request handlers
│   │   └── Middleware/        # Auth, role checks
│   ├── Models/                # Eloquent models
│   ├── Observers/             # Model event listeners
│   ├── Providers/             # Service providers
│   ├── Services/              # Business logic services
│   ├── Traits/                # Reusable traits (OptionModel)
│   └── helpers.php            # Global helper functions
├── bootstrap/
│   └── app.php                # Application bootstrap, middleware registration
├── config/
│   ├── academic_options.php   # Static fallback options
│   └── services.php           # Third-party service config
├── database/
│   ├── migrations/            # Schema definitions (~110 files)
│   └── seeders/               # Data seeders
├── resources/
│   └── views/                 # Blade templates
│       ├── academics/         # Academic views
│       ├── components/        # Reusable components
│       ├── layouts/           # Layout templates
│       ├── qs-surveys/        # Survey wizard views (~63 files)
│       ├── settings/          # Settings views
│       └── universities/      # University views
├── routes/
│   └── web.php                # Route definitions (~400 routes)
├── docs/                      # Documentation
└── public/                    # Public assets
```

---

## Services Reference

| Service | File Size | Purpose |
|---------|-----------|---------|
| `OptionsService` | 14KB | Cached dropdown options |
| `AiPromptService` | 5KB | AI prompt management |
| `AcademicGeneratorService` | 72KB | AI academic profile generation |
| `NameGeneratorService` | 25KB | AI name generation |
| `SpotlightService` | 14KB | Spotlight university logic |
| `SurveyResponseLogger` | 18KB | Survey response logging |
| `SurveyActivityLogger` | 16KB | Survey event logging |
| `RankingAnalyticsService` | 149KB | Ranking analytics |
| `UniversitySubjectTaggerService` | 20KB | AI subject tagging |

---

## Configuration

### Environment Variables

Key environment variables (`.env`):

| Variable | Purpose |
|----------|---------|
| `APP_ENV` | Environment (local/production) |
| `DB_*` | Database connection |
| `OPENROUTER_API_KEY` | AI API key (also in AppSetting) |

### Runtime Configuration

Many settings are stored in database (`app_settings` table) and loaded at runtime:
- Timezone
- Sentry DSN and settings
- OpenRouter API key
- Default AI models

---

## Related Documentation

- **[Code Patterns](./CODE_PATTERNS.md)** - Common code patterns with examples
- **[Security](./SECURITY.md)** - Authentication, roles, authorization
- **[AI Integration](./AI_INTEGRATION.md)** - AI prompt system details
- **[Guidelines](./GUIDELINES.md)** - Coding standards

