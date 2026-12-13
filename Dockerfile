FROM php:8.6-cli

# unzip : extraction des paquets Composer. mbstring : requis par PHPUnit.
# pdo_sqlite est déjà inclus dans l'image officielle.
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip libonig-dev \
    && docker-php-ext-install mbstring \
    && apt-get purge -y libonig-dev && apt-get install -y --no-install-recommends libonig5 \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY --from=ghcr.io/carthage-software/mago:1.66.2 /usr/local/bin/mago /usr/local/bin/mago

ENV COMPOSER_HOME=/tmp/composer
WORKDIR /app
