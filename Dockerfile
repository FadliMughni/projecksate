# Dipakai hosting (Render atau Vercel) untuk menjalankan website.
FROM serversideup/php:8.4-frankenphp

WORKDIR /var/www/html
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction
COPY --chown=www-data:www-data . .

ENV APP_NAME="Sate Maranggi Pak Endang" APP_LOCALE=id APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr \
    SESSION_DRIVER=database SESSION_LIFETIME=1440 SESSION_SECURE_COOKIE=true CACHE_STORE=database QUEUE_CONNECTION=sync \
    DI_BELAKANG_PROXY=true PHP_OPCACHE_ENABLE=1 PORT=80

RUN composer dump-autoload --no-dev --optimize \
 && php artisan route:cache && php artisan view:cache

ENTRYPOINT []
CMD ["sh", "docker/mulai.sh"]
