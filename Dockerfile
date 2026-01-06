FROM php:8.2-fpm

# Install system deps
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
        libonig-dev \
        libxml2-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libssl-dev \
        libicu-dev \
        zip \
        libcurl4-openssl-dev \
        zlib1g-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring xml zip intl pcntl bcmath

# Install extensions that require config
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd

# Install composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy project
COPY . /var/www/html

# Install PHP deps
RUN composer install --no-dev --optimize-autoloader || true

# Ensure storage exists and is writable
RUN mkdir -p storage/products && chown -R www-data:www-data storage

# Expose php-fpm
EXPOSE 9000

CMD ["php-fpm"]
