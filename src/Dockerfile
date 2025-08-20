# syntax=docker/dockerfile:1.4
FROM php:8.3-apache

# Install dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libwebp-dev \
    tzdata \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install mysqli zip pdo pdo_mysql

# Set timezone ke Asia/Jakarta
ENV TZ=Asia/Jakarta
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime \
    && echo $TZ > /etc/timezone

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy composer dari image resmi
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy source code (hati2 kalau di Windows gunakan .dockerignore biar vendor/node_modules tidak ikut)
COPY . .

# Ganti DocumentRoot ke folder public Laravel
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf
# Permission Laravel storage + cache
RUN chown -R www-data:www-data /var/www/html  \
    && chmod -R 775 /var/www/html

# Install dependencies Laravel
RUN composer install --optimize-autoloader --no-dev --ignore-platform-req=ext-gd

# Jalankan artisan command (gunakan && biar build tidak berat di Windows filesystem)
RUN php artisan storage:link \
    && php artisan config:clear \
    && php artisan cache:clear \
    && php artisan config:cache \
    && php artisan view:cache

RUN chown -R www-data:www-data storage bootstrap/cache
RUN chmod -R 775 storage bootstrap/cache
# RUN service apache2 restart
# Port expose
EXPOSE 80 443 8000

# ENTRYPOINT ["/entrypoint.sh"]
# CMD ["/usr/bin/supervisord", "-n"]
# ENTRYPOINT ["php", "artisan"]
# CMD ["serve","--host=0.0.0.0"]
