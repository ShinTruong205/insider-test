# syntax=docker/dockerfile:1

FROM php:8.2-fpm-alpine

# Install system deps
RUN apk add --no-cache bash libzip-dev oniguruma-dev curl-dev sqlite sqlite-dev git icu-dev zlib-dev autoconf g++ make

# PHP extensions
RUN docker-php-ext-install pdo pdo_mysql pdo_sqlite mbstring zip intl

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files and install (prefer-dist, no dev optimized if APP_ENV=production)
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --no-progress

# Copy app
COPY . .

# Ensure storage/cache perms
RUN addgroup -g 1000 www && adduser -G www -g www -s /bin/sh -D www \
    && chown -R www:www storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

USER www

EXPOSE 9000

CMD ["php-fpm"]


