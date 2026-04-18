FROM php:8.4-cli
WORKDIR /var/www

# --------------------------------------------------
# Set working directory
# --------------------------------------------------
WORKDIR /var/www

# --------------------------------------------------
# System dependencies
# --------------------------------------------------
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    nodejs \
    npm \
    supervisor \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY . /var/www
COPY .env /var/www/.env

COPY laravel.conf /etc/supervisor/conf.d/laravel.conf

ENV COMPOSER_PROCESS_TIMEOUT=600

RUN composer install --no-interaction --no-dev --prefer-dist \
    && npm install \

# --------------------------------------------------
# PHP configuration overrides  ✅ (NEW)
# --------------------------------------------------
COPY php-custom.ini /usr/local/etc/php/conf.d/99-custom.ini

# --------------------------------------------------
# Copy application source
# --------------------------------------------------
COPY --chown=www-data:www-data . /var/www
COPY --chown=www-data:www-data env_stagging /var/www/.env

# --------------------------------------------------
# Ensure Laravel directories + permissions
# --------------------------------------------------
RUN mkdir -p storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

# --------------------------------------------------
# PHP dependencies
# --------------------------------------------------
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --optimize-autoloader

# --------------------------------------------------
# Frontend build (Vite)
# --------------------------------------------------
RUN npm install \
    && npm run build

RUN chown -R www-data:www-data /var/www \
    && chmod -R 775 storage bootstrap/cache

# --------------------------------------------------
# Supervisor config
# --------------------------------------------------
COPY laravel.conf /etc/supervisor/conf.d/laravel.conf

# --------------------------------------------------
# Run as www-data
# --------------------------------------------------
USER www-data


EXPOSE 8000

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/laravel.conf"]
