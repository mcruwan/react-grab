# Utilities & Operations Domain

## 1. Domain Overview
This section covers operational tools, background tasks, and general system interfaces that don't fit into a specific business domain. This includes the main Dashboard, Console Commands, and Global Helpers.

---

## 2. Dashboard
**Controller**: [`app/Http/Controllers/DashboardController.php`](../app/Http/Controllers/DashboardController.php)

The entry point for logged-in users. It aggregates high-level statistics from other domains.

- **Route**: `/dashboard` (or `/`)
- **Key Metrics Displayed**:
  - Total Universities & Academics.
  - Active Survey Status.
  - Recent Activity Logs.
  - Spotlight Campaign Performance.

---

## 3. Console Commands
These commands are located in `app/Console/Commands/` and are used for maintenance and batch processing.

### `universities:calculate-completeness`
- **File**: `CalculateUniversityCompleteness.php`
- **Purpose**: Iterates through ALL universities and recalculates their `data_completeness` score.
- **Usage**: Run after a bulk import or schema change affecting completeness logic.
- **Command**: `php artisan universities:calculate-completeness`

### `academics:duplicate`
- **File**: `DuplicateAcademics.php`
- **Purpose**: Scans the database for potential duplicate academics based on name similarity and email addresses.
- **Output**: Generates a report or flags records for review.

### `user:reset-super-admin`
- **File**: `ResetSuperAdminPassword.php`
- **Purpose**: Emergency utility to reset the `super_admin` password if locked out.
- **Command**: `php artisan user:reset-super-admin {email} {new_password}`

---

## 4. Activity Logging (System-Wide)
While specific domains have their own logs (e.g., `SpotlightExposureLog`), the system uses a general `ActivityLog` for administrative actions.

- **Model**: [`app/Models/ActivityLog.php`](../app/Models/ActivityLog.php)
- **Polymorphic**: Can attach to any model (`subject_type`, `subject_id`).
- **Usage**: Automatically triggered by Model Observers (e.g., `UniversityObserver`) when records are Created, Updated, or Deleted.
- **Fields**:
  - `causer_id`: The User who performed the action.
  - `description`: "Updated University X".
  - `properties`: JSON array of changed attributes (Old vs New).

