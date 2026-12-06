FROM php:8.3-cli

# PHP extensions Laravel and PostgreSQL need in production.
RUN apt-get update && apt-get install -y libpq-dev libzip-dev libicu-dev libxml2-dev unzip git \
    && docker-php-ext-install pdo_pgsql mbstring bcmath intl zip dom xml \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . /app

# Production install only, no dev packages.
RUN composer install --no-dev --optimize-autoloader \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8000

# Start order matters:
# 1. config:cache, only now, because env vars exist at run time, not build time.
# 2. migrations against Neon (use the direct Neon connection for this).
# 3. seed, the seeder is idempotent so running it on every deploy is safe.
# 4. serve on the PORT the host gives us (7860 on Hugging Face Spaces).
CMD php artisan config:cache && php artisan migrate --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
