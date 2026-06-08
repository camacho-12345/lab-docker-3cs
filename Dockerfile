FROM php:8.2-apache

# Instalar extensiones necesarias
RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    git \
    libzip-dev \
    && docker-php-ext-install pdo_mysql zip

# Activar apache rewrite
RUN a2enmod rewrite

# Copiar proyecto
COPY . /var/www/html/

WORKDIR /var/www/html

# Instalar composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN composer install

# Permisos Laravel
RUN chmod -R 777 storage bootstrap/cache

# Configurar apache para Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri \
's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
/etc/apache2/sites-available/*.conf

EXPOSE 80