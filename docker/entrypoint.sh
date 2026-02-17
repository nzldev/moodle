#!/usr/bin/env bash
set -euo pipefail

mkdir -p /var/www/moodledata
chown -R www-data:www-data /var/www/moodledata
chmod 0770 /var/www/moodledata

if [ ! -f /var/www/html/config.php ]; then
  touch /var/www/html/config.php
  chown www-data:www-data /var/www/html/config.php || true
  chmod 0666 /var/www/html/config.php || true
fi

exec "$@"
