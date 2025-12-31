FROM docker.itc.razavi.ir/itc/haram-php-fpm-nginx:8.2-alpine

WORKDIR /var/www/html

# Copy the existing application directory contents
COPY . .

ARG APP_ENV
#"http://172.20.40.101:3142"
ARG HTTP_PROXY 
ARG HTTPS_PROXY=$HTTP_PROXY 

RUN if [ "$APP_ENV" != "local" ]; then \
    composer install --no-dev -vvv; \
    else \
    composer install -vvv; \
    fi

RUN php artisan storage:link \
    &&  php artisan vendor:publish --tag=public --force
    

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

# Start Apache
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]