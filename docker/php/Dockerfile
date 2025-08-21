# Dockerfile

FROM php:8.2-fpm


RUN apt-get update \
    && apt-get install -y \
        zip unzip curl \
        libpng-dev libonig-dev libxml2-dev libpq-dev \
        libzip-dev \
    && docker-php-ext-configure zip \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip

# Copia o custom.ini
COPY custom.ini /usr/local/etc/php/conf.d/custom.ini

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY . /var/www

RUN mkdir -p /var/www/storage /var/www/bootstrap/cache \
    && chown -R www-data:www-data /var/www \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

WORKDIR /var/www

USER www-data
