# Production images. One file, three targets:
#   app  php-fpm, queue worker, scheduler and artisan
#   web  nginx with the built assets
#   ssr  Node server that renders public pages (one bundled file, no node_modules)
# Build through docker-compose.prod.yml. Secrets are given at run time, never baked in.

FROM php:8.4-fpm-bookworm AS base
COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_mysql redis intl gd zip bcmath pcntl opcache exif \
    && apt-get update && apt-get install -y --no-install-recommends lame && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www/html

# PHP and Node together: the Vite build calls `php artisan` (Wayfinder).
FROM base AS build
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY --from=node:22-bookworm-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:22-bookworm-slim /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN apt-get update && apt-get install -y --no-install-recommends unzip && rm -rf /var/lib/apt/lists/* \
    && ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm
ENV COMPOSER_ALLOW_SUPERUSER=1 SSR_BUNDLE=true VITE_APP_NAME="Nihongo Visual"
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress
COPY . .
RUN mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --no-dev --optimize \
    && php artisan package:discover --ansi
# Installed, used and removed in one step so node_modules never becomes an image layer.
RUN --mount=type=cache,target=/root/.npm npm ci --no-audit --no-fund \
    && npm run build:ssr \
    && rm -rf node_modules \
    && find public/build bootstrap/ssr -name '*.map' -delete

FROM base AS app
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/production/php.ini /usr/local/etc/php/conf.d/zzz-production.ini
COPY docker/production/fpm.conf /usr/local/etc/php-fpm.d/zzz-production.conf
COPY docker/production/entrypoint.sh /usr/local/bin/app-entrypoint
COPY --from=build --chown=www-data:www-data /var/www/html /var/www/html
# tinker writes its settings there; the home directory belongs to root.
ENV XDG_CONFIG_HOME=/tmp
RUN chmod +x /usr/local/bin/app-entrypoint
USER www-data
ENTRYPOINT ["app-entrypoint"]
CMD ["php-fpm"]

FROM nginx:1.29-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=build /var/www/html/public /var/www/html/public

FROM node:22-bookworm-slim AS ssr
WORKDIR /ssr
COPY --from=build /var/www/html/bootstrap/ssr ./
RUN echo '{"type":"module"}' > package.json
USER node
EXPOSE 13714
CMD ["node", "app.js"]
