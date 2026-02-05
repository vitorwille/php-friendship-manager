#!/bin/sh
set -e

echo "Waiting for database at ${DB_HOST:-mysql-php-crud-api}..."
until php -r "try { new PDO('mysql:host=' . getenv('DB_HOST') . ';charset=utf8mb4', getenv('DB_USER'), getenv('DB_PASS')); } catch(Exception \$e){ exit(1); }" >/dev/null 2>&1; do
  sleep 2
done

echo "[ .. ] Database is available — running init script..."
php /var/www/html/init_db.php || true

exec "$@"
