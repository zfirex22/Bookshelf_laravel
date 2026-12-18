
#!/bin/sh

set -e

cd /var/www/html

php artisan config:cache

if [ ! -e public/storage ]; then
    php artisan storage:link
fi

php artisan migrate --force

php artisan db:seed --force

php-fpm -D

exec nginx -g "daemon off;"
