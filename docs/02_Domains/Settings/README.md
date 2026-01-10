# Settings Domain

> System configuration, API integrations, options management, and administrative tools.

---

## 1. Overview

The **Settings** domain is the administrative control panel for the entire application. It manages system configuration, API keys, dynamic dropdown options, the names database for AI generation, and maintenance tools.

**Key Responsibilities:**
- System configuration (API keys, feature toggles)
- Dynamic option management (all dropdowns)
- Names database for culturally accurate AI generation
- AI prompt management
- Database backup and cache management
- Spotlight university management

---

## 2. Key Concepts

| Term | Definition |
|------|------------|
| **AppSetting** | Key-value configuration store with encryption support |
| **Options** | Database-driven dropdown values (countries, subjects, etc.) |
| **OptionsService** | Cached service for retrieving all dropdown data |
| **Names Database** | Repository of cultural names for AI profile generation |
| **AI Prompt** | Stored prompt templates with versioning |

---

## 3. Data Model

### Configuration Models

| Model | Table | Purpose |
|-------|-------|---------|
| `AppSetting` | `app_settings` | Key-value configuration |
| `PersonName` | `person_names` | Names for AI generation |
| `AiPrompt` | `ai_prompts` | AI prompt templates |
| `AiPromptVersion` | `ai_prompt_versions` | Prompt version history |
| `AiPromptCategory` | `ai_prompt_categories` | Prompt categorization |

### Option Models (~25 models)

| Model | Table | Purpose |
|-------|-------|---------|
| `Country` | `countries` | Country list |
| `Region` | `regions` | Geographic regions |
| `Language` | `languages` | Language options |
| `AcademicRank` | `academic_ranks` | Academic ranks |
| `JobClassification` | `job_classifications` | Job classifications |
| `SubjectCategory` | `subject_categories` | Broad subject categories |
| `Subject` | `subjects` | Specific subjects |
| `UniversityType` | `university_types` | University types |
| `UniversityStatus` | `university_statuses` | University statuses |
| `AcademicStatus` | `academic_statuses` | Academic statuses |
| `ConsentStatus` | `consent_statuses` | Consent statuses |
| `EmailStatus` | `email_statuses` | Email statuses |
| `Industry` | `industries` | Employer industries |
| `OrganizationSize` | `organization_sizes` | Organization sizes |
| ... | ... | And more |

### Key Fields - AppSetting

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `key` | string | Setting key (unique) |
| `value` | text | Setting value |
| `type` | string | string/boolean/json/encrypted |

### Key Fields - PersonName

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `given_name` | string | First name |
| `family_name` | string | Last name (optional) |
| `country_code` | string | 2-char country code |
| `gender` | string | male/female/unisex |
| `source` | string | manual/csv_import/ai_generated |

---

## 4. Features

### AppSetting Configuration

Centralized key-value store for system settings.

**Features:**
- Automatic encryption for sensitive keys (`openrouter_api_key`)
- Type casting (boolean, json, integer)
- Caching (1 hour TTL)
- Default values

**Common Settings:**
| Key | Type | Purpose |
|-----|------|---------|
| `openrouter_api_key` | encrypted | AI API key |
| `app_timezone` | string | Application timezone |
| `sentry_enabled` | boolean | Error tracking toggle |
| `sentry_dsn` | encrypted | Sentry DSN |
| `default_ai_model` | string | Preferred AI model |

### Options System

See **[OPTIONS_SYSTEM.md](./OPTIONS_SYSTEM.md)** for complete documentation.

**Summary:**
- ~25 option models with shared `OptionModel` trait
- `OptionsService` provides cached retrieval
- `academic_options()` helper for global access
- Dynamic routes for CRUD operations

### Names Database

Repository of cultural names for AI profile generation.

**Features:**
- Import via CSV
- AI generation for specific countries
- Duplicate prevention
- Gender categorization
- Used by `AcademicGeneratorService`

**Workflow:**
1. Admin requests "Generate 20 names for Brazil"
2. `NameGeneratorService` calls AI
3. AI returns JSON list of names
4. Admin reviews and confirms
5. Names saved to `person_names`

### AI Prompt Management

Stored templates for AI requests with versioning.

