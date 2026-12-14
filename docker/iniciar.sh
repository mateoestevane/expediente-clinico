#!/bin/sh
# Arranque del contenedor: prepara Laravel, actualiza la base de datos y enciende Apache.
set -e

# Render indica el puerto en la variable PORT.
PORT="${PORT:-10000}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ -z "$APP_KEY" ]; then
    echo "Falta la variable APP_KEY. Genérala con: php artisan key:generate --show" >&2
    exit 1
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

# Crea o actualiza las tablas en cada publicación.
php artisan migrate --force

# Crea la cuenta del panel /plataforma si se definieron sus variables.
if [ -n "$PLATAFORMA_ADMIN_CORREO" ] && [ -n "$PLATAFORMA_ADMIN_CONTRASENA" ]; then
    php artisan plataforma:crear-admin --desde-entorno
fi

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
