# System Architecture

## System Overview
**SS Data** is a Laravel-based Academic Data Management & Survey Platform. It serves as a centralized registry for Universities and Academics, optimizing them for QS World University Rankings, and conducting simulated surveys to gather realistic voting data.

## Core Architecture

### Technology Stack
- **Framework**: Laravel 11
- **Database**: MySQL / MariaDB
- **Frontend**: Blade Templates + Tailwind CSS + Alpine.js
- **AI Integration**: OpenRouter (Claude, GPT-4, Gemini) via custom service classes.

### Domain Modules
The application is structured around three primary domains and three support domains:

| Domain | Description | Documentation |
|--------|-------------|---------------|
| **Universities** | The central registry of institutions. Handles data completeness, multi-provider rankings, and "Spotlight" visibility logic. | [Universities](../02_Domains/Universities/DOMAIN_UNIVERSITIES.md) |
| **Academics** | Faculty profiles optimized for QS voting weights. Features AI-powered profile generation. | [Academics](../02_Domains/Academic Survey/DOMAIN_ACADEMICS.md) |
| **Surveys** | The operational engine. Manages survey campaigns, participation links, and the voting wizard interface. | [Surveys](../02_Domains/Surveys/DOMAIN_SURVEYS.md) |
| **Settings** | System configuration, API keys, and the dynamic "Options" system (Dropdowns). | [Settings](../02_Domains/Settings/DOMAIN_SETTINGS.md) |
| **Legacy Import** | Specialized pipeline for migrating historical CSV data. | [Legacy Import](../02_Domains/Legacy_Import/DOMAIN_LEGACY_IMPORT.md) |
| **Auth** | Role-based access control (Super Admin, Admin, Manager). | [Auth](../02_Domains/Auth/DOMAIN_AUTH.md) |
| **Utilities** | Dashboard, Console Commands, and General Logging. | [Utilities](../02_Domains/Utilities/DOMAIN_UTILITIES.md) |

---

## Key Design Patterns

### 1. The "Options" Pattern
Instead of hardcoding dropdowns (like Countries or Ranks), the system uses a database-driven approach managed by `SettingsController`.
- **Service**: `OptionsService` caches all dropdowns.
- **Models**: ~18 distinct models (e.g., `AcademicRank`, `SubjectCategory`) share a common `OptionModel` trait.

### 2. AI-Assisted Data Enrichment
The system treats AI not as a chatbot, but as a **Data Source**.
- **Generators**: `AcademicGeneratorService` and `NameGeneratorService`.
- **Flow**: User requests data -> System constructs strict JSON prompt -> AI returns JSON -> System validates & saves.
- **Optimization**: Prompts are engineered to generate data that maximizes specific scoring algorithms (e.g., "QS Optimized" academic profiles).

### 3. Immutable Logging
For auditability, critical actions are logged in append-only tables:
- **`ActivityLog`**: General CRUD actions (User X updated University Y).
- **`SpotlightExposureLog`**: Records every time a promoted university is shown to a voter.
- **`SurveyResponseSnapshot`**: Captures the exact state of a survey response at submission time.

---

## Directory Structure

```
app/
├── Http/
│   ├── Controllers/       # CRUD & Business Logic
│   └── Middleware/        # Auth & Role checks
├── Models/                # Eloquent Models (Rich models with logic)
├── Services/              # Complex Business Logic (AI, Logging, Options)
└── Observers/             # Model Event Listeners (Logging, Caching)

config/
└── academic_options.php   # Static fallback options

docs/                      # Domain Documentation (This folder)
```

