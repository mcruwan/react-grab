# SS_Data - Laravel Application

Academic data management system built with Laravel 12, Tailwind CSS 4, and Alpine.js.

---

## 📋 Quick Links

- **[Deployment Guide](DEPLOYMENT_GUIDE.md)** - Complete deployment documentation
- **[Deployment Checklist](DEPLOYMENT_CHECKLIST.md)** - Quick reference checklist
- **[Deploy Script](deploy.sh)** - Automated deployment script for server

---

## 🚀 Deployment Overview

This project is configured for **local build, remote deploy** workflow:

1. **Build locally** - Run `npm run build` on your development machine
2. **Commit build files** - Production assets in `public/build/` are tracked by git
3. **Deploy to server** - Pull changes and run deployment script

### Why This Approach?

✅ No Node.js required on production server  
✅ Faster deployments (no build step on server)  
✅ Consistent builds across environments  
✅ Reduced server resources  

---

## 📦 Project Stack

- **Framework:** Laravel 12.0
- **PHP:** 8.2+
- **Frontend:** 
  - Tailwind CSS 4.0
  - Alpine.js 3.15
  - Vite 7.0
- **Database:** MySQL/PostgreSQL (SQLite for development)
- **Image Processing:** Intervention Image

---

## 🏗️ Local Development Setup

```bash
# 1. Clone repository
git clone <repository-url>
cd SS_Data

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Environment setup
cp .env.example .env
php artisan key:generate

# 5. Database setup
touch database/database.sqlite  # For SQLite
php artisan migrate
php artisan db:seed

# 6. Link storage
php artisan storage:link

# 7. Start development servers
composer dev
# Or manually:
# php artisan serve
# npm run dev
```

Visit: http://localhost:8000

---

## 🌍 Production Deployment

### Prerequisites

**Server Requirements:**
- PHP 8.2 or higher
- Composer
- MySQL/MariaDB or PostgreSQL
- Apache/Nginx web server
- SSL certificate (recommended)

**PHP Extensions:**
- BCMath, Ctype, Fileinfo, JSON, Mbstring
- OpenSSL, PDO, Tokenizer, XML
- GD (for image processing)

### First Time Deployment

#### Step 1: Prepare Locally
```bash
# Build production assets
npm run build

# Ensure build files are committed
git add public/build
git commit -m "Build production assets"
git push origin master
```

#### Step 2: Server Setup
```bash
# Clone repository
cd /var/www  # or your web root
git clone <repository-url> your-project-name
cd your-project-name

# Install dependencies (NO npm install needed!)
composer install --optimize-autoloader --no-dev

# Make deployment script executable
chmod +x deploy.sh

# Run first-time deployment
./deploy.sh --first-time
```

#### Step 3: Configure Environment
```bash
# Create and edit .env file
cp .env.example .env
nano .env

# Set these at minimum:
# - APP_ENV=production
# - APP_DEBUG=false
# - APP_URL=https://yourdomain.com
# - Database credentials
# - Mail settings

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate --force
```

#### Step 4: Set Permissions
```bash
# Set correct ownership
sudo chown -R www-data:www-data storage bootstrap/cache

# Set permissions
chmod -R 775 storage bootstrap/cache
```

#### Step 5: Configure Web Server

**Apache:** Point DocumentRoot to `/path/to/project/public`
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /var/www/your-project-name/public

    <Directory /var/www/your-project-name/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

**Nginx:** See DEPLOYMENT_GUIDE.md for Nginx configuration

### Regular Updates

#### Local Workflow
```bash
# 1. Make your changes
# 2. If frontend assets changed, rebuild:
npm run build

# 3. Commit everything (including build files)
git add .
git commit -m "Your update message"
git push origin master
```

#### Server Workflow
```bash
# Option A: Use deployment script (recommended)
./deploy.sh

# Option B: Manual deployment
git pull origin master
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
```

---

## 🔧 Configuration Files

### Key Files Overview

| File | Purpose | Deployed |
|------|---------|----------|
| `.env` | Environment config | ❌ Not in git (create on server) |
| `.env.example` | Environment template | ✅ |
| `.gitignore` | Git exclusions | ✅ |
| `composer.json` | PHP dependencies | ✅ |
| `package.json` | Node dependencies | ✅ |
| `vite.config.js` | Build configuration | ✅ |
| `public/build/` | **Production assets** | ✅ **Now tracked!** |
| `deploy.sh` | Deployment script | ✅ |

### Modified Files for Deployment

#### `.gitignore` - Updated
- ✅ Commented out `/public/build` so build files are now committed
- This allows deployment without running `npm build` on server

---

## 🛠️ Available Commands

