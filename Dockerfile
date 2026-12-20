FROM php:8.4-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip curl ca-certificates libzip-dev libpng-dev libjpeg-dev \
    libfreetype6-dev libicu-dev \
 && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
 && apt-get install -y nodejs \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install pdo_mysql zip gd intl bcmath pcntl exif \
 && rm -rf /var/lib/apt/lists/*

RUN echo "short_open_tag=Off" > /usr/local/etc/php/conf.d/zz-app.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY docker/entrypoint.sh /entrypoint.sh
RUN sed -i 's/\r$//' /entrypoint.sh && chmod +x /entrypoint.sh

EXPOSE 8000
ENTRYPOINT ["/entrypoint.sh"]