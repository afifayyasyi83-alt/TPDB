#!/bin/sh
set -e
PORT="${PORT:-10000}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
if [ -z "${APP_KEY:-}" ]; then
  echo "APP_KEY must be configured before starting the application." >&2
  exit 1
fi
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
php artisan migrate --force
php artisan db:seed --class=DeploySeeder --force
chown -R www-data:www-data database storage bootstrap/cache
exec apache2-foreground