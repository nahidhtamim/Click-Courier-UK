# Client review demo (see render.yaml). Data is temporary: it resets whenever the container restarts.
FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev unzip \
    && docker-php-ext-install zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/demo.ini /usr/local/etc/php/conf.d/demo.ini
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --no-interaction --no-progress --optimize-autoloader \
    && chmod +x docker/start.sh

CMD ["docker/start.sh"]
