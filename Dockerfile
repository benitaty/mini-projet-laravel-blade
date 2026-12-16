FROM php:8.4-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
    sqlite3 libsqlite3-dev libzip-dev libonig-dev unzip git \
    && docker-php-ext-install pdo_sqlite mbstring zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

CMD sh -c "touch /tmp/database.sqlite && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"