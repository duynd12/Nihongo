#!/bin/sh
# One backup: a database dump and the uploaded media. Runs in the "backup" container.
set -eu
umask 077
dir=/backups
keep_days="${BACKUP_KEEP_DAYS:-14}"
stamp="$(date -u +%Y%m%d-%H%M%S)"
export MYSQL_PWD="$DB_PASSWORD"

# Written under a temporary name first: a file with a final name is always complete.
mysqldump --host="$DB_HOST" --user="$DB_USERNAME" --single-transaction --quick --no-tablespaces \
    --set-gtid-purged=OFF --result-file="$dir/.db.tmp" "$DB_DATABASE"
tail -n 1 "$dir/.db.tmp" | grep -q 'Dump completed' || { echo "backup: incomplete dump" >&2; exit 1; }
gzip -c "$dir/.db.tmp" > "$dir/.db.gz.tmp"
rm "$dir/.db.tmp"
tar -czf "$dir/.media.tmp" -C /media .
mv "$dir/.db.gz.tmp" "$dir/db-$stamp.sql.gz"
mv "$dir/.media.tmp" "$dir/media-$stamp.tar.gz"

# Old files go only after a new backup succeeded.
find "$dir" -maxdepth 1 -type f \( -name 'db-*.sql.gz' -o -name 'media-*.tar.gz' \) -mtime "+$keep_days" -delete
echo "backup: db-$stamp.sql.gz and media-$stamp.tar.gz written"
