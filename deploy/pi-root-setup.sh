#!/usr/bin/env bash
# Langkah yang butuh root di Pi. Jalankan: sudo bash ~/apps/rpkps.lanasa.web.id/deploy/pi-root-setup.sh
set -euo pipefail
APP=/home/lazaaq/apps/rpkps.lanasa.web.id
SITE=rpkps.lanasa.web.id

DBPASS=$(grep '^DB_PASSWORD=' "$APP/.env" | cut -d= -f2-)
[ -n "$DBPASS" ] || { echo "DB_PASSWORD kosong di $APP/.env"; exit 1; }

echo "==> Database & user MariaDB"
mysql <<SQL
CREATE DATABASE IF NOT EXISTS rpkps CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'rpkps'@'localhost' IDENTIFIED BY '${DBPASS}';
ALTER USER 'rpkps'@'localhost' IDENTIFIED BY '${DBPASS}';
GRANT ALL PRIVILEGES ON rpkps.* TO 'rpkps'@'localhost';
FLUSH PRIVILEGES;
SQL

echo "==> Izin tulis untuk php-fpm (www-data)"
chgrp www-data "$APP/.env"
chgrp -R www-data "$APP/storage" "$APP/bootstrap/cache" "$APP/public/gambar"
chmod -R g+rwX "$APP/storage" "$APP/bootstrap/cache" "$APP/public/gambar"
find "$APP/storage" "$APP/bootstrap/cache" "$APP/public/gambar" -type d -exec chmod g+s {} +

echo "==> Vhost nginx"
install -m 644 "$APP/deploy/nginx-$SITE.conf" "/etc/nginx/sites-available/$SITE"
ln -sf "/etc/nginx/sites-available/$SITE" "/etc/nginx/sites-enabled/$SITE"
nginx -t
systemctl reload nginx
echo "==> Selesai"
