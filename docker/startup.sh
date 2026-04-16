#!/bin/bash
set -e

# ===== 1. Start MariaDB =====
echo "Starting MariaDB..."
service mariadb start || service mysql start

echo "Waiting for MariaDB to be ready..."
for i in $(seq 1 30); do
    if mysqladmin ping -h 127.0.0.1 --silent 2>/dev/null; then
        echo "MariaDB is ready."
        break
    fi
    sleep 1
done

# ===== 2. Create databases and user =====
echo "Initializing databases..."
/docker-entrypoint.d/init-db.sh

# ===== 3. Run migrations =====
echo "Running migrations for andykimrealty.com..."
if [ -f /var/www/andykimrealty.com/migrations/migrate.php ]; then
    php /var/www/andykimrealty.com/migrations/migrate.php --auto
fi

echo "Running migrations for dmvshortsale.com..."
if [ -f /var/www/dmvshortsale.com/migrations/migrate.php ]; then
    php /var/www/dmvshortsale.com/migrations/migrate.php --auto
fi

# ===== 4. Import seed data =====
echo "Importing seed data for andykimrealty.com..."
if [ -f /var/www/andykimrealty.com/seed/auto_import.php ]; then
    php /var/www/andykimrealty.com/seed/auto_import.php 2>&1 || true
fi

echo "Importing seed data for dmvshortsale.com..."
DMV_COUNT=$(mysql -u root -N -e "SELECT COUNT(*) FROM dmvshortsale.blogs;" 2>/dev/null || echo "0")
if [ "$DMV_COUNT" -lt "2" ]; then
    mysql --default-character-set=utf8mb4 -u root dmvshortsale < /var/www/dmvshortsale.com/seed/blogs.sql 2>/dev/null || true
    echo "  Imported DMV blog posts"
else
    echo "  DMV seed data already imported ($DMV_COUNT posts)"
fi

# ===== 5. Fix encoding (mojibake from backup) =====
echo "Fixing encoding for andykimrealty.com..."
if [ -f /var/www/andykimrealty.com/seed/fix_encoding.php ]; then
    php /var/www/andykimrealty.com/seed/fix_encoding.php auto 2>/dev/null || true
fi

# ===== 6. Start Apache =====
echo "Starting Apache in foreground..."
apache2-foreground
