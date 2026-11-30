# Web Programming P7 demo (7 Nov 2026): Laravel 13 object detection, served at tanya.guru/deteksi-objek/.
# Laravel runs with `php artisan serve` as in the lecturer's video. In compose the YOLO API is another container,
# reached through YOLO_URL (outside Docker the default 127.0.0.1:5000 from the video applies).
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress
COPY . ./
RUN composer dump-autoload --no-dev --optimize --no-scripts \
 && rm -rf .env storage python-ai docker docs tests node_modules database/database.sqlite bootstrap/cache/*.php

FROM php:8.3.36-cli-alpine
RUN adduser -D -H -u 1000 app \
 && printf 'upload_max_filesize=6M\npost_max_size=8M\nexpose_php=Off\n' > $PHP_INI_DIR/conf.d/zz-app.ini
COPY --from=vendor /app /app
COPY docker/entrypoint-app.sh /usr/local/bin/app-entrypoint
WORKDIR /app
USER app
ENTRYPOINT ["app-entrypoint"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000", "--no-reload"]
