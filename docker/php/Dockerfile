FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    libpq-dev \
    zip unzip git curl \
 && docker-php-ext-install pdo_pgsql

RUN pecl install xdebug \
 && docker-php-ext-enable xdebug

COPY xdebug.ini /usr/local/etc/php/conf.d/99-xdebug.ini

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
