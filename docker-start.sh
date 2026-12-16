#!/usr/bin/env bash

set -e

cd /var/www/html

echo "Preparing Laravel..."

mkdir -p storage/framework/cache/data
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

php artisan config:clear

echo "Running database migrations..."

php artisan migrate --force

echo "Checking initial game data..."

php artisan tinker --execute='
if (!\Illuminate\Support\Facades\DB::table("events")->exists()) {
    \Illuminate\Support\Facades\Artisan::call("db:seed", ["--force" => true]);
    echo \Illuminate\Support\Facades\Artisan::output();
}
'

echo "Synchronizing PostgreSQL sequences..."

php artisan tinker --execute='
foreach (["events", "event_options", "endings"] as $table) {
    if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
        \Illuminate\Support\Facades\DB::statement(
            "SELECT setval(pg_get_serial_sequence(?, ?), COALESCE(MAX(id), 1), MAX(id) IS NOT NULL) FROM ".$table,
            [$table, "id"]
        );
    }
}
'

echo "Starting Apache..."

exec apache2-foreground
