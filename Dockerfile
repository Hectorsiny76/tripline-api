FROM serversideup/php:8.5-fpm-nginx

USER root

COPY --chown=www-data:www-data . /var/www/html

USER www-data

RUN composer install --no-interaction --optimize-autoloader --no-dev
