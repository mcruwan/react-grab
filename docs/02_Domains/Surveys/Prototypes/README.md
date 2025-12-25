# Survey Prototypes

This directory contains the source HTML prototypes for QS surveys.

## Important: Deployment Setup

These prototypes need to be accessible via web browser. To make them work properly:

### Automatic Copy (Recommended)

The prototypes are automatically copied to `public/prototypes/surveys/` when accessed through the application.

### Manual Copy (If Needed)

If you add or update prototype files, copy them to the public folder:

```powershell
# Windows PowerShell
Copy-Item "docs\02_Domains\Surveys\Prototypes\*.html" "public\prototypes\surveys\" -Force
```

```bash
# Linux/Mac
cp docs/02_Domains/Surveys/Prototypes/*.html public/prototypes/surveys/
```

## File Structure

- **Source Location**: `docs/02_Domains/Surveys/Prototypes/` (version controlled)
- **Public Location**: `public/prototypes/surveys/` (gitignored, deployed separately)

## Access

Once deployed, prototypes are accessible through:
- **Settings → Prototypes** menu in the application
- Direct URL: `/prototypes/surveys/employer-survey-page1.html`

## Notes

- The `public/prototypes/` directory is gitignored to avoid duplication
- Always edit files in the `docs/` directory (source of truth)
- Remember to copy changes to `public/prototypes/surveys/` for testing
- On production deployment, ensure prototypes are copied to the public folder

