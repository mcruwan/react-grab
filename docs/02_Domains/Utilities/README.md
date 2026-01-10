# Utilities Domain

> Dashboard, console commands, activity logging, and operational tools.

---

## 1. Overview

The **Utilities** domain covers operational tools, background tasks, and general system interfaces that support other domains but don't fit into a specific business area.

**Key Responsibilities:**
- Dashboard with aggregated statistics
- Console commands for maintenance
- Activity logging across all models
- Helper functions

---

## 2. Dashboard

**Controller**: `app/Http/Controllers/DashboardController.php`

The entry point for logged-in users, aggregating high-level statistics.

### Route

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/dashboard` | Main dashboard |

### Metrics Displayed

| Metric | Source |
|--------|--------|
| Total Universities | `University::count()` |
| Active Universities | `University::active()->count()` |
| Total Academics | `Academic::count()` |
| Active Surveys | `QsSurvey::where('status', 'active')->count()` |
| Recent Activity | `ActivityLog::latest()->take(10)` |
| Spotlight Performance | `SpotlightService::getDashboardStats()` |
| Data Completeness Breakdown | By completeness level |

### Caching

Dashboard statistics are cached for performance:

```php
$stats = Cache::remember('dashboard_stats', 900, function() {
    return [
        'universities_count' => University::count(),
        'academics_count' => Academic::count(),
        // ...
    ];
});
```

---

## 3. Console Commands

Located in `app/Console/Commands/`.

### universities:calculate-completeness

Recalculate data completeness scores for all universities.

| Property | Value |
|----------|-------|
| File | `CalculateUniversityCompleteness.php` |
| Command | `php artisan universities:calculate-completeness` |
| Purpose | Batch recalculate completeness after schema changes or imports |

**Usage:**
```bash
php artisan universities:calculate-completeness
```

### academics:duplicate

Find potential duplicate academics.

| Property | Value |
|----------|-------|
| File | `DuplicateAcademics.php` |
| Command | `php artisan academics:duplicate` |
| Purpose | Identify duplicates based on name similarity and email |

**Options:**
```bash
php artisan academics:duplicate
php artisan academics:duplicate --university=5
```

### user:reset-super-admin

Emergency password reset for Super Admin.

| Property | Value |
|----------|-------|
| File | `ResetSuperAdminPassword.php` |
| Command | `php artisan user:reset-super-admin {email} {password}` |
| Purpose | Reset password when locked out |

**Usage:**
```bash
php artisan user:reset-super-admin admin@example.com newpassword123
```

### universities:fix-country-codes

Fix inconsistent country codes in university records.

| Property | Value |
|----------|-------|
| File | `FixUniversityCountryCodes.php` |
| Command | `php artisan universities:fix-country-codes` |
| Purpose | Normalize country codes to standard format |

### db:reseed-job-classifications

Reseed job classifications from default data.

| Property | Value |
|----------|-------|
| File | `ReseedJobClassifications.php` |
| Command | `php artisan db:reseed-job-classifications` |
| Purpose | Reset job classifications to defaults |

---

## 4. Activity Logging

System-wide audit logging using polymorphic relationships.

### ActivityLog Model

**File**: `app/Models/ActivityLog.php`

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `user_id` | bigint | User who performed action |
| `subject_type` | string | Polymorphic model type |
| `subject_id` | bigint | Polymorphic model ID |
| `action` | string | created/updated/deleted/restored |
| `old_values` | json | Previous state |
| `new_values` | json | New state |
| `ip_address` | string | User's IP |
| `user_agent` | string | Browser info |
| `created_at` | timestamp | When action occurred |

### How It Works

Activity logging is triggered by Model Observers:

```php
// app/Observers/UniversityObserver.php

public function updated(University $university): void
{
    ActivityLog::create([
        'user_id' => Auth::id(),
        'subject_type' => get_class($university),
        'subject_id' => $university->id,
        'action' => 'updated',
        'old_values' => $university->getOriginal(),
        'new_values' => $university->getChanges(),
        'ip_address' => request()->ip(),
    ]);
}
```

### Logged Events

| Event | Trigger |
|-------|---------|
| Created | Model `created` event |
| Updated | Model `updated` event |
| Deleted | Model `deleted` event |
| Restored | Model `restored` event (soft deletes) |

### Models with Activity Logging

- `University` (via `UniversityObserver`)
- `Academic` (via `AcademicObserver`)
- `Employer` (via `EmployerObserver`)
- `EmployerContact` (via `EmployerContactObserver`)

### Viewing Logs

Activity logs are displayed on entity detail pages and the dashboard.

```php
// Get logs for a specific entity
$logs = $university->activityLogs()->with('user')->latest()->take(20)->get();
```

---

## 5. Other Logging Systems

### Survey-Specific Logging

| Model | Purpose |
|-------|---------|
| `SurveyActivityLog` | Detailed survey events |
| `SurveyResponseSnapshot` | Immutable response snapshots |
| `SpotlightExposureLog` | Spotlight university views |

### Services

| Service | Purpose |
|---------|---------|
| `SurveyActivityLogger` | Log survey events |
| `SurveyResponseLogger` | Log survey responses |

---

## 6. Helper Functions

**File**: `app/helpers.php`

### academic_options()

Access all dropdown options.

```php
$countries = academic_options('countries');
$value = academic_options('countries.us', 'default');
```

### get_qs_regions()

Get QS region definitions.

```php
$regions = get_qs_regions();
// ['americas' => 'Americas', ...]
```

### get_countries_by_region()

Get countries in a QS region.

```php
$countries = get_countries_by_region('americas');
// ['US', 'CA', 'MX', 'BR', ...]
```

---

## 7. Files Reference

| Type | Path |
|------|------|
| Controller | `app/Http/Controllers/DashboardController.php` |
| Model | `app/Models/ActivityLog.php` |
| Commands | `app/Console/Commands/` |
| Helper | `app/helpers.php` |
| Observer | `app/Observers/UniversityObserver.php` |
| Observer | `app/Observers/AcademicObserver.php` |
| Observer | `app/Observers/EmployerObserver.php` |
| Observer | `app/Observers/EmployerContactObserver.php` |
| Service | `app/Services/SurveyActivityLogger.php` |
| Service | `app/Services/SurveyResponseLogger.php` |

---

## 8. Scheduled Tasks

If applicable, scheduled commands would be registered in `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule): void
{
    // Example: Recalculate completeness daily
    $schedule->command('universities:calculate-completeness')
             ->daily()
             ->at('03:00');
}
```

---

## 9. Maintenance Operations

### Clear Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Clear Options Cache

```php
OptionsService::clearCache();
```

### Database Backup

Via Settings → Database Backup (Super Admin only)

### View Activity Logs

- Dashboard: Recent activity widget
- Entity pages: Activity tab
- Direct query: `ActivityLog::latest()->get()`
