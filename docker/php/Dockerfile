FROM php:8.3-fpm AS base

# Install dependencies
RUN apt-get update && apt-get install -y \
    git curl unzip libpng-dev libonig-dev libxml2-dev zip \
    libmariadb-dev default-mysql-client procps \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# :white_check_mark: Ensure Laravel writable directories always have correct permissions
RUN mkdir -p storage bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Development stage (with xdebug + redis)
FROM base AS base-dev
RUN pecl install xdebug redis \
    && docker-php-ext-enable xdebug redis

# Production stage
FROM base AS build
ENV APP_ENV=production
COPY --chown=www-data:www-data . .
RUN chmod -R 775 bootstrap/cache storage \
    && composer install --no-interaction --no-dev --optimize-autoloader \
    && php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache \
    && php artisan event:cache