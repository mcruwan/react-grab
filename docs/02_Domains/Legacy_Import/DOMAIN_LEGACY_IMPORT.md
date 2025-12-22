# Legacy Data Import Domain Documentation

## 1. Domain Overview
The **Legacy Data Import** domain is a specialized utility for migrating historical survey data (specifically "last year's" data, e.g., 2026) into the current system. It allows administrators to upload raw CSVs, map them to the new database structure, and create corresponding University and Academic records.

**Key Responsibilities:**
- **Staged Import**: Upload -> Staging Table -> Review -> Final Import.
- **Data Transformation**: Mapping flat CSV columns to relational database models.
- **Duplicate Prevention**: Detecting existing emails and universities before import.
- **Context Preservation**: Automatically linking imported records to a specific historical QS Survey campaign.

> **User Guide**: For detailed step-by-step usage instructions, CSV templates, and testing checklists, refer to the **[`LEGACY_DATA_IMPORT_GUIDE.md`](../LEGACY_DATA_IMPORT_GUIDE.md)** file in the project root.

---

## 2. Key Models

### Staging Model
- **[`app/Models/LegacySurveyData.php`](../app/Models/LegacySurveyData.php)**
  - **Purpose**: Acts as a temporary container for raw CSV rows.
  - **Fields**: Mirror the CSV structure (`university_name`, `job_title`, `signup_facility_other`).
  - **Status**: Tracks the import lifecycle (`pending`, `imported`, `skipped`, `error`).
  - **Helper Methods**: 
    - `mapToAcademicData()`: Transforms legacy fields to `Academic` model attributes (normalizing enums like Gender/Title).
    - `findSimilarUniversities()`: Fuzzy search logic to match CSV strings to real `University` IDs.

---

## 3. Import Workflow

### 1. Upload
- **Controller**: `LegacyDataController::processUpload`
- **Action**: Reads CSV, validates headers, and bulk inserts into `legacy_survey_data` with status `pending`.

### 2. Preview & Match
- **Controller**: `LegacyDataController::preview`
- **Action**: 
  - Displays pending records.
  - Checks `academic_emails` for potential duplicates.
  - Attempts to find an existing University by name/country.

### 3. Execute Import
- **Controller**: `LegacyDataController::import`
- **Action**:
  1. **Survey Check**: Finds or creates a closed "QS AR 2026" survey to act as the container.
  2. **University Creation**: If no match found, creates a new `University` (DataSource: `legacy_import`).
  3. **Academic Creation**: Creates the `Academic` record and links it to the University.
  4. **Participation**: Creates a `QsSurveyParticipation` record marked as `completed` for the 2026 survey.
  5. **Cleanup**: Updates the staging record to `imported`.

---

## 4. Data Mapping Logic

The system performs several normalizations during import:

| Legacy CSV Value | Mapped Database Value |
|------------------|----------------------|
| "North America", "USA" | `regional_knowledge_main` = `americas` |
| "Strongly Agree" | `social_engagement` = `strongly_agree` |
| "Professor", "Prof" | `title` = `prof` |
| "M", "Male" | `gender` = `male` |

---

## 5. Controllers & Routes

### Legacy Data Controller
**File**: [`app/Http/Controllers/LegacyDataController.php`](../app/Http/Controllers/LegacyDataController.php)
- `upload()`: Show upload form.
- `processUpload()`: Handle CSV parsing.
- `preview()`: JSON endpoint for the matching UI.
- `import()`: Transactional import logic.

### Routes
- Prefix: `/settings/legacy-data`
- Middleware: `super_admin` only.

---

## 6. Database Schema Summary

### `legacy_survey_data`
| Field | Type | Note |
|-------|------|------|
| `id` | bigint | PK |
| `import_status` | enum | pending, imported, skipped, error |
| `imported_to_academic_id` | FK | Links to final record |
| `university_name` | string | Raw CSV value |
| `email` | string | Used for duplicate checks |

