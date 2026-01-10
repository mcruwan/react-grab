#!/usr/bin/env pwsh
# Deploy react-grab to SS_Data project

Write-Host "Building react-grab..." -ForegroundColor Cyan

# Navigate to react-grab package
Set-Location "C:\xampp\htdocs\react-grab\packages\react-grab"

# Build CSS
Write-Host "`n1. Building CSS..." -ForegroundColor Yellow
pnpm run css:build

# Build package
Write-Host "`n2. Building package..." -ForegroundColor Yellow
$env:NODE_ENV = "production"
pnpm exec tsup

# Copy to SS_Data
Write-Host "`n3. Copying to SS_Data..." -ForegroundColor Yellow
Copy-Item -Path "dist\index.global.js" -Destination "C:\xampp\htdocs\SS_Data\public\react-grab-custom.js" -Force

Write-Host "`n✅ Deployment complete!" -ForegroundColor Green
Write-Host "Reload your browser to see changes.`n" -ForegroundColor Cyan



