# Legacy Data Import Guide

## Overview
The Legacy Data Import system allows you to import last year's survey data into the current database structure. The system provides a staged approach where data is first uploaded to a temporary table, reviewed, and then selectively imported.

## Features
- ✅ CSV file upload with validation
- ✅ Staged import process (upload → review → import)
- ✅ University matching (find similar or create new)
- ✅ Duplicate email detection
- ✅ Batch selection and individual import
- ✅ Import status tracking (pending, imported, skipped, error)
- ✅ Manual control over which records to import

## Access
Navigate to: **Settings → Legacy Data** (Super Admin only)

## Usage Flow

### Step 1: Upload CSV File
1. Go to Settings → Legacy Data
2. Click "Upload CSV" button
3. Select your CSV file (must match the template format)
4. Click "Upload & Process"

The system will:
- Parse the CSV file
- Store records in the `legacy_survey_data` table with status "pending"
- Show summary of uploaded records

### Step 2: Review & Filter
On the main Legacy Data page, you can:
- View all uploaded records
- Filter by status, university, or search
- See statistics (total, pending, imported, errors, skipped)
- Select individual or multiple records

### Step 3: Preview Import
1. Select records to import (checkboxes)
2. Click "Preview Selected"
3. For each record, you will see:
   - **Legacy Data Summary**: Original data from CSV
   - **Duplicate Detection**: Warning if email already exists
   - **University Matching**: 
     - Automatic matching of similar universities
     - Option to select existing university
     - Option to create new university
     - Manual university name override

### Step 4: Process Import
1. Review each record's configuration
2. Choose action: Import or Skip
3. Configure university selection
4. Click "Process Import"

The system will:
- Create or use existing QS Survey for 2026 (last year)
- Create universities (if needed)
- Create academic records with status "legacy"
- Create email records
- Create survey participation record (shows they participated in 2026)
- Update legacy record with import status
- Skip duplicates automatically

## CSV Format

### Required Columns (in exact order):
1. Email
2. Given Name
3. Family Name
4. Gender
5. Title
6. Job Title
7. Job Classification
8. Department
9. University - Institution
10. Country
11. Number of years in academia
12. Broad Subject Categories
13. Specific Subjects 1
14. Specific Subjects 2
15. Specialized In
16. Regional Knowledge
17. Research
18. Teaching
19. Administration
20. Other
21. Social Engagement
22. influenced your decision
23. Where did you hear about the Signup facility - OTHER
24. URL

### Sample Data
See `public/samples/legacy_data_sample.csv` for example format.

### Download Template
Click "Download Template" button to get a CSV with proper headers.

## Field Mapping

### Academic Fields
- `Email` → AcademicEmail (status: 'active')
- `Given Name` → Academic.given_name
- `Family Name` → Academic.family_name
- `Gender` → Academic.gender
- `Title` → Academic.title
- `Job Title` → Academic.job_title
- `Job Classification` → Academic.job_classification
- `Department` → Academic.department
- `Number of years in academia` → Academic.years_in_academia
- `Broad Subject Categories` → Academic.broad_subject_categories (JSON array)
- `Specific Subjects 1` → Academic.specific_subject_1
- `Specific Subjects 2` → Academic.specific_subject_2
- `Specialized In` → Academic.specialized_in
- `Regional Knowledge` → Academic.regional_knowledge_main
- `Research/Teaching/Administration/Other` → Boolean fields
- `Social Engagement` → Academic.social_engagement
- `influenced your decision` → Academic.influenced_decision
- `Where did you hear about the Signup facility - OTHER` → Academic.source_recruitment_method
- `URL` → Academic.website_url

### University Fields
- `University - Institution` → University.name
- `Country` → University.country
- Auto-set: `status` = 'active', `data_source` = 'legacy_import'

### Status
All imported academics get status = **'legacy'**

## Import Status Values

- **pending**: Uploaded but not yet imported
- **imported**: Successfully imported into current structure
- **skipped**: Manually skipped during import
- **error**: Failed to import (see notes for reason)

## Survey Participation Tracking

When you import legacy data:
- System automatically checks for a QS Academic Survey for 2026
- If no survey exists, creates one: "QS AR 2026" (status: closed)
- Each imported academic gets a participation record showing they completed the 2026 survey
- This appears on the academic's **Participation** page
- Helps track that these are legacy academics from last year's survey

## University Matching Logic

The system uses intelligent matching to find similar universities:
1. Exact country match (if provided)
2. Name similarity (searches for matching words)
3. Shows up to 10 similar results
4. If no matches found, new university is created

## Duplicate Detection

The system automatically checks for duplicate emails:
- Searches the `academic_emails` table
- Shows warning if email exists
- Links to existing academic record
- Import will be automatically marked as error to prevent duplicates

## Bulk Actions

- **Select All**: Select all pending records on current page
- **Preview Selected**: Review and configure import for selected records
- **Delete Selected**: Remove selected records from legacy table

## Error Handling

Import errors are tracked in `import_notes` field:
- Duplicate email detection
- Missing required data
- University creation failures
- Database errors

## Database Tables

### `legacy_survey_data`
Temporary staging table for uploaded CSV data.

### Relationships
- `imported_to_academic_id` → Links to created Academic record
- Soft reference only (ON DELETE SET NULL)

## Technical Details

### Routes
- `GET /settings/legacy-data` - List page
- `GET /settings/legacy-data/upload` - Upload form
- `POST /settings/legacy-data/upload` - Process upload
- `POST /settings/legacy-data/preview` - Preview selected
- `POST /settings/legacy-data/import` - Execute import
- `DELETE /settings/legacy-data/{id}` - Delete record
- `POST /settings/legacy-data/bulk-destroy` - Bulk delete
- `GET /settings/legacy-data/template` - Download CSV template

### Models
- `App\Models\LegacySurveyData`

### Controllers
- `App\Http\Controllers\LegacyDataController`

### Views
- `resources/views/settings/legacy-data/index.blade.php`
- `resources/views/settings/legacy-data/upload.blade.php`
- `resources/views/settings/legacy-data/preview.blade.php`

## Migration Commands

```bash
# Run migrations to create table
php artisan migrate

# Check migration status
php artisan migrate:status
```

## Testing

### Manual Testing Checklist
- [ ] Upload CSV file
- [ ] View uploaded records
- [ ] Filter by status
- [ ] Search records
- [ ] Select multiple records
- [ ] Preview import
- [ ] Test university matching
- [ ] Test duplicate detection
- [ ] Execute import
- [ ] Verify academic created
- [ ] Verify email created
- [ ] Verify university linked/created
- [ ] Test error handling
- [ ] Delete records
- [ ] Download template

### Sample Test Data
Use the provided sample CSV at `public/samples/legacy_data_sample.csv`

## Troubleshooting

### CSV Upload Fails
- Check file format (must be CSV or TXT)
- Verify file size (max 10MB)
- Ensure header row exists
- Check for special characters

### Import Errors
- Review `import_notes` field in legacy table
- Check Laravel logs: `storage/logs/laravel.log`
- Verify universities exist or can be created
- Check for duplicate emails

### University Not Matching
- Check spelling and formatting
- Verify country matches exactly
- Use manual university selection in preview
- Create university manually first if needed

## Security Notes

- Feature restricted to Super Admin users only
- All imports are logged in activity logs
- Transaction support prevents partial imports
- Duplicate prevention protects data integrity

## Future Enhancements

Potential improvements:
- Excel file support (.xlsx)
- Advanced fuzzy matching algorithms
- Bulk university mapping configuration
- Import history and rollback
- Email validation and verification
- Automated duplicate merging options

