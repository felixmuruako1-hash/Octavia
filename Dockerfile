# syntax=docker/dockerfile:1

# ---- Composer dependencies -------------------------------------------------
FROM composer:2 AS vendor
WORKDIR /app
COPY database/ database/
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --ignore-platform-req=ext-pcntl \
    --ignore-platform-req=ext-posix

# ---- Frontend assets --------------------------------------------------------
FROM node:22-alpine AS frontend
WORKDIR /app

# Vite inlines VITE_* vars into the built JS at `npm run build` time by
# reading them from the process environment -- it never sees .env, which is
# deliberately excluded from the build context (.dockerignore) so secrets
# never get baked into an image layer. These four are the one set the
# built JS actually needs at runtime (Echo/Reverb's public connection
# details, not secrets), passed in as build args instead -- see the
# matching `args:` on the `app`/`nginx` services in docker-compose.yml.
ARG VITE_REVERB_APP_KEY
ARG VITE_REVERB_HOST
ARG VITE_REVERB_PORT
ARG VITE_REVERB_SCHEME
ENV VITE_REVERB_APP_KEY=$VITE_REVERB_APP_KEY \
    VITE_REVERB_HOST=$VITE_REVERB_HOST \
    VITE_REVERB_PORT=$VITE_REVERB_PORT \
    VITE_REVERB_SCHEME=$VITE_REVERB_SCHEME

COPY package.json package-lock.json ./
RUN npm ci
COPY resources/ resources/
COPY vite.config.js ./
COPY --from=vendor /app/vendor/ vendor/
COPY . .
RUN npm run build

# ---- PHP-FPM runtime ---------------------------------------------------------
FROM php:8.3-fpm-alpine AS app

RUN apk add --no-cache \
        icu-libs libzip libpng freetype libjpeg-turbo oniguruma \
        supervisor \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        icu-dev libzip-dev libpng-dev freetype-dev libjpeg-turbo-dev oniguruma-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql mysqli bcmath intl zip gd pcntl opcache exif \
    && pecl install redis && docker-php-ext-enable redis \
    && apk del --no-cache .build-deps

WORKDIR /var/www/html

COPY --from=vendor /app/vendor/ vendor/
COPY . .
COPY --from=frontend /app/public/build/ public/build/

COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/zz-opcache.ini
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-octavia.ini

RUN addgroup -g 1000 octavia && adduser -D -u 1000 -G octavia octavia \
    && chown -R octavia:octavia /var/www/html \
    && chmod -R 775 storage bootstrap/cache

USER octavia

EXPOSE 9000
CMD ["php-fpm"]

# ---- Nginx runtime (static assets only; PHP is proxied to `app` over FastCGI)
FROM nginx:1.27-alpine AS web

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=frontend /app/public/ /var/www/html/public/

# `php artisan storage:link` (run once, in the `app` container) only creates
# this symlink in app's own filesystem copy of public/ -- meaningless here,
# since this is a separate image with its own independent public/, and nginx
# is what actually serves static files. Baking the symlink in at build time
# instead means it resolves through the `storage` named volume both
# containers mount at runtime, exposing whatever app actually wrote there.
RUN ln -sf ../storage/app/public /var/www/html/public/storage

EXPOSE 80
CMD ["nginx", "-g", "daemon off;"]
