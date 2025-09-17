FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    build-essential \
    libpq-dev \
    zlib1g-dev \
    libssl-dev \
    libreadline6-dev \
    libicu-dev \
    libonig-dev \
    libyaml-dev \
    unzip \
    curl \
    git \
    wget \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo pdo_pgsql intl mbstring

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN git config --global --add safe.directory /var/www/html

RUN pecl install xdebug-3.4.5 \
    && docker-php-ext-enable xdebug

