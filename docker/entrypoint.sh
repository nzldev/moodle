#!/usr/bin/env bash
set -euo pipefail

mkdir -p /var/www/moodledata
chown -R www-data:www-data /var/www/moodledata
chmod 0770 /var/www/moodledata

# Ensure plugin install/update checks can write under H5P library path.
if [ -d /var/www/html/public ]; then
  chown -R www-data:www-data /var/www/html/public || true
  chmod -R u+rwX,g+rX,o+rX /var/www/html/public || true
fi

# A zero-byte config.php blocks installation and breaks runtime.
if [ -f /var/www/html/config.php ] && [ ! -s /var/www/html/config.php ]; then
  rm -f /var/www/html/config.php
fi

if [ ! -f /var/www/html/config.php ]; then
  DB_HOST="${DB_HOST:-db}"
  DB_NAME="${DB_NAME:-moodle}"
  DB_USER="${DB_USER:-moodle}"
  DB_PASSWORD="${DB_PASSWORD:-moodlepass}"
  MOODLE_WWWROOT="${MOODLE_WWWROOT:-http://localhost:8080}"

  # Escape single quotes for safe insertion into PHP single-quoted strings.
  esc() {
    printf "%s" "$1" | sed "s/'/'\\\\''/g"
  }

  DB_HOST_ESC="$(esc "$DB_HOST")"
  DB_NAME_ESC="$(esc "$DB_NAME")"
  DB_USER_ESC="$(esc "$DB_USER")"
  DB_PASSWORD_ESC="$(esc "$DB_PASSWORD")"
  MOODLE_WWWROOT_ESC="$(esc "$MOODLE_WWWROOT")"

  cat > /var/www/html/config.php <<EOF
<?php
unset(\$CFG);
global \$CFG;
\$CFG = new stdClass();

\$CFG->dbtype = 'mariadb';
\$CFG->dblibrary = 'native';
\$CFG->dbhost = '${DB_HOST_ESC}';
\$CFG->dbname = '${DB_NAME_ESC}';
\$CFG->dbuser = '${DB_USER_ESC}';
\$CFG->dbpass = '${DB_PASSWORD_ESC}';
\$CFG->prefix = 'mdl_';
\$CFG->dboptions = [
  'dbpersist' => 0,
  'dbport' => 3306,
  'dbsocket' => '',
  'dbcollation' => 'utf8mb4_unicode_ci',
];

\$CFG->wwwroot = '${MOODLE_WWWROOT_ESC}';
\$CFG->dataroot = '/var/www/moodledata';
\$CFG->admin = 'admin';
\$CFG->routerconfigured = true;

\$CFG->directorypermissions = 02770;

require_once(__DIR__ . '/lib/setup.php');
EOF

  chown www-data:www-data /var/www/html/config.php || true
  chmod 0644 /var/www/html/config.php || true
fi

# Install Composer dependencies once if vendor is missing.
if [ -f /var/www/html/composer.json ] && [ ! -d /var/www/html/vendor ]; then
  if mkdir /tmp/moodle-composer-install.lock 2>/dev/null; then
    (
      cd /var/www/html
      composer install --no-dev --classmap-authoritative --no-interaction || true
    )
    rmdir /tmp/moodle-composer-install.lock || true
  else
    # Another container is installing dependencies. Wait briefly for completion.
    for _ in $(seq 1 60); do
      [ -d /var/www/html/vendor ] && break
      sleep 2
    done
  fi
fi

exec "$@"
