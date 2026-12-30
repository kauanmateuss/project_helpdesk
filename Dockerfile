FROM node:24-bookworm-slim AS node
FROM composer:2 AS composer

FROM php:8.5-cli-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends git libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql pcntl \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/lib/node_modules/npm /usr/local/lib/node_modules/npm
RUN ln -s ../lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -s ../lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx

ARG DEV_UID=1000
ARG DEV_GID=1000
RUN groupadd --gid "$DEV_GID" developer \
    && useradd --create-home --uid "$DEV_UID" --gid "$DEV_GID" developer \
    && install -d -o developer -g developer /app /app/vendor /app/node_modules

WORKDIR /app
RUN printf 'upload_max_filesize=10M\npost_max_size=52M\n' > /usr/local/etc/php/conf.d/ticket-uploads.ini
USER developer
