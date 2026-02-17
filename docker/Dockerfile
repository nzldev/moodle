FROM php:8.3-apache-bookworm

RUN apt-get update && apt-get install -y --no-install-recommends \
    bash \
    curl \
    git \
    unzip \
    mariadb-client \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libxml2-dev \
    libonig-dev \
    libxslt1-dev \
    libldap2-dev \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
    mysqli \
    pdo_mysql \
    intl \
    gd \
    zip \
    soap \
    exif \
    opcache \
    bcmath

RUN a2enmod rewrite headers expires \
    && sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf /etc/apache2/apache2.conf

COPY docker/php/custom.ini /usr/local/etc/php/conf.d/zz-moodle.ini
COPY docker/entrypoint.sh /usr/local/bin/moodle-entrypoint.sh

RUN chmod +x /usr/local/bin/moodle-entrypoint.sh

WORKDIR /var/www/html
