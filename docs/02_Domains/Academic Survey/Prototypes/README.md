# Academic Survey Prototypes

This directory contains the HTML prototypes for the QS Global Academic Survey (13 pages with conditional branching).

## Files

- `index.html` - Landing page for the Academic Survey prototype
- `academic-survey-page1.html` through `academic-survey-page13.html` - Complete survey flow
  - Includes conditional pages: `page10a.html` and `page10b.html`

## Survey Overview

**Total Pages:** 13 (variable due to conditional logic)  
**Survey Type:** Academic Reputation Survey  
**Purpose:** Contributes to QS World University Rankings® (30% weight)

## Important: Deployment Setup

These prototypes need to be accessible via web browser. To make them work properly:

### For Production Use

Copy these files to `public/prototypes/surveys/academic/`:

```powershell
# Windows PowerShell
$source = "docs\02_Domains\Academic Survey\Prototypes"
$dest = "public\prototypes\surveys\academic"
New-Item -ItemType Directory -Path $dest -Force | Out-Null
Copy-Item "$source\*.html" $dest -Force
```

```bash
# Linux/Mac
mkdir -p public/prototypes/surveys/academic
cp "docs/02_Domains/Academic Survey/Prototypes"/*.html public/prototypes/surveys/academic/
```

## Access

Once deployed, prototypes are accessible through:
- **Settings → Prototypes** menu in the application
- Direct URL: `/prototypes/surveys/academic/academic-survey-page1.html`
- Or start from: `/prototypes/surveys/academic/index.html`

## Documentation

For complete documentation of this survey, see:
- [Survey Overview](../SURVEY_OVERVIEW.md)
- [Flow Diagrams](../SURVEY_FLOW_DIAGRAMS.md)
- [Individual Page Documentation](../DOMAIN_ACADEMICS.md)

## Notes

- These are front-end only prototypes for visual verification
- Data entered is not saved (uses URL parameters for page flow)
- Demonstrates complex conditional logic (broad categories, specific subjects, education level)
- Source of truth - edit files here, then copy to public folder
- The `public/prototypes/` directory is gitignored to avoid duplication

