
# -------- base composer image --------
FROM composer:2 AS composer_base

# -------- PHP runtime image --------
FROM php:8.3-fpm-alpine AS app

# System deps
RUN apk add --no-cache git curl libpng-dev libjpeg-turbo-dev libzip-dev oniguruma-dev icu-dev tzdata bash \
    && docker-php-ext-configure gd --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mbstring gd zip intl

# Install Node (for building assets if needed by Laravel)
RUN apk add --no-cache nodejs npm

# Create app dir
WORKDIR /var/www/html

# Copy composer from composer image
COPY --from=composer_base /usr/bin/composer /usr/bin/composer

# Build ARGs
ARG APP_NAME="top5"
ARG LARAVEL_VERSION="^11.0"

# Create Laravel project if not exists
RUN test -f artisan || composer create-project --prefer-dist laravel/laravel:"${LARAVEL_VERSION}" .

# Require Sanctum & Laravel Pint (optional) & Laravel Sail (optional)
RUN composer require laravel/sanctum "^4.0" \
    && php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider" --tag="config" --force \
    && php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider" --tag="migrations" --force

# Copy overlay (our app code) on top of fresh Laravel
COPY app_overlay/ /var/www/html/

# Optimize & permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && php artisan key:generate || true

EXPOSE 9000
CMD ["php-fpm"]
