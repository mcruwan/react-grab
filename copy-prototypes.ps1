# Copy Prototype Files to Public Directory
# Run this script on the production server after pulling latest code

Write-Host "📋 Copying prototype files..." -ForegroundColor Yellow

# Create directory if it doesn't exist
$destDir = "public\prototypes\surveys"
if (-not (Test-Path $destDir)) {
    New-Item -ItemType Directory -Path $destDir -Force | Out-Null
}

# Copy Academic Survey prototypes
$academicSource = "docs\02_Domains\Academic Survey\Prototypes"
if (Test-Path $academicSource) {
    Copy-Item "$academicSource\*.html" $destDir -Force
    Write-Host "✓ Copied Academic Survey prototypes" -ForegroundColor Green
}

# Copy Employer Survey prototypes
$employerSource = "docs\02_Domains\Employer Survey\Prototypes"
if (Test-Path $employerSource) {
    Copy-Item "$employerSource\*.html" $destDir -Force
    Write-Host "✓ Copied Employer Survey prototypes" -ForegroundColor Green
}

# Copy Survey index
$surveySource = "docs\02_Domains\Surveys\Prototypes"
if (Test-Path $surveySource) {
    Copy-Item "$surveySource\*.html" $destDir -Force
    Write-Host "✓ Copied Survey index" -ForegroundColor Green
}

Write-Host "✅ Prototype files copied successfully!" -ForegroundColor Green














