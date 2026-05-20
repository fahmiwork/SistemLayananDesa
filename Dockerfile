FROM php:8.3-fpm-alpine

# Instal dependensi sistem dan ekstensi PHP yang dibutuhkan Laravel
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip \
    git

RUN docker-php-ext-install pdo pdo_mysql bcmath

# Instal Composer resmi
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Atur direktori kerja
WORKDIR /var/www/html

# Salin seluruh kode project ke dalam container
COPY . .

# Jalankan instalasi composer
RUN composer install --no-dev --optimize-autoloader

# Atur izin folder storage dan cache agar bisa ditulis oleh server
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Salin konfigurasi server web (Nginx) internal
RUN cp deployment/nginx.conf /etc/nginx/nginx.conf

EXPOSE 80

CMD ["/usr/bin/supervisord", "-c", "/var/www/html/deployment/supervisord.conf"]