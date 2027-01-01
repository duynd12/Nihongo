#!/bin/sh
# Deploy the checked-out version on the server. Safe to run again. See docs/deployment.md.
set -eu
cd "$(dirname "$0")/.."
[ -f .env.production ] || { echo "Missing .env.production (copy .env.production.example)." >&2; exit 1; }
if grep -v '^#' .env.production | grep -q CHANGE_ME; then echo "Fill in every CHANGE_ME in .env.production first." >&2; exit 1; fi
dc() { docker compose --env-file .env.production -f docker-compose.prod.yml "$@"; }

mkdir -p backups && chmod 700 backups
dc build
dc up -d --wait mysql redis
echo "Backing up before migrating..."
dc run --rm --entrypoint sh backup /scripts/backup.sh
dc run --rm app php artisan migrate --force
dc run --rm app php artisan roles:sync
dc up -d --remove-orphans
dc exec -T app php artisan cache:clear
dc up -d --wait web
echo "Deployed and healthy."
