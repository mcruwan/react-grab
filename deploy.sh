#!/bin/bash

# Laravel Deployment Script for SS_Data Project
# Usage: ./deploy.sh [--first-time]

set -e  # Exit on error

echo "🚀 Starting deployment..."

# Check if this is first time deployment
FIRST_TIME=false
if [ "$1" = "--first-time" ]; then
    FIRST_TIME=true
    echo "📦 First time deployment mode"
fi

# Colors for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Step 1: Pull latest code
echo -e "${YELLOW}📥 Pulling latest code...${NC}"
git pull origin master

# Step 2: Install/Update Composer dependencies
echo -e "${YELLOW}📦 Installing Composer dependencies...${NC}"
composer install --optimize-autoloader --no-dev

# Step 3: Run migrations (if any)
echo -e "${YELLOW}🗄️  Running database migrations...${NC}"
php artisan migrate --force

# Step 4: Clear all caches
echo -e "${YELLOW}🧹 Clearing caches...${NC}"
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Step 5: Rebuild caches
echo -e "${YELLOW}⚡ Rebuilding caches...${NC}"
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Step 6: Restart queue workers (if using queues)
if [ -f "artisan" ]; then
    echo -e "${YELLOW}🔄 Restarting queue workers...${NC}"
    php artisan queue:restart 2>/dev/null || echo "No queue workers to restart"
fi

# Step 7: First time setup only
if [ "$FIRST_TIME" = true ]; then
    echo -e "${YELLOW}🔐 Running first-time setup...${NC}"
    
    # Create storage link
    php artisan storage:link
    
    # Set permissions
    echo -e "${YELLOW}📁 Setting permissions...${NC}"
    chmod -R 775 storage bootstrap/cache
    
    # Seed database (optional - uncomment if needed)
    # php artisan db:seed --force
fi

# Step 8: Verify deployment
echo -e "${YELLOW}✅ Verifying deployment...${NC}"
php artisan about

echo -e "${GREEN}✨ Deployment completed successfully!${NC}"
echo ""
echo "📋 Post-deployment checklist:"
echo "  - Check application is accessible"
echo "  - Test critical functionality"
echo "  - Monitor error logs: tail -f storage/logs/laravel.log"
echo ""

