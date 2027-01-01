#!/bin/sh
# Replaces the database (and media, when given) with a backup:
#   ... exec backup sh /scripts/restore.sh db-20270101-000000.sql.gz [media-20270101-000000.tar.gz] --yes
set -eu
db="${1:-}"
media=""
yes=""
[ "$#" -gt 0 ] && shift
for arg in "$@"; do
    case "$arg" in
        --yes) yes=1 ;;
        *) media="$arg" ;;
    esac
done
[ -f "/backups/$db" ] || { echo "No such backup: $db" >&2; exit 1; }
[ -z "$media" ] || [ -f "/backups/$media" ] || { echo "No such backup: $media" >&2; exit 1; }
gzip -t "/backups/$db"
[ -n "$yes" ] || { echo "This REPLACES database $DB_DATABASE. Add --yes to continue." >&2; exit 1; }

export MYSQL_PWD="$DB_PASSWORD"
gzip -dc "/backups/$db" | mysql --host="$DB_HOST" --user="$DB_USERNAME" "$DB_DATABASE"
[ -z "$media" ] || tar -xzf "/backups/$media" -C /media
echo "restore: done. Now run: php artisan migrate --force && php artisan cache:clear"
