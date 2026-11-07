#!/bin/sh
# storage/ and bootstrap/cache are tmpfs (read-only container): recreate the folders Laravel expects.
set -e
mkdir -p /app/storage/framework/cache/data /app/storage/framework/sessions /app/storage/framework/views /app/storage/logs
exec "$@"
