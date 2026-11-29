FROM php:8.4-apache-bookworm

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/

RUN install-php-extensions \
        pdo_sqlite \
        pdo_mysql \
        pdo_pgsql \
        intl \
        zip \
        bcmath \
        gd \
        opcache

RUN a2enmod rewrite headers \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf '<Directory /var/www/html/public>\n    Options -Indexes +FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/sadesa.conf \
    && a2enconf sadesa

COPY docker/php.ini /usr/local/etc/php/conf.d/99-sadesa.ini
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

ENV COMPOSER_ALLOW_SUPERUSER=1

RUN rm -f .env .env.* database/*.sqlite \
    && composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

COPY docker/render-entrypoint.sh /usr/local/bin/render-entrypoint.sh

RUN sed -i 's/\r$//' /usr/local/bin/render-entrypoint.sh \
    && chmod +x /usr/local/bin/render-entrypoint.sh

EXPOSE 10000

ENTRYPOINT ["/usr/local/bin/render-entrypoint.sh"]
