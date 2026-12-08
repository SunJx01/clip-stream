
#!/bin/sh
set -e

mkdir -p database storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

touch database/database.sqlite

chown -R www-data:www-data database storage bootstrap/cache
chmod -R 775 database storage bootstrap/cache

php artisan migrate --force
php artisan storage:link || true

# Start Laravel queue worker automatically
php artisan queue:work --sleep=3 --tries=3 --timeout=90 &

# Keep Apache running in the foreground
exec apache2-foreground
