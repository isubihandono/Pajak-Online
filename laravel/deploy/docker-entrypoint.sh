#!/bin/sh

echo "Installing PHP packages..."
if [ -d /var/www/vendor ]; then
    composer --working-dir=/var/www/html update --no-dev --optimize-autoloader --no-interaction --no-progress
else
    composer --working-dir=/var/www/html install --no-dev --optimize-autoloader --no-interaction --no-progress
fi
echo "OK"

# TODO Remove temporary quick fix
# docker-php-entrypoint "$@"
cd /var/www/html && php artisan serve --host=0.0.0.0 --port=8000
