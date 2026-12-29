# ==================================
# 1. Frontend Build Stage
# ==================================
FROM node:22-alpine AS frontend

WORKDIR /var/www

COPY package*.json ./

RUN npm ci

COPY . .

RUN npm run build


# ==================================
# 2. PHP Production Stage
# ==================================
FROM php:8.5-apache AS production

WORKDIR /var/www

# PHP dependencies
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
    && docker-php-ext-install pdo_mysql zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY certs/isrgrootx1.pem /etc/ssl/certs/isrgrootx1.pem
# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1

# Copy Laravel project
COPY . .

# Install Laravel dependencies
RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction \
    --prefer-dist \
    --no-progress


# Copy frontend build files
COPY --from=frontend /var/www/public/build /var/www/public/build

# Remove Vite development hot file
RUN rm -f public/hot


# ==================================
# 3. Apache Configuration
# ==================================
ENV PORT=10000

RUN sed -ri 's!/var/www/html!/var/www/public!g' \
    /etc/apache2/sites-available/000-default.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' \
    /etc/apache2/apache2.conf \
    && sed -ri 's/^Listen 80$/Listen ${PORT}/' \
    /etc/apache2/ports.conf \
    && sed -ri 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' \
    /etc/apache2/sites-available/000-default.conf


# ==================================
# 4. Laravel Permissions
# ==================================
RUN mkdir -p \
    storage/logs \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache


# ==================================
# 5. Render Port
# ==================================
EXPOSE 10000

# ==================================
# 6. Start Apache
# ==================================
CMD ["apache2-foreground"]