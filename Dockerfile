FROM php:8.4-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
    sqlite3 libsqlite3-dev libzip-dev libonig-dev unzip git curl ca-certificates \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && docker-php-ext-install pdo_sqlite mbstring zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && if [ -f package.json ]; then \
         if [ -f package-lock.json ]; then npm ci; else npm install --no-audit --no-fund; fi \
         && npm run build; \
       fi

CMD sh -c "touch /tmp/database.sqlite && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"