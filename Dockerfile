FROM php:8.4-fpm-alpine

# Install system dependencies, Nginx, envsubst (gettext), and PHP extension build libs
RUN apk add --no-cache \
    ca-certificates \
    nginx \
    gettext \
    bash \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    freetype-dev \
    libxml2-dev \
    oniguruma-dev \
    icu-dev \
    libpq-dev \
    sqlite-dev \
    linux-headers

# Configure and install PHP extensions (supports MySQL, PostgreSQL, and SQLite)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        pdo_pgsql \
        pdo_sqlite \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        intl \
        opcache

# PHP production limits & ensure PHP-FPM inherits container env vars on Render
RUN { \
        echo "upload_max_filesize = 10M"; \
        echo "post_max_size = 12M"; \
        echo "memory_limit = 256M"; \
        echo "max_execution_time = 60"; \
        echo "expose_php = Off"; \
    } > /usr/local/etc/php/conf.d/uploads.ini \
    && { \
        echo "[www]"; \
        echo "clear_env = no"; \
        echo "catch_workers_output = yes"; \
    } > /usr/local/etc/php-fpm.d/zz-render.conf \
    && mkdir -p /run/nginx

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy Backend manifests first for layer caching, then application source
COPY Backend/composer.json Backend/composer.lock ./
COPY Backend/ .

# Ensure required writable Laravel directories exist before package discovery
RUN mkdir -p \
        storage/app/public/avatars \
        storage/app/public/products \
        storage/app/public/settings \
        storage/app/public/custom_cakes \
        storage/app/private/payment_screenshots \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && rm -rf public/storage \
    && composer install --no-dev --optimize-autoloader --no-interaction --no-progress --prefer-dist \
    && chown -R www-data:www-data storage bootstrap/cache

# Normalize line endings & install Nginx template + entrypoint
COPY Backend/docker/nginx.conf.template /etc/nginx/http.d/default.conf.template
COPY Backend/docker/start.sh /usr/local/bin/start.sh
RUN sed -i 's/\r$//' /etc/nginx/http.d/default.conf.template /usr/local/bin/start.sh \
    && chmod +x /usr/local/bin/start.sh

ENV PORT=10000
EXPOSE 10000

CMD ["/usr/local/bin/start.sh"]
