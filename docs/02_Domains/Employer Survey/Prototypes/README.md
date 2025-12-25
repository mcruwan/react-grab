# Employer Survey Prototypes

This directory contains the HTML prototypes for the QS Global Employer Survey (23 pages).

## Files

- `index.html` - Landing page for the Employer Survey prototype
- `employer-survey-page1.html` through `employer-survey-page23.html` - Complete survey flow

## Survey Overview

**Total Pages:** 23  
**Survey Type:** Employer Reputation Survey  
**Purpose:** Contributes to QS World University Rankings® (15% weight)

## Important: Deployment Setup

These prototypes need to be accessible via web browser. To make them work properly:

### For Production Use

Copy these files to `public/prototypes/surveys/employer/`:

```powershell
# Windows PowerShell
$source = "docs\02_Domains\Employer Survey\Prototypes"
$dest = "public\prototypes\surveys\employer"
New-Item -ItemType Directory -Path $dest -Force | Out-Null
Copy-Item "$source\*.html" $dest -Force
```

```bash
# Linux/Mac
mkdir -p public/prototypes/surveys/employer
cp "docs/02_Domains/Employer Survey/Prototypes"/*.html public/prototypes/surveys/employer/
```

## Access

Once deployed, prototypes are accessible through:
- **Settings → Prototypes** menu in the application
- Direct URL: `/prototypes/surveys/employer/employer-survey-page1.html`
- Or start from: `/prototypes/surveys/employer/index.html`

## Documentation

For complete documentation of this survey, see:
- [Survey Overview](../SURVEY_OVERVIEW.md)
- [Flow Diagrams](../SURVEY_FLOW_DIAGRAMS.md)
- [Individual Page Documentation](../README.md)

## Notes

- These are front-end only prototypes for visual verification
- Data entered is not saved (uses URL parameters for page flow)
- Source of truth - edit files here, then copy to public folder
- The `public/prototypes/` directory is gitignored to avoid duplication

