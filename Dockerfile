FROM node:24-bookworm-slim AS assets
WORKDIR /app
COPY package*.json vite.config.js ./
RUN if [ -f package-lock.json ]; then npm ci; else npm install; fi
COPY resources ./resources
RUN npm run build

FROM php:8.4-fpm-bookworm AS app
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --no-autoloader
COPY --chown=www-data:www-data . .
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build
RUN install -d -o www-data -g www-data bootstrap/cache storage/app/media \
    storage/framework/cache/data storage/framework/sessions storage/framework/views \
    storage/framework/testing/disks storage/logs vendor/pestphp/pest/.temp \
    vendor/pestphp/pest-plugin-mutate/.temp/pest-mutate-cache /var/www/.composer/cache \
    && install -m 0644 /dev/null .env \
    && composer install --no-interaction --prefer-dist \
    && chown -R www-data:www-data bootstrap/cache storage \
        vendor/pestphp/pest-plugin-mutate/.temp /var/www/.composer
USER www-data

FROM nginx:stable-alpine AS web
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public
