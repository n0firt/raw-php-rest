ARG PHP_VERSION=8.3

FROM php:${PHP_VERSION}-fpm-alpine

WORKDIR /var/www/html

# Install PostgreSQL dependencies
RUN apk add --no-cache postgresql-dev

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy composer files and install dependencies
COPY composer.json composer.lock* ./

RUN if [ -f composer.lock ]; then composer install --no-dev --optimize-autoloader; else composer install --optimize-autoloader; fi

# Install PostgreSQL PDO driver (minimal, no extra modules)
RUN docker-php-ext-install pdo_pgsql

# Cleanup
RUN rm -rf /var/cache/apk/*

EXPOSE 9000

CMD ["php-fpm"]
