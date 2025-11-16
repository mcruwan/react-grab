# Quick Deployment Checklist

## 🏗️ Before First Deployment

### Local Setup
- [ ] `.gitignore` updated to commit build files (✅ Done)
- [ ] Build production assets: `npm run build`
- [ ] Test application locally
- [ ] Commit and push all changes including build files

### Server Requirements Check
- [ ] PHP 8.2 or higher installed
- [ ] Required PHP extensions (see DEPLOYMENT_GUIDE.md)
- [ ] Composer installed
- [ ] Database server (MySQL/PostgreSQL)
- [ ] Web server configured (Apache/Nginx)

---

## 📦 Initial Server Deployment

### 1. Clone & Install
```bash
git clone <your-repo-url> /path/to/project
cd /path/to/project
composer install --optimize-autoloader --no-dev
```

### 2. Environment Setup
```bash
cp .env.example .env
nano .env  # Configure database, mail, app settings
php artisan key:generate
```

### 3. Permissions
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
php artisan storage:link
```

### 4. Database
```bash
php artisan migrate --force
php artisan db:seed --force  # If needed
```

### 5. Optimize
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### 6. Web Server
- [ ] Document root points to `/public` directory
- [ ] Apache: `mod_rewrite` enabled
- [ ] Test site loads correctly

---

## 🔄 Regular Updates

### Local (Before Push)
```bash
# 1. Make changes
# 2. Test locally
npm run build  # If assets changed
git add .
git commit -m "Description"
git push origin master
```

### Server (After Push)
```bash
cd /path/to/project
git pull origin master
composer install --optimize-autoloader --no-dev  # If composer.json changed
php artisan migrate --force  # If migrations added
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## ✅ Production .env Critical Settings

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database credentials
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password

# Mail configuration
MAIL_MAILER=smtp
MAIL_HOST=your_mail_host
```

---

## 🚨 Security Checklist

- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] Strong database password
- [ ] `.env` file not in git
- [ ] Storage permissions (775)
- [ ] HTTPS enabled
- [ ] Regular backups configured

---

## 🐛 Quick Troubleshooting

| Issue | Solution |
|-------|----------|
| 500 Error | Check `storage/logs/laravel.log` |
| Permission Error | `chmod -R 775 storage bootstrap/cache` |
| CSS/JS not loading | Verify `public/build/` exists and is committed |
| Database error | Check `.env` database credentials |
| Config cached | `php artisan config:clear` |

---

## 📞 Important Commands

```bash
# View logs
tail -f storage/logs/laravel.log

# Clear all caches
php artisan optimize:clear

# Rebuild all caches
php artisan optimize

# Check Laravel status
php artisan about

# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

---

**Full documentation:** See `DEPLOYMENT_GUIDE.md`

