FROM php:8.3-fpm-alpine

# Installer les dépendances système
RUN apk --no-cache add \
    git \
    curl \
    libcurl \
    libssl3 \
    pkgconfig \
    autoconf \
    gcc \
    make \
    build-base \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    icu-dev \
    mysql-client \
    bash

# Installer les extensions PHP
RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN pecl install mongodb && docker-php-ext-enable mongodb

# Installer Composer depuis l'image officielle
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Définir le répertoire de travail
WORKDIR /code

# Copier tous les fichiers de l'application dans l'image
COPY . .

# Installer les dépendances PHP avec Composer
RUN composer install --no-interaction --no-progress --optimize-autoloader

# Exposer le port utilisé par Symfony (adapté pour Render)
EXPOSE 8000

# Commande de démarrage (serveur Symfony)
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]