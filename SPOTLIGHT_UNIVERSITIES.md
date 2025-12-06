# Spotlight Universities Feature

## Overview

The Spotlight Universities feature allows administrators to configure specific universities to appear in academic survey voting pages with controlled exposure quotas. Universities will be randomly mixed into the domestic/international lists based on each academic's country until their target appearances are reached.

---

## Key Concepts

### What is a Spotlight?
A "spotlight" is a configuration that ensures a specific university appears in the survey voting lists for a set number of academics. For example:
- University ABC needs to be shown to 200 academics
- The system will include it in voting lists until 200 academics have seen it
- Once the quota is reached, it stops appearing

### Domestic vs International Classification
The same university can appear as **domestic** or **international** depending on the academic's country:
- If a Malaysian academic takes the survey → Malaysian universities appear in the **Domestic** list
- If a Singaporean academic takes the survey → Malaysian universities appear in the **International** list

### Random Positioning
Spotlight universities are **not highlighted or prioritized visually**. They:
- Appear at random positions within their respective lists
- Look identical to regular universities
- Are shuffled with other universities to prevent bias

---

## How to Use

### Accessing the Feature
1. Log in as a Super Admin
2. Navigate to **Settings** → **Spotlight Universities**

### Adding a New Spotlight

1. Click **"Add Spotlight"** button
2. Fill in the form:
   - **Survey**: Select which survey this spotlight applies to
   - **University**: Choose from existing universities in the database
   - **Target Exposures**: How many academics should see this university (1-10,000)
   - **Participant Type**: Academic Survey (Employer coming soon)
   - **Status**: Active (start immediately) or Paused (configure now, activate later)
   - **Notes**: Optional admin notes

3. Click **"Create Spotlight"**

### Managing Spotlights

From the index page, you can:
- **View Analytics**: See detailed exposure statistics
- **Edit**: Modify target exposures, status, or notes
- **Delete**: Remove the spotlight (also deletes exposure logs)

### Understanding the Dashboard

#### Summary Cards (Top of Page)
| Card | Description |
|------|-------------|
| Active Spotlights | Number of spotlights currently running |
| Exposures Today | Total academics who saw spotlights today |
| Average Progress | Average completion % across active spotlights |
| Completion Rate | % of spotlights that have reached their target |

#### Per-Spotlight Statistics
| Metric | Description |
|--------|-------------|
| Progress Bar | Visual indicator of current/target exposures |
| Rate | Average exposures per day |
| ETA | Estimated date to reach target |
| Status | Active (green), Paused (yellow), Completed (blue) |

### Detailed Analytics View

Click the analytics icon on any spotlight to see:
- **Distribution**: Domestic vs International breakdown
- **Daily Trend**: Last 7 days exposure chart
- **Recent Exposures**: Last 20 academics who saw this spotlight
- **Projected Completion**: Timeline with ETA

---

## Technical Details

### How Exposures are Counted

1. When an academic reaches **Page 4** (University Voting) of the survey
2. The system checks for eligible spotlights:
   - Status = Active
   - Current exposures < Target exposures
   - Academic hasn't already seen this spotlight
   - Not the academic's own university
3. Eligible spotlights are injected into the appropriate list (domestic/international)
4. An exposure is logged immediately when the page loads
5. The counter increments atomically

### "Complete Ongoing" Behavior

If a spotlight reaches its quota while academics are actively taking surveys:
- Academics who **already started** will still see it (their exposure was logged)
- **New** academics starting the survey will not see it

### Deduplication

If a spotlight university also exists in the regular university database:
- The system excludes it from the regular query
- It only appears once (as a spotlight)
- No duplicate entries in voting lists

### Database Schema

```
spotlight_universities
├── id
├── qs_survey_id (FK → qs_surveys)
├── university_id (FK → universities)
├── target_exposures (int)
├── current_exposures (int, default 0)
├── participant_type (string: Academic/Employer)
├── status (enum: active/paused/completed)
├── notes (text, nullable)
└── timestamps

spotlight_exposure_logs
├── id
├── spotlight_university_id (FK)
├── participant_type (string)
├── participant_id (int)
├── shown_as (enum: domestic/international)
└── created_at
```

### Constraints
- Unique: `(qs_survey_id, university_id, participant_type)` - prevents duplicate spotlights
- Each academic can only see a spotlight once (logged in exposure_logs)

---

## Best Practices

### Setting Target Exposures
- Consider the total number of academics in your survey
- A target of 200 means 200 different academics will see it
- Higher targets = more visibility but takes longer to complete

### Monitoring Progress
- Use the dashboard to track progress
- ETA is calculated based on daily rate - more active surveys = faster completion
- Check "Exposures Today" to gauge survey activity

### Pausing vs Deleting
- **Pause**: Temporarily stop exposures, can resume later (preserves data)
- **Delete**: Permanently remove spotlight and all exposure logs

### Multiple Spotlights per Survey
You can add multiple spotlights to the same survey. Each operates independently:
- Different universities can have different target quotas
- All eligible spotlights appear for each academic (in random positions)

---

## Limitations

1. **Per-Survey Quotas**: Targets are per survey, not global
2. **Academic Surveys Only**: Employer survey support is planned but not yet implemented
3. **No Subject Filtering**: Spotlights appear to all academics regardless of subject area
4. **Existing Universities Only**: Must select from universities already in the database

---

## Troubleshooting

### Spotlight Not Appearing
Check that:
- Status is "Active"
- Current exposures < Target exposures
- Survey is active
- It's not the academic's own university

### ETA Shows "No Data"
- ETA requires at least one exposure to calculate daily rate
- Wait for the first exposure to occur

### Quota Exceeded Slightly
- Normal behavior due to concurrent access
- If 5 academics load the page simultaneously at quota 199, all 5 may see it (204 total)
- The "complete ongoing" design prioritizes user experience

---

## File Locations

| Component | Path |
|-----------|------|
| Controller | `app/Http/Controllers/SpotlightUniversityController.php` |
| Service | `app/Services/SpotlightService.php` |
| Models | `app/Models/SpotlightUniversity.php`, `app/Models/SpotlightExposureLog.php` |
| Views | `resources/views/settings/spotlight/` |
| Migrations | `database/migrations/2025_12_04_200000_create_spotlight_universities_table.php` |
| Routes | `routes/web.php` (under settings prefix) |
| Integration | `app/Http/Controllers/QsSurveyController.php` → `getPage4_5Data()` |

