# Deployment Guide

## A. Docker (disarankan)

Prasyarat: Docker + Docker Compose.

```bash
git clone <repo> lms-enterprise && cd lms-enterprise
cp .env.example .env
# set DB sesuai docker-compose:
#   DB_HOST=mysql  DB_DATABASE=lms_enterprise  DB_USERNAME=lms  DB_PASSWORD=secret
#   REDIS_HOST=redis  QUEUE_CONNECTION=database (atau redis)

docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
```

Layanan yang berjalan: `app` (php-fpm), `nginx` (port 8000), `mysql`, `redis`, `queue` (worker).
Buka http://localhost:8000.

Rebuild aset frontend di dalam container bila perlu:
```bash
docker compose exec app npm install && docker compose exec app npm run build
```

## B. VPS / Shared (manual)

Prasyarat: PHP 8.2+, Composer, Node 18+, MySQL 8, Nginx.

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
# edit .env (APP_ENV=production, APP_DEBUG=false, kredensial DB, MAIL, dll.)
php artisan migrate --seed --force
php artisan storage:link
npm install && npm run build

php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Nginx (contoh)
```
server {
    listen 80;
    server_name lms.example.com;
    root /var/www/lms-enterprise/public;
    index index.php;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    }
    location ~ /\.(?!well-known).* { deny all; }
}
```

### Queue worker (Supervisor)
```ini
[program:lms-worker]
command=php /var/www/lms-enterprise/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/lms-enterprise/storage/logs/worker.log
```

### Scheduler (cron)
```
* * * * * cd /var/www/lms-enterprise && php artisan schedule:run >> /dev/null 2>&1
```

## Checklist Produksi

- `APP_DEBUG=false`, `APP_ENV=production`
- HTTPS aktif (sertifikat TLS), `SESSION_SECURE_COOKIE=true`
- Set `MIDTRANS_*` / `XENDIT_*` bila pakai pembayaran
- Konfigurasi `MAIL_*` (SMTP) untuk notifikasi email
- Backup database terjadwal
- `php artisan optimize` setelah deploy
- Permission folder: `chown -R www-data:www-data storage bootstrap/cache`
