# Multiple Survey URLs Implementation

## Overview
Implemented a system to track multiple survey links per participant. This allows you to record all survey URLs sent to each academic, including replacement links when the original ones are broken.

## Database Changes

### New Table: `participation_survey_urls`
Created a separate table to store multiple URLs for each participation:

```sql
- id
- qs_survey_participation_id (foreign key)
- url (string, 2048 chars)
- received_at (date, nullable)
- status (enum: 'active', 'broken', 'expired', 'used')
- notes (text, nullable)
- sequence (integer) - tracks the order, latest = highest number
- timestamps
```

### Data Migration
- Existing URLs from `qs_survey_participations.unique_survey_url` were automatically migrated to the new table during migration
- Old fields (`unique_survey_url`, `url_received_at`, `notes`) remain for backwards compatibility

## Features

### 1. URL Status Tracking
Each URL can have one of four statuses:
- **Active** (green) - Currently valid link
- **Broken** (red) - Link is not working
- **Expired** (gray) - Link has expired
- **Used** (blue) - Link was already used

### 2. URL Management Interface
The Survey URL column now displays:
- Latest/most recent URL with status indicator
- Date received
- Badge showing additional URLs count (e.g., "+2 more URLs")
- Quick copy button
- Manage URLs button to open modal

### 3. Manage URLs Modal
Click "+ Add URL" or the manage button to open a modal that shows:
- **All URLs** for the participant (latest first)
- Each URL displays:
  - Status badge (Active/Broken/Expired/Used)
  - Sequence number
  - "Latest" badge for the most recent
  - Full URL (selectable text)
  - Date received
  - Notes (if any)
  - Copy, Edit, and Delete buttons

### 4. Adding New URLs
Within the modal, use the "Add New URL" form:
- **Survey URL** (required) - The Qualtrics link
- **Date Received** - When you received it (with "Today" quick button)
- **Status** - Select Active/Broken/Expired/Used
- **Notes** - Optional notes (e.g., "Replacement after original expired")

### 5. Editing URLs
- Click the edit icon (pencil) on any URL
- Form pre-fills with current data
- Make changes and click "Update URL"
- Click "Cancel Edit" to abort

### 6. Deleting URLs
- Click the delete icon (trash) on any URL
- Confirms before deletion
- Cannot delete if it's the only URL (recommended to keep URL history)

## API Endpoints

New routes added for URL management:

```php
// Add new URL to a participation
POST   /qs-surveys/{survey}/participants/{participation}/urls

// Update an existing URL
PATCH  /qs-surveys/{survey}/participants/{participation}/urls/{url}

// Delete a URL
DELETE /qs-surveys/{survey}/participants/{participation}/urls/{url}
```

## Model Relationships

### QsSurveyParticipation Model
New methods:
- `surveyUrls()` - Get all URLs for this participation (ordered by sequence desc)
- `getLatestActiveUrlAttribute()` - Get the most recent active URL
- `getPrimarySurveyUrlAttribute()` - Get primary URL (backwards compatible)
- `hasSurveyUrls()` - Check if participation has any URLs
- `getSurveyUrlCountAttribute()` - Count of URLs

### ParticipationSurveyUrl Model
New model with methods:
- `isActive()`, `isBroken()` - Status checks
- `markAsBroken()`, `markAsUsed()` - Update status
- `getTruncatedUrlAttribute()` - Get shortened URL for display
- `getStatusBadgeClassAttribute()` - Get CSS class for status badge

## Use Cases

### Scenario 1: Original Link Broken
1. Academic reports link is broken
2. Open "Manage Survey URLs" for that academic
3. Edit the existing URL and change status to "Broken"
4. Add notes: "Link reported as broken by academic on [date]"
5. Click "+ Add URL" at bottom of modal
6. Paste new replacement link from QS
7. Set status as "Active"
8. Add notes: "Replacement link sent after original was broken"
9. Click "Add URL"

Now you have both URLs recorded - the broken one and the new active one.

### Scenario 2: QS Sends Multiple Links
1. Receive first link from QS
2. Click "+ Add URL" for the academic
3. Paste URL, set date received, add notes
4. Later receive a second link
5. Open "Manage Survey URLs" again
6. Add the second URL with new date received
7. Original URL automatically marked as older (lower sequence)
8. Latest URL shows first with "Latest" badge

### Scenario 3: Tracking Used Links
When an academic completes the survey:
1. Open "Manage Survey URLs"
2. Click edit on the URL they used
3. Change status to "Used"
4. Save

## Display Logic

### Survey URL Column Shows:
- **When 1 URL exists**: Shows that URL with status indicator
- **When multiple URLs exist**: 
  - Shows latest URL
  - Badge: "+X more URLs"
  - Click manage button to see all

### Statistics Card "With Survey URL":
- Counts participations that have at least one URL in the new system
- Updates automatically as URLs are added

## Backwards Compatibility

- Old `unique_survey_url` field still works
- `getPrimarySurveyUrlAttribute()` checks new table first, then falls back to old field
- Existing code continues to work without modification

## Technical Details

### JSON Data Encoding
URLs are passed to the modal using base64-encoded JSON to avoid JavaScript syntax errors:
```blade
@click="openUrlsModal({{ $participation->id }}, JSON.parse(atob('{{ base64_encode(json_encode($urlsJson)) }}')))"
```

### Sequence Management
- New URLs get `max(sequence) + 1`
- Latest URL = highest sequence number
- Ensures chronological order is maintained

## Files Modified

1. **Migration**: `database/migrations/2025_12_06_100000_create_participation_survey_urls_table.php`
2. **Model**: `app/Models/ParticipationSurveyUrl.php` (new)
3. **Model**: `app/Models/QsSurveyParticipation.php` (updated relationships)
4. **Controller**: `app/Http/Controllers/QsSurveyController.php` (added URL management methods)
5. **Routes**: `routes/web.php` (added 3 new routes)
6. **View**: `resources/views/qs-surveys/show.blade.php` (updated display & added modal)

## Migration Applied

Run successfully on: 2025-12-06
- Table created: `participation_survey_urls`
- Existing URLs migrated automatically

## Summary

The system now supports:
✅ Multiple survey links per participant
✅ URL status tracking (Active/Broken/Expired/Used)
✅ Date received tracking
✅ Notes for each URL
✅ Chronological ordering (sequence)
✅ Full CRUD operations (Create, Read, Update, Delete)
✅ Visual indication of latest URL
✅ Quick copy functionality
✅ Backwards compatibility with existing data

This ensures you can track all links sent to each academic, maintain a complete audit trail, and easily identify which link is currently valid.



