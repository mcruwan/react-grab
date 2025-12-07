# Settings & Configuration Domain Documentation

## 1. Domain Overview
The **Settings** domain acts as the administrative control panel for the entire application. It manages the dynamic data that powers dropdowns, API integrations, error logging, and the "Names Database" used for realistic profile generation.

**Key Responsibilities:**
- **System Configuration**: Managing API keys (OpenRouter) and feature toggles (Sentry).
- **Option Management**: CRUD for all system dropdowns (Countries, Ranks, Subjects).
- **Names Database**: Maintaining a repository of cultural names for AI generation.
- **Maintenance**: Database backups and cache management.

---

## 2. Key Models

### Configuration Models
- **[`app/Models/AppSetting.php`](../app/Models/AppSetting.php)**
  - **Purpose**: Key-value store for global config.
  - **Features**:
    - **Encryption**: Automatically encrypts sensitive keys (like `openrouter_api_key`).
    - **Caching**: Caches values for 1 hour to reduce DB load.
    - **Typing**: Casts values to `boolean`, `json`, `integer`, etc. on retrieval.

### Names Database
- **[`app/Models/PersonName.php`](../app/Models/PersonName.php)**
  - **Purpose**: Stores thousands of real names categorized by `country_code` and `gender`.
  - **Usage**: Used by `AcademicGeneratorService` to replace AI-hallucinated names with culturally authentic ones.
  - **Source**: Can be 'manual', 'csv_import', or 'ai_generated'.

### Option Models
The system uses ~18 "Option Models" that share a common structure (`name`, `slug`, `sort_order`, `is_active`).
Examples:
- `Country`, `Region`, `Language`
- `AcademicRank`, `JobClassification`
- `SubjectCategory`, `Subject`

---

## 3. Options System
**Service**: [`app/Services/OptionsService.php`](../app/Services/OptionsService.php)

This service provides a centralized, cached interface for retrieving all dropdown data used throughout the app.

- **Caching Strategy**: Aggressively caches all lists for 24 hours.
- **Retrieval**: `getAllOptions()` returns a massive array of all dropdowns, mimicking the legacy `config/academic_options.php` file structure.
- **Clearing**: Any CRUD operation in `SettingsController` triggers `OptionsService::clearCache()`.

---

## 4. Key Features

### API Settings
- Manages the **OpenRouter API Key** used for AI generation.
- **Model Selection**: Allows admins to enable/disable specific AI models (Claude, GPT-4, Gemini) for the system to use.

### Names Database Manager
- **Import**: Supports CSV import of bulk names.
- **Generation**: Has a tool to prompt AI to generate names for specific countries (e.g., "Generate 50 female names for Vietnam") and save them to the DB.
- **Duplicate Check**: Prevents adding existing name/country pairs.

### Dynamic Option Management
- **Polymorphic Routes**: Instead of 18 separate controllers, `SettingsController` uses dynamic routes like `settings/options/{type}`.
- **Mapping**: The controller maps `{type}` strings (e.g., 'university-types') to their Model classes via a protected `$optionModels` array.

### Database Backup
- **Method**: Wraps the system's `mysqldump` executable.
- **Fallback**: If `mysqldump` fails (common on shared hosts), falls back to a PHP-based Laravel export.

---

## 5. Controllers & Routes

### Settings Controller
**File**: [`app/Http/Controllers/SettingsController.php`](../app/Http/Controllers/SettingsController.php)
- **Huge Controller**: Handles all admin logic.
- **Key Methods**:
  - `apiSettings` / `saveApiSettings`
  - `listOptions` / `storeOption` (Dynamic CRUD)
  - `importNames` / `generateNames` (Name DB)
  - `createBackup`

### Routes
- Prefix: `/settings` (Middleware: `super_admin`)
- `/settings/api`
- `/settings/options/{type}`
- `/settings/names`
- `/settings/database-backup`

---

## 6. Data Flow

### Config Retrieval
1. App requests `AppSetting::getValue('key')`.
2. Model checks Cache `app_setting_key`.
3. If miss, query DB -> Decrypt if needed -> Cache -> Return.

### AI Name Generation
1. Admin requests "Generate 20 Names for BR (Brazil)".
2. Controller calls `NameGeneratorService`.
3. AI returns JSON list.
4. Admin reviews list in UI (can uncheck names).
5. Confirmed names saved to `person_names` table.

---

## 7. Database Schema Summary

### `app_settings`
| Field | Type | Note |
|-------|------|------|
| `key` | string | Unique index |
| `value` | text | Encrypted if type=encrypted |
| `type` | string | 'string', 'boolean', 'json', 'encrypted' |

### `person_names`
| Field | Type | Note |
|-------|------|------|
| `given_name` | string | |
| `country_code` | string | 2-char code |
| `gender` | enum | male, female, unisex |
| `source` | string | |

