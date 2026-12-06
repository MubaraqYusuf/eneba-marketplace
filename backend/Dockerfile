FROM php:8.3-cli

# PHP extensions Laravel and PostgreSQL need in production.
RUN apt-get update && apt-get install -y libpq-dev libzip-dev libicu-dev libxml2-dev libonig-dev unzip git \
    && docker-php-ext-install pdo_pgsql mbstring bcmath intl zip dom xml \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . /app

# OPcache, so PHP does not recompile every file on every request.
# enable_cli matters here: the built-in server runs under the CLI SAPI.
RUN printf '%s\n' \
    'opcache.enable=1' \
    'opcache.enable_cli=1' \
    'opcache.memory_consumption=128' \
    'opcache.max_accelerated_files=10000' \
    'opcache.validate_timestamps=0' \
    > /usr/local/etc/php/conf.d/opcache.ini

# Production install only, no dev packages.
RUN composer install --no-dev --optimize-autoloader \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8000

# Start order matters:
# 1. migrations and seed on the DIRECT Neon connection (DATABASE_URL_UNPOOLED).
#    The pooled connection runs through PgBouncer in transaction mode, which
#    breaks Laravel migration transactions and advisory locks; Neon documents
#    the direct connection for migrations. This must run before config:cache,
#    because once the config is cached the env override no longer applies.
# 2. config:cache, only now, because env vars exist at run time, not build time.
#    The cached config uses the pooled DATABASE_URL, which suits web traffic.
# 3. route:cache, same reason, it reads the cached config.
# 4. serve on the PORT the host gives us. PHP_CLI_SERVER_WORKERS gives the
#    built-in server parallel workers; without it the server is single
#    threaded and parallel browser requests queue one behind another.
#    artisan serve only honours the workers variable with --no-reload,
#    without that flag it warns and falls back to a single server.
CMD DATABASE_URL=$DATABASE_URL_UNPOOLED php artisan migrate --force && DATABASE_URL=$DATABASE_URL_UNPOOLED php artisan db:seed --force && php artisan config:cache && php artisan route:cache && PHP_CLI_SERVER_WORKERS=8 php artisan serve --no-reload --host=0.0.0.0 --port=${PORT:-8000}
