FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN mkdir -p /var/www/.composer && chown -R www-data:www-data /var/www

USER www-data
WORKDIR /app
