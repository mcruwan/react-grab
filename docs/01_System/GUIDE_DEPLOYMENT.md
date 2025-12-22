# Deployment Guide - SS_Data Laravel Project

## Pre-Deployment Checklist ✓

### ✅ Already Configured
1. **Build System**: Vite configured properly (`vite.config.js`)
2. **Assets Built**: Production assets exist in `public/build/`
3. **Git Configuration**: `.gitignore` properly excludes:
   - `/node_modules`
   - `/vendor` 
   - `.env` files
   - `/public/build` (assets will be built locally)
   - `/public/hot`
   - `/storage/*.key`

### 📋 Pre-Deployment Steps (Local)

#### 1. Build Production Assets
```bash
# Install dependencies (if not already done)
npm install

# Build for production
npm run build
```
This will create optimized assets in `public/build/` directory.

#### 2. Optimize Composer Autoloader
```bash
composer install --optimize-autoloader --no-dev
```

#### 3. Test Locally
Ensure everything works on your local environment before deploying.

---

## Server Requirements

### PHP Requirements
- PHP >= 8.2
- Extensions:
  - BCMath
  - Ctype
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PDO
  - Tokenizer
  - XML
  - GD (for Intervention Image)

### Additional Requirements
- Composer
- MySQL/MariaDB or PostgreSQL
- Web server (Apache/Nginx)

---

## Deployment Steps to Live Server

### 1. Initial Server Setup

#### A. Clone Repository (First Time Only)
```bash
cd /path/to/your/web/root
git clone <your-repository-url> .
```

#### B. Install Dependencies
```bash
# Install PHP dependencies (production only)
composer install --optimize-autoloader --no-dev

# DO NOT run npm install or npm build on server
# We build locally and commit the build folder
```

### 2. Environment Configuration

#### Create `.env` file on server
```bash
cp .env.example .env
nano .env  # or vi .env
```

#### Essential `.env` Settings:
```env
APP_NAME="Your App Name"
APP_ENV=production
APP_KEY=  # Will generate in next step
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

MAIL_MAILER=smtp
MAIL_HOST=your_mail_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

#### Generate Application Key
```bash
php artisan key:generate
```

### 3. Storage and Permissions

#### Set Proper Permissions
```bash
# Storage and cache directories must be writable
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Or if your server uses a different user (e.g., nginx)
chown -R nginx:nginx storage bootstrap/cache
```

#### Create Storage Link
```bash
php artisan storage:link
```

### 4. Database Setup

```bash
# Run migrations
php artisan migrate --force

# Seed database (if needed)
php artisan db:seed --force
```

### 5. Optimize Laravel

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Cache events
php artisan event:cache
```

---

## Web Server Configuration

### Apache Configuration
Your `.htaccess` is already configured. Ensure:

1. **Document Root** points to `public` directory
   ```
   DocumentRoot /path/to/your/project/public
   ```

2. **mod_rewrite** is enabled
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

3. **AllowOverride** is set to `All` in Apache config

### Nginx Configuration (Alternative)
If using Nginx, add this to your site config:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/your/project/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## Updating the Application

### Local Build Process
```bash
# 1. Make your changes locally
git add .
git commit -m "Your changes"

# 2. Build assets locally
npm run build

# 3. Add build files to git
git add public/build -f
git commit -m "Update production assets"

# 4. Push to repository
git push origin master
```

### Server Update Process
```bash
# 1. Pull latest changes
git pull origin master

# 2. Update dependencies if needed
composer install --optimize-autoloader --no-dev

# 3. Run migrations if any
php artisan migrate --force

# 4. Clear and recache everything
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 5. Restart queue workers if using queues
php artisan queue:restart
```

---

## Important Security Notes

### ⚠️ Production Security Checklist

- [ ] `APP_DEBUG=false` in production `.env`
- [ ] `APP_ENV=production` in production `.env`
- [ ] Strong `APP_KEY` generated
- [ ] Database credentials secured
- [ ] Storage directories have correct permissions (775)
- [ ] `.env` file is NOT in git repository
- [ ] HTTPS enabled with SSL certificate
- [ ] Regular backups configured
- [ ] Error logging configured in `/storage/logs`

---

## Troubleshooting

### Common Issues

#### 1. "500 Internal Server Error"
- Check storage permissions: `chmod -R 775 storage bootstrap/cache`
- Check Laravel logs: `storage/logs/laravel.log`
- Verify `.env` configuration
- Clear all caches

#### 2. "Mix Manifest Not Found"
- Ensure `public/build/manifest.json` exists
- Run `npm run build` locally and commit

#### 3. "No Application Encryption Key"
- Run: `php artisan key:generate`

#### 4. CSS/JS Not Loading
- Check if build files exist in `public/build/`
- Verify file permissions
- Check browser console for 404 errors
- Clear Laravel view cache: `php artisan view:clear`

#### 5. Database Connection Issues
- Verify database credentials in `.env`
- Ensure database exists
- Check MySQL/PostgreSQL service is running
- Test connection: `php artisan tinker` then `DB::connection()->getPdo();`

---

## Git Configuration for Build Files

Since you want to build locally and push to server, you need to **EXCLUDE** `public/build` from `.gitignore`:

### Current `.gitignore` (Line 16)
```
/public/build
```

### Option 1: Track Build Files (Recommended for your workflow)
**Remove** line 16 from `.gitignore` so build files are committed to repository.

### Option 2: Use .gitattributes
Keep `.gitignore` as is and create `.gitattributes`:
```
public/build/* linguist-generated=true
```

---

## Queue Workers (Optional)

If using queues in production, set up a supervisor or systemd service:

### Supervisor Configuration
```ini
[program:ss-data-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/your/project/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/your/project/storage/logs/worker.log
```

---

## Scheduled Tasks (Cron)

Add to crontab if using Laravel scheduler:
```bash
* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
```

---

## Backup Strategy

### Database Backup
The application includes a built-in database backup feature accessible at `/settings/database-backup`.

**Important for Coolify Deployments:**
To preserve backups across deployments, you need to configure a persistent volume:

1. **In Coolify:**
   - Go to your application settings
   - Navigate to "Volumes" or "Persistent Storage"
   - Add a new volume:
     - **Host Path:** `/data/your-app-name/backups` (or your preferred path)
     - **Container Path:** `/app/storage/backups` (or match your BACKUP_STORAGE_PATH)

2. **In your `.env` file:**
   ```env
   # Set this to the persistent volume path inside the container
   BACKUP_STORAGE_PATH=/app/storage/backups
   ```
   
   Or if using a different mount point:
   ```env
   BACKUP_STORAGE_PATH=/data/backups
   ```

3. **Verify the path exists:**
   After deployment, ensure the directory exists and has proper permissions:
   ```bash
   mkdir -p /app/storage/backups
   chmod -R 775 /app/storage/backups
   ```

**Note:** If `BACKUP_STORAGE_PATH` is not set, backups will default to `storage/app/backups` which will be lost on redeployment.

### File Backup
Important directories to backup:
- `/storage/app` (uploaded files)
- `.env` file
- Database dumps (now configurable via `BACKUP_STORAGE_PATH`)

---

## Performance Optimization

### Enable OPcache
In `php.ini`:
```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
```

### Redis (Optional)
For better caching performance, consider using Redis:
```env
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

---

## Contact & Support

For issues or questions about this deployment:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Review this guide
3. Check Laravel documentation: https://laravel.com/docs

---

**Last Updated:** November 16, 2025
**Laravel Version:** 12.0
**PHP Version:** 8.2+

