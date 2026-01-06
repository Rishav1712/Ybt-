#!/bin/sh
set -e

# Generate config/config.php from environment variables if it doesn't exist
CFG_FILE="/var/www/html/config/config.php"
if [ ! -f "$CFG_FILE" ]; then
  echo "Generating $CFG_FILE from environment variables..."
  cat > "$CFG_FILE" <<PHP
<?php
return [
  'db' => [
    'dsn' => 'mysql:host=' . (getenv('DB_HOST') ?: 'db') . ';dbname=' . (getenv('DB_NAME') ?: 'ybt_dev') . ';charset=utf8mb4',
    'user' => getenv('DB_USER') ?: 'ybt',
    'pass' => getenv('DB_PASS') ?: 'testpass123',
    'options' => [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
  ],
  'app' => [
    'base_url' => getenv('APP_BASE_URL') ?: 'http://localhost',
    'hmac_secret' => getenv('HMAC_SECRET') ?: 'replace_me'
  ],
  'mail' => [
    # Default to MailHog if present
    'smtp_host' => getenv('MAIL_SMTP_HOST') ?: (getenv('MAILHOG_HOST') ?: ''),
    'smtp_port' => getenv('MAIL_SMTP_PORT') ?: (getenv('MAILHOG_SMTP_PORT') ?: 1025),
    'smtp_user' => getenv('MAIL_SMTP_USER') ?: '',
    'smtp_pass' => getenv('MAIL_SMTP_PASS') ?: '',
    'smtp_secure' => 'tls',
    'smtp_from' => getenv('MAIL_SMTP_USER') ?: 'no-reply@localhost'
  ],
  'stripe' => [
    'secret_key' => getenv('STRIPE_SECRET') ?: '',
    'publishable_key' => getenv('STRIPE_PUBLISHABLE') ?: '',
    'webhook_secret' => getenv('STRIPE_WEBHOOK_SECRET') ?: ''
  ]
];
PHP
fi

# If DB init is requested, run migrations using mysql client if available
if [ "${MIGRATE:-1}" = "1" ]; then
  echo "Applying migrations..."
  if command -v mysql >/dev/null 2>&1; then
    MYSQL_HOST=${DB_HOST:-db}
    MYSQL_DB=${DB_NAME:-ybt_dev}
    MYSQL_USER=${DB_USER:-root}
    MYSQL_PASS=${DB_ROOT_PASS:-}
    for f in /var/www/html/scripts/*.sql; do
      echo "Applying $f"
      mysql -h "$MYSQL_HOST" -u root -p"$MYSQL_PASS" "$MYSQL_DB" < "$f" || true
    done
  else
    echo "mysql client not found in container; skipping apply"
  fi
fi

# exec the command
exec "$@"
