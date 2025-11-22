# Deployment Guide

## Production Deployment Checklist

### 1. Environment Configuration

```bash
# Copy and configure environment
cp .env.example .env
nano .env
```

**Critical Settings:**
```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:... # Generate with: php artisan key:generate

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=multitenant_master
DB_USERNAME=your-username
DB_PASSWORD=your-secure-password

TENANT_ISOLATION_STRATEGY=shared # or separate
TENANT_SHARED_DB_NAME=multitenant_shared
```

### 2. Install Dependencies

```bash
composer install --optimize-autoloader --no-dev
```

### 3. Database Setup

```bash
# Create databases
mysql -u root -p
```

```sql
CREATE DATABASE multitenant_master CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE multitenant_shared CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
# Run migrations
php artisan migrate --force

# Seed initial data
php artisan db:seed --force
```

### 4. Optimize Application

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### 5. Set Permissions

```bash
# Storage and cache directories
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 6. Web Server Configuration

#### Nginx Configuration

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/laravel-multitenant-saas/public;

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

#### Apache Configuration

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /var/www/laravel-multitenant-saas/public

    <Directory /var/www/laravel-multitenant-saas/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

### 7. SSL Certificate (Let's Encrypt)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Obtain certificate
sudo certbot --nginx -d yourdomain.com

# Auto-renewal
sudo certbot renew --dry-run
```

### 8. Queue Worker (Optional)

```bash
# Install Supervisor
sudo apt install supervisor

# Create configuration
sudo nano /etc/supervisor/conf.d/laravel-worker.conf
```

```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/laravel-multitenant-saas/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/laravel-multitenant-saas/storage/logs/worker.log
```

```bash
# Start supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laravel-worker:*
```

### 9. Monitoring & Logging

```bash
# Set up log rotation
sudo nano /etc/logrotate.d/laravel
```

```
/var/www/laravel-multitenant-saas/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
}
```

### 10. Backup Strategy

```bash
# Database backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/database"

# Backup master database
mysqldump -u username -p password multitenant_master > $BACKUP_DIR/master_$DATE.sql

# Backup shared database
mysqldump -u username -p password multitenant_shared > $BACKUP_DIR/shared_$DATE.sql

# Compress
gzip $BACKUP_DIR/*.sql

# Delete backups older than 30 days
find $BACKUP_DIR -name "*.sql.gz" -mtime +30 -delete
```

```bash
# Add to crontab
crontab -e
```

```
0 2 * * * /path/to/backup-script.sh
```

## Creating New Tenants in Production

### Shared Database Tenant

```php
php artisan tinker
```

```php
$tenant = \App\Models\Tenant::create([
    'name' => 'New Company',
    'tenant_code' => 'newco',
    'isolation_strategy' => 'shared',
    'database_name' => 'multitenant_shared',
    'is_active' => true,
]);

// Create admin user
$user = \App\Models\User::create([
    'tenant_id' => $tenant->id,
    'name' => 'Admin User',
    'email' => 'admin@newco.com',
    'password' => bcrypt('secure-password'),
]);

// Assign admin role
$adminRole = \App\Models\Role::where('slug', 'admin')->first();
$user->roles()->attach($adminRole->id);
```

### Separate Database Tenant

```bash
# 1. Create database
mysql -u root -p
```

```sql
CREATE DATABASE tenant_newco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON tenant_newco.* TO 'username'@'localhost';
FLUSH PRIVILEGES;
```

```php
// 2. Create tenant record
php artisan tinker
```

```php
$tenant = \App\Models\Tenant::create([
    'name' => 'New Company',
    'tenant_code' => 'newco',
    'isolation_strategy' => 'separate',
    'database_name' => 'tenant_newco',
    'database_host' => '127.0.0.1',
    'database_username' => 'username',
    'database_password' => 'password',
    'is_active' => true,
]);
```

```bash
# 3. Run migrations for tenant database
php artisan migrate --database=tenant_newco
```

```php
// 4. Create admin user (in tenant database context)
// Make a request with ?tenant=newco to switch context, then:
$user = \App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@newco.com',
    'password' => bcrypt('secure-password'),
]);

$adminRole = \App\Models\Role::where('slug', 'admin')->first();
$user->roles()->attach($adminRole->id);
```

## Health Checks

```bash
# Check application status
php artisan about

# Check database connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check queue workers
php artisan queue:monitor

# Check logs
tail -f storage/logs/laravel.log
```

## Troubleshooting

### Database Connection Issues
```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPdo();

# Clear config cache
php artisan config:clear
```

### Permission Issues
```bash
# Fix storage permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Performance Issues
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Rebuild caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Security Hardening

1. **Disable debug mode in production**
2. **Use strong database passwords**
3. **Enable HTTPS only**
4. **Set up firewall rules**
5. **Regular security updates**
6. **Monitor logs for suspicious activity**
7. **Implement rate limiting**
8. **Use environment variables for secrets**
9. **Regular backups**
10. **Database encryption at rest**
