# ============================================================
# All-in-one container: Apache + PHP 8.4 + MariaDB 11.4
# Used for ECS / single-container deployment (ephemeral DB)
# ============================================================
# Force amd64 so images built on Apple Silicon (arm64) run on ECS Fargate
FROM --platform=linux/amd64 php:8.4-apache

# ── System packages + MariaDB server (works on amd64 + arm64) ──
RUN apt-get update && \
    DEBIAN_FRONTEND=noninteractive apt-get install -y \
        mariadb-server \
        libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
        libzip-dev libonig-dev \
        unzip curl && \
    rm -rf /var/lib/apt/lists/*

# ── PHP extensions ──────────────────────────────────────────
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install pdo_mysql mysqli gd zip mbstring

# ── Apache modules ──────────────────────────────────────────
RUN a2enmod rewrite

# ── Disable default site ────────────────────────────────────
RUN a2dissite 000-default.conf || true

# ── Copy application code ──────────────────────────────────
COPY shared/              /var/www/shared/
COPY andykimrealty.com/    /var/www/andykimrealty.com/
COPY dmvshortsale.com/    /var/www/dmvshortsale.com/

# ── Copy Docker config files ───────────────────────────────
COPY docker/apache-vhosts.conf /etc/apache2/sites-enabled/vhosts.conf
COPY docker/php.ini            /usr/local/etc/php/conf.d/custom.ini
COPY docker/init-db.sh         /docker-entrypoint.d/init-db.sh
COPY docker/startup.sh         /usr/local/bin/startup.sh

RUN chmod +x /docker-entrypoint.d/init-db.sh /usr/local/bin/startup.sh

# ── Fix MySQL data directory permissions ────────────────────
RUN mkdir -p /var/run/mysqld && \
    chown mysql:mysql /var/run/mysqld

# ── Fix upload directory permissions (writable by Apache/PHP) ──
RUN mkdir -p /var/www/andykimrealty.com/uploads/blog \
             /var/www/andykimrealty.com/uploads/properties \
             /var/www/dmvshortsale.com/uploads/blog && \
    chown -R www-data:www-data /var/www/andykimrealty.com/uploads \
                               /var/www/dmvshortsale.com/uploads

# ── Environment variables ──────────────────────────────────
ENV DB_HOST=127.0.0.1 \
    DB_USER=akr_user \
    DB_PASS=AKR!test2026#db \
    DB_NAME=andykimrealty \
    MAIL_MODE=log \
    SHARED_PATH=/var/www/shared \
    MIGRATION_KEY=testmigrate

EXPOSE 80 81

CMD ["startup.sh"]
