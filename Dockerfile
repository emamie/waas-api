# Use the official PHP image with FPM (via Runflare Docker mirror)
FROM mirror-docker.runflare.com/php:8.3-fpm-alpine

# Set working directory
WORKDIR /var/www/html

# Build arguments for proxy
ARG HTTP_PROXY
ARG HTTPS_PROXY=$HTTP_PROXY

# Configure Alpine to use Runflare mirror
RUN sed -i 's/dl-cdn.alpinelinux.org/mirror-linux.runflare.com/g' /etc/apk/repositories

# Install system dependencies and build tools
RUN apk update \
    && apk add --no-cache \
        zlib-dev \
        oniguruma-dev \
        nginx \
        supervisor \
        curl \
        nano \
        bash \
        git \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        postgresql-dev \
        libzip-dev \
        icu-libs \
        icu-dev \
        openldap-dev \
        libxml2-dev \
        openssl-dev \
        linux-headers \
        $PHPIZE_DEPS

# Install PHP extensions via pre-downloaded PECL tarballs (no internet required)
COPY docker/pecl/redis-6.0.2.tgz docker/pecl/timezonedb-2025.2.tgz /tmp/
RUN pecl install /tmp/redis-6.0.2.tgz \
    && pecl install /tmp/timezonedb-2025.2.tgz \
    && docker-php-ext-enable redis timezonedb \
    && rm -f /tmp/redis-6.0.2.tgz /tmp/timezonedb-2025.2.tgz

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd

RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    mysqli \
    pdo_pgsql \
    pgsql \
    zip \
    intl \
    mbstring \
    exif \
    pcntl \
    bcmath \
    opcache \
    ldap \
    soap

# Clean up build dependencies
RUN apk del $PHPIZE_DEPS

# Install Composer (via Runflare Docker mirror)
COPY --from=mirror-docker.runflare.com/composer:latest /usr/bin/composer /usr/bin/composer

# Configure Composer to use Runflare Packagist mirror
RUN composer config -g repo.packagist composer https://mirror-composer.runflare.com

# Copy the existing application directory contents
COPY . .

ARG APP_ENV

# Install dependencies based on environment
RUN if [ "$APP_ENV" != "local" ]; then \
    composer install --no-dev -vvv; \
    else \
    composer install -vvv; \
    fi

# Laravel setup
RUN php artisan storage:link \
    && php artisan vendor:publish --tag=public --force

# Copy configuration files
COPY ./docker/supervisord.conf /etc/supervisord.conf
COPY ./docker/nginx.conf /etc/nginx/nginx.conf
COPY ./docker/docker-entrypoint.sh /usr/local/bin/
COPY ./docker/php/custom.php.ini /usr/local/etc/php/conf.d/docker-php-custom.php.ini
COPY ./docker/php/custom.www.conf /usr/local/etc/php-fpm.d/www.conf

# Make the entry point script executable
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]

# Expose port 80
EXPOSE 80

# Start php-fpm and nginx via supervisord
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]
