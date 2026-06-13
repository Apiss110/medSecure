# Gunakan PHP 8.4 FPM resmi sebagai base image
FROM php:8.4-fpm-alpine

# Set working directory di dalam kontainer
WORKDIR /var/www

# Install dependensi sistem dan ekstensi PHP yang dibutuhkan Laravel
RUN apk update && apk add --no-cache \
    build-base \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    zip \
    libzip-dev \
    unzip \
    git \
    curl \
    oniguruma-dev \
    bash

# Install ekstensi PHP untuk MySQL
RUN docker-php-ext-install pdo_mysql mbstring zip exif pcntl
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd

# Salin Composer dari image resmi
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 🛡️ DOCKER SECURITY: Buat non-root user khusus untuk menjalankan aplikasi
RUN addgroup -g 1000 easgroup && adduser -G easgroup -g "EAS User" -s /bin/sh -u 1000 -D easuser

# Salin seluruh kode project ke dalam kontainer
COPY . /var/www

# Atur hak kepemilikan folder ke non-root user
RUN chown -R easuser:easgroup /var/www \
    && chmod -R 755 /var/www \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# 🛡️ DOCKER SECURITY: Pindah ke user non-root demi keamanan runtime
USER easuser

# Expose port untuk PHP-FPM
EXPOSE 9000

CMD ["php-fpm"]