### Composer Scripts
```bash
composer dev      # Start all development services
composer setup    # Initial project setup
composer test     # Run tests
```

### Artisan Commands
```bash
php artisan about            # System information
php artisan migrate         # Run migrations
php artisan db:seed         # Seed database
php artisan optimize        # Optimize for production
php artisan optimize:clear  # Clear all caches
```

### NPM Scripts
```bash
npm run dev    # Development mode with hot reload
npm run build  # Production build
```

---

## 📁 Project Structure

```
SS_Data/
├── app/                    # Application code
│   ├── Http/Controllers/  # Controllers
│   ├── Models/            # Eloquent models
│   └── Services/          # Business logic
├── config/                # Configuration files
├── database/
│   ├── migrations/        # Database migrations
│   └── seeders/           # Database seeders
├── public/
│   ├── build/             # 🔥 Production assets (now tracked!)
│   └── index.php          # Entry point
├── resources/
│   ├── css/               # Styles (Tailwind)
│   ├── js/                # JavaScript (Alpine.js)
│   └── views/             # Blade templates
├── routes/
│   └── web.php            # Web routes
├── storage/
│   ├── app/               # File uploads
│   └── logs/              # Application logs
├── .env.example           # Environment template
├── .gitignore             # Git exclusions
├── composer.json          # PHP dependencies
├── package.json           # Node dependencies
├── vite.config.js         # Vite configuration
├── deploy.sh              # 🚀 Deployment script
├── DEPLOYMENT_GUIDE.md    # 📖 Full deployment docs
└── DEPLOYMENT_CHECKLIST.md # ✅ Quick reference
```

---

## 🔐 Security Considerations

### Production Checklist

- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] Strong, unique `APP_KEY`
- [ ] Secure database credentials
- [ ] HTTPS enabled with valid SSL
- [ ] Directory permissions (775 for storage)
- [ ] `.env` file not in git repository
- [ ] Error pages don't expose sensitive info
- [ ] Regular backups configured
- [ ] Logs monitored regularly

### File Permissions

```bash
# Directories
chmod 755 /path/to/project
chmod 775 storage bootstrap/cache

# Ownership
chown -R www-data:www-data storage bootstrap/cache
```

---

## 🐛 Troubleshooting

### Common Issues

#### "500 Internal Server Error"
```bash
# Check permissions
chmod -R 775 storage bootstrap/cache

# Check logs
tail -f storage/logs/laravel.log

# Clear caches
php artisan optimize:clear
```

#### "Mix Manifest Not Found"
```bash
# Ensure build files exist
ls -la public/build/

# If missing, rebuild locally and push:
npm run build
git add public/build -f
git commit -m "Add build files"
git push
```

#### "No application encryption key"
```bash
php artisan key:generate
```

#### CSS/JS Changes Not Showing
```bash
# Clear browser cache
# Or on server:
php artisan view:clear
php artisan optimize:clear
```

#### Database Connection Issues
```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check .env settings
# Verify database exists and credentials are correct
```

---

## 📊 Performance Optimization

### Production Optimizations (Automated in deploy.sh)

```bash
# Config caching
php artisan config:cache

# Route caching
php artisan route:cache

# View compilation
php artisan view:cache

# Event caching
php artisan event:cache
```

### PHP OpCache (php.ini)
```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
```

---

## 📝 Logging

### View Logs
```bash
# Real-time log monitoring
tail -f storage/logs/laravel.log

# Last 50 lines
tail -n 50 storage/logs/laravel.log

# Search for errors
grep "ERROR" storage/logs/laravel.log
```

### Log Levels
- Production: `LOG_LEVEL=error`
- Troubleshooting: `LOG_LEVEL=debug`

---

## 🔄 Backup & Recovery

### Important Directories to Backup
- `storage/app/` - Uploaded files
- `.env` - Configuration
- Database dumps

### Database Backup
```bash
# MySQL
mysqldump -u username -p database_name > backup.sql

# Restore
mysql -u username -p database_name < backup.sql
```

---

## 📞 Support & Documentation

### Resources
- **Laravel Docs:** https://laravel.com/docs/12.x
- **Tailwind CSS:** https://tailwindcss.com/docs
- **Alpine.js:** https://alpinejs.dev

### Project Documentation
- [Full Deployment Guide](DEPLOYMENT_GUIDE.md)
- [Quick Checklist](DEPLOYMENT_CHECKLIST.md)
- [UI Design Guide](UI_DESIGN_GUIDE.md)
- [Development Guidelines](DEVELOPMENT_GUIDELINES.md)

---

## 📄 License

This project is open-sourced software licensed under the MIT license.

---

**Last Updated:** November 16, 2025  
**Version:** 1.0  
**Laravel:** 12.0  
**PHP:** 8.2+