**Features:**
- Prompt templates with variables
- Version history
- Rollback support
- Category organization
- Default model selection

See **[AI_INTEGRATION.md](../01_System/AI_INTEGRATION.md)** for details.

### Database Backup

Export database for backup purposes.

**Methods:**
- Primary: `mysqldump` system command
- Fallback: PHP-based Laravel export

### Cache Management

Clear application caches.

**Caches:**
- Options cache (24 hour TTL)
- AppSetting cache (1 hour TTL)
- AI prompt cache
- View cache

---

## 5. Routes

All routes require `super_admin` middleware.

### Main Settings

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/settings` | Settings dashboard |
| GET | `/settings/api` | API settings form |
| POST | `/settings/api` | Save API settings |

### Options Management

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/settings/options/{type}` | List options |
| POST | `/settings/options/{type}` | Create option |
| PUT | `/settings/options/{type}/{id}` | Update option |
| DELETE | `/settings/options/{type}/{id}` | Delete option |

**Option Types:**
- `countries`, `regions`, `languages`
- `academic-ranks`, `job-classifications`
- `subject-categories`, `subjects`
- `university-types`, `university-statuses`
- `industries`, `organization-sizes`
- And more...

### Names Database

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/settings/names` | Names list |
| POST | `/settings/names/import` | Import CSV |
| POST | `/settings/names/generate` | Generate with AI |
| DELETE | `/settings/names/{id}` | Delete name |

### AI Prompts

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/settings/ai-prompts` | List prompts |
| GET | `/settings/ai-prompts/{id}` | View prompt |
| GET | `/settings/ai-prompts/{id}/edit` | Edit form |
| PUT | `/settings/ai-prompts/{id}` | Update prompt |
| POST | `/settings/ai-prompts/{id}/rollback` | Rollback version |

### Maintenance

| Method | Route | Purpose |
|--------|-------|---------|
| POST | `/settings/database-backup` | Create backup |
| POST | `/settings/clear-cache` | Clear caches |

---

## 6. Common Operations

### Get a Setting

```php
// With default
$apiKey = AppSetting::getValue('openrouter_api_key', 'default');

// Boolean
$enabled = AppSetting::getValue('sentry_enabled', false);
```

### Set a Setting

```php
AppSetting::setValue('app_timezone', 'Asia/Colombo');
```

### Get Options

```php
// Via service
$countries = app(OptionsService::class)->getCountries();

// Via helper
$countries = academic_options('countries');
$subjects = academic_options('specific_subjects_by_category');
```

### Clear Options Cache

```php
OptionsService::clearCache();
```

---

## 7. Connections to Other Domains

| Domain | Relationship |
|--------|--------------|
| **All Domains** | OptionsService provides dropdown values |
| **Universities** | Types, statuses, data sources from options |
| **Academics** | Ranks, classifications, subjects from options |
| **Employers** | Industries, sizes from options |
| **Surveys** | Regions, subjects from options |

---

## 8. Files Reference

| Type | Path |
|------|------|
| Model | `app/Models/AppSetting.php` |
| Model | `app/Models/PersonName.php` |
| Model | `app/Models/AiPrompt.php` |
| Service | `app/Services/OptionsService.php` |
| Service | `app/Services/AiPromptService.php` |
| Service | `app/Services/NameGeneratorService.php` |
| Controller | `app/Http/Controllers/SettingsController.php` |
| Trait | `app/Traits/OptionModel.php` |
| Helper | `app/helpers.php` (`academic_options()`) |
| Views | `resources/views/settings/` |

---

## 9. Permissions

| Action | Manager | Admin | Super Admin |
|--------|---------|-------|-------------|
| View Settings | ✗ | ✗ | ✓ |
| Manage API Keys | ✗ | ✗ | ✓ |
| Manage Options | ✗ | ✗ | ✓ |
| Manage Names | ✗ | ✗ | ✓ |
| Manage AI Prompts | ✗ | ✗ | ✓ |
| Database Backup | ✗ | ✗ | ✓ |

---

## 10. Related Documentation

- **[OPTIONS_SYSTEM.md](./OPTIONS_SYSTEM.md)** - Complete options system reference
- **[AI_INTEGRATION.md](../01_System/AI_INTEGRATION.md)** - AI prompt system
