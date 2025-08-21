FROM php:8.2-fpm


RUN apt-get update \
    && apt-get install -y \
        zip unzip curl \
        libpng-dev libonig-dev libxml2-dev libpq-dev \
        libzip-dev \
    && docker-php-ext-configure zip \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip

# PHP configs
COPY custom.ini /usr/local/etc/php/conf.d/custom.ini

# Instala Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copia os arquivos da aplicação
COPY . /var/www

# Define diretório de trabalho
WORKDIR /var/www

# Instala dependências PHP e otimiza (como root)
RUN composer install --no-dev --optimize-autoloader \
    && php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache \
    && mkdir -p storage bootstrap/cache \
    && chown -R www-data:www-data /var/www \
    && chmod -R 775 storage bootstrap/cache

# Usa usuário seguro
USER www-data
