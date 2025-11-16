#!/bin/bash

# Local Build Script for SS_Data Project
# Run this before committing changes that affect frontend assets

set -e  # Exit on error

# Colors for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo "🔨 Building production assets..."
echo ""

# Check if node_modules exists
if [ ! -d "node_modules" ]; then
    echo -e "${YELLOW}📦 Installing Node dependencies first...${NC}"
    npm install
    echo ""
fi

# Build assets
echo -e "${YELLOW}⚡ Running Vite build...${NC}"
npm run build

# Check if build was successful
if [ -d "public/build" ] && [ -f "public/build/manifest.json" ]; then
    echo ""
    echo -e "${GREEN}✅ Build completed successfully!${NC}"
    echo ""
    echo "📋 Build output:"
    ls -lh public/build/assets/
    echo ""
    echo "✨ Next steps:"
    echo "  1. Test your application locally"
    echo "  2. Commit the build files:"
    echo "     git add public/build"
    echo "     git commit -m 'Build production assets'"
    echo "  3. Push to repository:"
    echo "     git push origin master"
    echo ""
else
    echo -e "${RED}❌ Build failed! Check the output above for errors.${NC}"
    exit 1
fi

