#!/bin/sh
# Back up at start and then every 24 hours. A failure is logged and retried after an hour.
trap 'exit 0' TERM INT
while true; do
    if sh /scripts/backup.sh; then wait_for=86400; else echo "backup: FAILED, retrying in 1 hour" >&2; wait_for=3600; fi
    sleep "$wait_for" &
    wait $!
done
