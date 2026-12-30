#!/bin/sh
set -e

if [ -z "$DATABASE_URL$DB_URL" ]; then
  echo "DATABASE_URL belum diisi. Tanpa database online, data pesanan akan hilang." >&2
  exit 1
fi

# Laravel butuh kunci 32 byte. Kalau APP_KEY tidak diisi, kunci diturunkan dari alamat
# database yang memang rahasia, supaya semua server memakai kunci yang sama.
case "$APP_KEY" in
  base64:*) ;;
  *) APP_KEY="base64:$(php -r 'echo base64_encode(hash_hmac("sha256", "warung-app-key", getenv("APP_KEY") ?: getenv("DATABASE_URL") ?: getenv("DB_URL"), true));')"; export APP_KEY ;;
esac

php artisan config:cache
php artisan warung:siapkan
exec frankenphp run --config docker/Caddyfile --adapter caddyfile
