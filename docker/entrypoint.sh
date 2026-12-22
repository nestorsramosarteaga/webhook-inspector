#!/bin/sh
set -e

# Local convenience: without an APP_KEY, use a temporary one.
if [ -z "$APP_KEY" ]; then
    APP_KEY="$(php artisan key:generate --show --no-ansi)"
    export APP_KEY
fi

php artisan package:discover --no-ansi
php artisan migrate --force --no-ansi
exec apache2-foreground
