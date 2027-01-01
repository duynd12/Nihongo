# Development image for the Laravel app (php-fpm, queue worker, scheduler, artisan).
FROM php:8.4-fpm-bookworm

ARG UID=1000
ARG GID=1000

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
# Node runs in the same image: the Vite plugins (Wayfinder) call `php artisan`.
COPY --from=node:22-bookworm-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:22-bookworm-slim /usr/local/lib/node_modules /usr/local/lib/node_modules

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip lame default-mysql-client \
    && rm -rf /var/lib/apt/lists/* \
    && ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -s /usr/local/lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx \
    && install-php-extensions pdo_mysql redis intl gd zip bcmath pcntl opcache exif

COPY php.ini /usr/local/etc/php/conf.d/zz-app.ini

# Run as a non-root user whose ids match the host bind mount.
RUN groupmod -o -g ${GID} www-data && usermod -o -u ${UID} -g ${GID} www-data \
    && mkdir -p /var/www/html/vendor /var/www/html/node_modules /var/www/.npm /var/www/.config \
    && chown -R www-data:www-data /var/www

WORKDIR /var/www/html
USER www-data
