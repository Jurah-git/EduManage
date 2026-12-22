# --------------------------------------------------
# Image PHP + Apache commune
# --------------------------------------------------
FROM php:8.2-apache AS base

RUN apt-get update && apt-get install -y --no-install-recommends \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    libcurl4-openssl-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        bcmath \
        exif \
        gd \
        zip \
        curl \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*
RUN if ! getent group 1000 >/dev/null; then groupadd -g 1000 render-secrets; fi \
    && usermod -a -G 1000 www-data

# Apache ecoute sur le port 10000 utilise par Render
RUN sed -ri 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -ri 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf \
    && sed -ri 's#DocumentRoot /var/www/html#DocumentRoot /var/www/html/public#' /etc/apache2/sites-available/000-default.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
    && echo "===== CONFIGURATION APACHE =====" \
    && cat /etc/apache2/sites-available/000-default.conf \
    && echo "===== DOCUMENT ROOT =====" \
    && grep -n DocumentRoot /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

EXPOSE 10000


# --------------------------------------------------
# Installation des dependances PHP
# --------------------------------------------------
FROM base AS vendor

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader


# --------------------------------------------------
# Compilation des fichiers CSS et JavaScript
# --------------------------------------------------
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package*.json ./

RUN npm ci

COPY . .

RUN npm run build


# --------------------------------------------------
# Image finale de production
# --------------------------------------------------
FROM base AS production

WORKDIR /var/www/html

COPY --chown=www-data:www-data . .

# Copie explicite des icÃ´nes PWA
COPY --chown=www-data:www-data public/pwa-icons/ ./public/pwa-icons/

# VÃ©rification des fichiers PWA pendant la construction
RUN echo "=== VERIFICATION DES ICONES PWA ===" \
    && ls -lah public/pwa-icons/ \
    && test -s public/pwa-icons/icon-192.png \
    && test -s public/pwa-icons/icon-512.png \
    && test -s public/pwa-icons/icon-maskable-512.png

COPY --from=vendor /var/www/html/vendor ./vendor

COPY --from=frontend /app/public/build ./public/build

# Diagnostic final du dossier public et de la configuration Apache
RUN echo "========== CONFIGURATION APACHE ==========" \
    && grep -n "DocumentRoot\|VirtualHost" /etc/apache2/sites-available/000-default.conf \
    && echo "========== SITES APACHE ==========" \
    && apache2ctl -S \
    && echo "========== DOSSIER PUBLIC ==========" \
    && ls -ld /var/www/html/public \
    && echo "========== DOSSIER ICONES FINAL ==========" \
    && ls -lah /var/www/html/public/pwa-icons/ \
    && echo "========== VERIFICATION ==========" \
    && test -s /var/www/html/public/pwa-icons/icon-192.png \
    && test -s /var/www/html/public/pwa-icons/icon-512.png \
    && test -s /var/www/html/public/pwa-icons/icon-maskable-512.png

RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/testing \
    storage/logs \
    storage/app/public \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache \
    && php artisan storage:link


CMD ["sh", "-c", "set -e; echo '========== DIAGNOSTIC AU DEMARRAGE =========='; echo 'DOSSIER PUBLIC'; ls -ld /var/www/html/public; echo 'DOSSIER ICONES'; ls -lah /var/www/html/public/pwa-icons/; echo 'VERIFICATION FICHIERS'; for f in icon-192.png icon-512.png icon-maskable-512.png; do if test -s /var/www/html/public/pwa-icons/$f; then echo \"$f : PRESENT\"; else echo \"$f : ABSENT\"; exit 1; fi; done; echo 'CONFIGURATION APACHE'; grep -n 'DocumentRoot\\|VirtualHost' /etc/apache2/sites-enabled/000-default.conf; echo '========== RECHERCHE ALIAS APACHE =========='; grep -RniE '^[[:space:]]*Alias[[:space:]]+/pwa-icons/' /etc/apache2 || true; echo '========== MIGRATIONS LARAVEL =========='; php artisan migrate --path=database/migrations/2026_12_08_204644_create_sessions_table.php --force && php artisan migrate --path=database/migrations/2026_12_01_180115_add_soft_deletes_to_users_table.php --force && php artisan migrate --path=database/migrations/2026_12_09_084600_create_push_subscriptions_table.php --force && php artisan migrate --path=database/migrations/2026_12_12_205305_create_abonnement_saas_table.php --force && php artisan migrate --path=database/migrations/2026_12_13_000104_add_idempotence_to_paiements_table.php --force && php artisan migrate --path=database/migrations/2026_12_16_183812_add_deleted_at_to_eleves_table.php --force && php artisan migrate --path=database/migrations/2026_12_19_200000_add_rappels_to_emprunts_table.php --force && php artisan migrate --path=database/migrations/2026_12_21_150000_add_comptes_demo.php --force && php artisan migrate --path=database/migrations/2026_12_21_180000_create_presences_scolaires.php --force && exec apache2-foreground"]
