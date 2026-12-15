
#!/bin/sh

set -e

cd /var/www/html

php artisan config:cache

php artisan migrate --force

php artisan db:seed --force

php-fpm -D

exec nginx -g "daemon off;"
