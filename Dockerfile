# ===== Build PHP-FPM image untuk Laravel 12 =====
FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    bash git curl libpng-dev libjpeg-turbo-dev freetype-dev \
    libzip-dev zip unzip icu-dev oniguruma-dev mysql-client nodejs npm

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd zip intl

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev \
    && npm install && npm run build \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
