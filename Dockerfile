FROM php:8.4-apache
RUN docker-php-ext-install pdo_mysql \
 && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
 && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && echo 'max_execution_time=90' > "$PHP_INI_DIR/conf.d/timeout.ini"
WORKDIR /var/www/html
COPY public/ public/
COPY src/ src/
COPY bin/ bin/
