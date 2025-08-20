#!/bin/bash

set -e

echo "Starting Laravel Entrypoint..."

# Set permission (optional jika tidak diset di Dockerfile)
echo "Setting permissions for storage and bootstrap/cache..."
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Symlink ke public/storage jika belum ada
#if [ ! -L "/var/www/html/public/storage" ]; then
#  echo "Creating storage symlink..."
php artisan storage:link
# fi

# Clear & cache
echo "Clearing and caching config and routes..."
php artisan config:clear
php artisan cache:clear
php artisan config:cache
# php artisan route:cache
php artisan view:cache

# Jalankan supervisor (default CMD container)
echo "Launching supervisord..."
exec "$@"
