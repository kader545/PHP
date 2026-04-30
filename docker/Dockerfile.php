FROM php:8.2-fpm-alpine

# Extensions PHP requises
RUN apk add --no-cache \
    postgresql-dev libpq-dev \
    libpng-dev libjpeg-turbo-dev \
    freetype-dev zip unzip curl git

RUN docker-php-ext-install pdo pdo_pgsql pgsql bcmath gd opcache pcntl

# Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Config PHP pour production
RUN echo "opcache.enable=1" >> /usr/local/etc/php/conf.d/opcache.ini \
 && echo "opcache.memory_consumption=128" >> /usr/local/etc/php/conf.d/opcache.ini \
 && echo "expose_php=Off" >> /usr/local/etc/php/php.ini

WORKDIR /var/www/html

# Installer les dépendances
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts

# Copier le code
COPY . .

# Permissions
RUN chown -R www-data:www-data storage/ \
 && chmod -R 755 storage/

USER www-data
EXPOSE 9000
CMD ["php-fpm"]
