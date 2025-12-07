# Legacy Data Import - Quick Start Guide

## 🚀 Getting Started in 5 Minutes

### Step 1: Access the Feature
1. Log in as **Super Admin**
2. Go to **Settings** (gear icon in navbar)
3. Click **Legacy Data** in the left sidebar

### Step 2: Prepare Your CSV
Your CSV must have these 24 columns in exact order:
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

**Don't have the template?** Click "Download Template" on the Legacy Data page.

**Have sample data?** Check `public/samples/legacy_data_sample.csv`

### Step 3: Upload CSV
1. Click **Upload CSV** button
2. Select your CSV file (max 10MB)
3. Click **Upload & Process**
4. Wait for processing (shows success message with count)

### Step 4: Review Records
You'll see all uploaded records with:
- **Statistics**: Total, Pending, Imported, Errors, Skipped
- **Filters**: Status, University, Search
- **Actions**: Select records to import

### Step 5: Import Selected Records
1. Check boxes next to records you want to import
2. Click **Preview Selected**
3. For each record:
   - Review the data
   - **University Matching**: 
     - Select existing university from dropdown (if similar ones found)
     - OR leave blank to create new university
   - **Duplicate Check**: 
     - Red warning if email already exists
     - Automatic skip to prevent duplicates
   - Choose: **Import** or **Skip**
4. Click **Process Import**

### Step 6: Verify Import
After import:
- Check success message (shows counts)
- View errors if any
- Click eye icon to view imported academics
- Check Universities page for new universities
- Check Academics page for new academics with "legacy" status

## 🎯 What Gets Created

When you import a record:
- ✅ **QS Survey** for 2026 (created once if doesn't exist)
- ✅ **Academic** record (status: "legacy")
- ✅ **Academic Email** record (status: "active")
- ✅ **University** (if doesn't exist, or links to existing)
- ✅ **Survey Participation** record (shows they completed 2026 survey)

## ⚠️ Important Notes

- **Duplicate Emails**: System automatically detects and prevents duplicate imports
- **University Matching**: System finds similar universities to avoid duplicates
- **Batch Operations**: You can select multiple records at once
- **Status Tracking**: All records tracked (pending → imported/skipped/error)
- **Transaction Safety**: Imports use transactions (all or nothing)
- **Reversible**: You can delete legacy records anytime (doesn't delete imported academics)

## 🔍 Tips

1. **Start Small**: Upload 5-10 records first to test
2. **Check Duplicates**: Filter by "error" status to find duplicate emails
3. **Review Universities**: Use university filter to group by institution
4. **Batch Import**: Select all pending records at once for efficiency
5. **Manual Control**: Always preview before final import

## 📊 Status Meanings

| Status | Meaning |
|--------|---------|
| **Pending** | Uploaded, ready to import |
| **Imported** | Successfully imported to database |
| **Skipped** | Manually skipped during import |
| **Error** | Failed (check notes for reason) |

## 🆘 Troubleshooting

### Upload fails
- Check CSV format matches template exactly
- Ensure file size under 10MB
- Verify first row is headers

### Import fails
- Check for duplicate emails
- Verify university names are reasonable
- Review error messages in notes column

### Can't find imported academic
- Go to Academics page
- Filter by Status = "legacy"
- Search by email or name

## 📚 More Information

- **Full Guide**: See `LEGACY_DATA_IMPORT_GUIDE.md`
- **Technical Details**: See `LEGACY_IMPORT_IMPLEMENTATION_SUMMARY.md`
- **Sample Data**: See `public/samples/legacy_data_sample.csv`

## ✅ Checklist

Use this checklist for your first import:

- [ ] Download CSV template
- [ ] Prepare your data in correct format
- [ ] Upload CSV file
- [ ] Review uploaded records
- [ ] Filter and select records to import
- [ ] Preview import configuration
- [ ] Check university matching
- [ ] Review duplicate warnings
- [ ] Process import
- [ ] Verify academics created
- [ ] Check emails created
- [ ] Verify universities linked

---

**Need Help?** Refer to the full documentation or contact system administrator.

