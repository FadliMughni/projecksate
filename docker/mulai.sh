#!/bin/sh
set -e

if [ "${#APP_KEY}" -lt 32 ]; then
  echo "APP_KEY belum diisi. Isi dengan teks acak minimal 32 karakter." >&2
  exit 1
fi

# Laravel butuh kunci 32 byte; teks acak bebas diubah ke format itu.
case "$APP_KEY" in
  base64:*) ;;
  *) APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_KEY"), true));')"; export APP_KEY ;;
esac

if [ -z "$DATABASE_URL$DB_URL" ]; then
  echo "DATABASE_URL belum diisi. Tanpa database online, data pesanan akan hilang." >&2
  exit 1
fi

php artisan config:cache
php artisan warung:siapkan
exec frankenphp run --config docker/Caddyfile --adapter caddyfile
