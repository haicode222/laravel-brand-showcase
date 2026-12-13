#!/bin/sh
set -e

cd /var/www/html

mkdir -p \
    storage/app/public \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Sync image-built public assets into shared web volume without deleting /storage symlink
if [ -d /opt/hvl99-public ]; then
    cp -a /opt/hvl99-public/. /var/www/html/public/
fi

ln -sfn /var/www/html/storage/app/public /var/www/html/public/storage
chown -R www-data:www-data storage bootstrap/cache

if [ "${DB_CONNECTION:-mysql}" = "mysql" ] && [ -n "${DB_HOST:-}" ]; then
    echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306}..."
    attempts=0
    until php -r '
        $host = getenv("DB_HOST") ?: "db";
        $port = getenv("DB_PORT") ?: "3306";
        $db   = getenv("DB_DATABASE") ?: "brand_showcase_cms";
        $user = getenv("DB_USERNAME") ?: "root";
        $pass = getenv("DB_PASSWORD") ?: "";
        try {
            new PDO("mysql:host={$host};port={$port};dbname={$db}", $user, $pass, [PDO::ATTR_TIMEOUT => 2]);
            exit(0);
        } catch (Throwable $e) {
            exit(1);
        }
    ' >/dev/null 2>&1; do
        attempts=$((attempts + 1))
        if [ "$attempts" -ge 30 ]; then
            echo "MySQL did not become ready in time." >&2
            exit 1
        fi
        sleep 2
    done

    php artisan migrate --force
    php artisan db:seed --class=RbacSeeder --force

    # Seed initial demo CMS data and accounts only when users table is empty
    user_count=$(php -r '
        $host = getenv("DB_HOST") ?: "db";
        $port = getenv("DB_PORT") ?: "3306";
        $db   = getenv("DB_DATABASE") ?: "brand_showcase_cms";
        $user = getenv("DB_USERNAME") ?: "root";
        $pass = getenv("DB_PASSWORD") ?: "";
        $pdo = new PDO("mysql:host={$host};port={$port};dbname={$db}", $user, $pass);
        echo (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    ' 2>/dev/null || echo "0")

    if [ "$user_count" = "0" ]; then
        php artisan db:seed --force
    fi
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
