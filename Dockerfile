FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libwebp-dev \
        ca-certificates \
        tzdata \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" pdo pdo_mysql gd opcache \
    && a2enmod rewrite headers expires deflate \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/99-dec12-stage-v2.ini

WORKDIR /var/www/html
COPY . /var/www/html

RUN mkdir -p /var/www/html/storage/logs \
             /var/www/html/storage/snapshots \
             /var/www/html/public/assets/uploads/students \
             /var/www/html/public/assets/uploads/faculty \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/public/assets/uploads

EXPOSE 80
