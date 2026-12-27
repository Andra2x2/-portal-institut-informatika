# syntax=docker/dockerfile:1

# ============================================================
# Tahap 1: Build aset frontend (Vite -> public/build)
# ============================================================
FROM node:24-bookworm-slim AS frontend

WORKDIR /app

COPY package.json package-lock.json .npmrc ./
RUN npm ci

COPY . .
RUN npm run build

# ============================================================
# Tahap 2: PHP 8.4 dengan FrankenPHP/Caddy
# ============================================================
FROM dunglas/frankenphp:1-php8.4-bookworm AS app

ENV COMPOSER_ALLOW_SUPERUSER=1

# Ekstensi yang dibutuhkan Laravel + PostgreSQL (Supabase).
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpq-dev \
        libicu-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-configure intl \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_pgsql \
        intl \
        zip \
        bcmath \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Dependensi Composer production (tanpa menjalankan script artisan;
# .env tidak ikut terbawa karena dikecualikan melalui .dockerignore).
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-interaction \
        --prefer-dist \
        --no-scripts \
        --no-progress

# Seluruh aplikasi, lalu hasil build frontend dari tahap pertama.
COPY . .
COPY --from=frontend /app/public/build ./public/build

# Autoloader produksi tanpa menjalankan optimize/script artisan.
# Manifest package Laravel akan dibangun saat runtime pertama kali.
RUN composer dump-autoload --optimize --no-dev --no-scripts

COPY Caddyfile /etc/caddy/Caddyfile

RUN mkdir -p \
        storage/logs \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
