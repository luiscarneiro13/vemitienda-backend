#!/bin/sh
set -e

cd /var/www

if [ "$1" = "php-fpm" ] && [ -d /var/www/public-image ]; then
    rm -rf /var/www/public/build
    cp -a /var/www/public-image/. /var/www/public/
    ln -sfn /var/www/storage/app/public /var/www/public/storage
    chown -R www-data:www-data /var/www/public/build || true
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
