# Этап 1: сборка статических ресурсов (Vite + Tailwind)
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund || npm install --no-audit --no-fund
COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

# Этап 2: PHP-приложение
FROM php:8.4-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libonig-dev \
    && docker-php-ext-install pdo_mysql mbstring zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer install --no-interaction --prefer-dist --no-dev --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80

CMD ["sh", "-c", "if [ ! -f .env ]; then cp .env.example .env; fi; if ! grep -q 'APP_KEY=base64:' .env; then php artisan key:generate --force; fi; php artisan migrate --force; php artisan db:seed --force; exec php artisan serve --host=0.0.0.0 --port=80"]
