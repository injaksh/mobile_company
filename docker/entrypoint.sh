#!/bin/sh
set -eu

if [ -n "${RENDER_EXTERNAL_HOSTNAME:-}" ]; then
    export APP_URL="https://${RENDER_EXTERNAL_HOSTNAME}"
fi

php artisan migrate --force
php artisan db:seed --class=DeploymentAdminSeeder --force
php artisan storage:link --force

exec apache2-foreground
