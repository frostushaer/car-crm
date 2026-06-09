# Car Rental CRM - Deployment Guide

This document outlines the recommended production environment, configuration requirements, and manual deployment checklist for the Car Rental CRM application.

## 1. Recommended Production Stack

This application is a traditional Laravel monolith. It does not currently require Docker, Kubernetes, or complex microservice orchestration.

- **OS:** Ubuntu 22.04 LTS (recommended for DigitalOcean Droplets or AWS EC2)
- **Web Server:** Nginx or Apache
- **PHP:** PHP 8.2+
- **Database:** MySQL 8.0+ or PostgreSQL (SQLite is acceptable for local dev or extremely low-traffic initial testing, but a managed relational DB is strongly recommended for production).
- **Process Monitor:** Supervisor (for Laravel queues)
- **SSL:** Let's Encrypt / Certbot

## 2. Environment Configuration (`.env`)

When setting up the production environment, ensure the following `.env` variables are strictly configured:

### Application Core
```env
APP_ENV=production
APP_DEBUG=false          # CRITICAL: Never set to true in production
APP_URL=https://your-domain.com  # Must include https://
```

### Database
Update to use your production database credentials. If using managed AWS RDS or DigitalOcean Managed Databases, place those credentials here.
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=car_crm
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password
```

### Storage and Filesystems
Customer documents are stored securely. 
```env
# Use 'local' if storing on the VPS disk. 
# Use 's3' if you have configured an AWS S3 bucket for scalable storage.
FILESYSTEM_DISK=local 
```

### Queues (Background Jobs)
Notifications, confirmation emails, and alerts require a background queue worker.
```env
# Do NOT use 'sync' in production as it will block user requests.
QUEUE_CONNECTION=database 
```

### Email configuration
Required for Booking Confirmation emails to function.
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org # Or your preferred SMTP provider
MAIL_PORT=587
MAIL_USERNAME=your_smtp_username
MAIL_PASSWORD=your_smtp_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="no-reply@your-domain.com"
MAIL_FROM_NAME="Car Rental CRM"
```

---

## 3. Deployment Checklist

Follow these steps sequentially when deploying to a fresh Ubuntu VPS (DigitalOcean/AWS).

### Initial Setup & Code Deployment
- [ ] Install PHP 8.2, Nginx, MySQL, and Composer on the server.
- [ ] Clone the repository into `/var/www/car-crm`.
- [ ] Run `composer install --optimize-autoloader --no-dev`.
- [ ] Copy `.env.example` to `.env` and configure the production values.
- [ ] Run `php artisan key:generate` to secure sessions.

### Storage & Permissions
- [ ] Create the storage symlink so public assets are accessible:
  ```bash
  php artisan storage:link
  ```
- [ ] Ensure the web server (usually `www-data`) owns the storage and bootstrap cache directories:
  ```bash
  sudo chown -R www-data:www-data storage bootstrap/cache
  sudo chmod -R 775 storage bootstrap/cache
  ```

### Database & Migrations
- [ ] Create the MySQL database and user.
- [ ] Run the database migrations (this will set up the schema and audit logs):
  ```bash
  php artisan migrate --force
  ```
- [ ] Run any initial seeders if necessary (e.g., to create the first Admin account):
  ```bash
  php artisan db:seed --force
  ```

### Queue Workers
- [ ] Install Supervisor: `sudo apt-get install supervisor`.
- [ ] Create a Supervisor configuration file (`/etc/supervisor/conf.d/car-crm-worker.conf`):
  ```ini
  [program:car-crm-worker]
  process_name=%(program_name)s_%(process_num)02d
  command=php /var/www/car-crm/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
  autostart=true
  autorestart=true
  stopasgroup=true
  killasgroup=true
  user=www-data
  numprocs=1
  redirect_stderr=true
  stdout_logfile=/var/www/car-crm/storage/logs/worker.log
  stopwaitsecs=3600
  ```
- [ ] Start the queue worker:
  ```bash
  sudo supervisorctl reread
  sudo supervisorctl update
  sudo supervisorctl start car-crm-worker:*
  ```

### Performance Optimization
Run these commands to cache configurations and routes for maximum performance:
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`

### Web Server & SSL
- [ ] Configure the Nginx virtual host, pointing the `root` directive to `/var/www/car-crm/public`.
- [ ] Run Certbot to provision a free Let's Encrypt SSL certificate.

---

## 4. Rollback & Sanity Check

If the deployment fails or behaves unexpectedly:
1. **Clear Caches:** Run `php artisan optimize:clear` to flush stale configurations.
2. **Check Logs:** Inspect `storage/logs/laravel.log` for immediate application errors.
3. **Queue Health:** Verify Supervisor is running with `sudo supervisorctl status`.
4. **Maintenance Mode:** If a rollback requires time, put the site in maintenance mode:
   ```bash
   php artisan down --secret="bypass-token"
   ```
   *(You can bypass maintenance mode by visiting `https://your-domain.com/bypass-token`)*
