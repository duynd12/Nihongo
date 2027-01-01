#!/bin/sh
# Cache config, routes and views with the real environment, then start the given process.
set -e
php artisan optimize --quiet
exec "$@"
