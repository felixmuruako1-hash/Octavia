#!/usr/bin/env bash
set -euo pipefail
cd /var/www/octavia

git fetch origin main
git reset --hard origin/main

docker compose build

# Let in-flight queue jobs finish before Horizon's container is replaced (DEPLOYMENT.md).
docker compose exec -T horizon php artisan horizon:terminate || true
sleep 5

docker compose up -d

docker compose exec -T app php artisan migrate --force
docker compose exec -T app php artisan config:cache
docker compose exec -T app php artisan route:cache
docker compose exec -T app php artisan view:cache

echo "Deployed $(git rev-parse --short HEAD)"
