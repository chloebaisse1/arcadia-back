FROM php:8.3-fpm-alpine3.18

# Installer les outils nécessaires pour MongoDB et la compilation
RUN apk --no-cache add \
    libcurl \
    libssl3 \
    pkgconfig \
    autoconf \
    gcc \
    make \
    build-base \
    curl \
    bash \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb

# Installer les extensions PHP supplémentaires
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Créer le répertoire de travail
WORKDIR /code

# Copier les fichiers de l'app dans le conteneur
COPY . /code

# Installer les dépendances Symfony
RUN composer install --no-interaction --no-progress --optimize-autoloader

# Exposer le port HTTP
EXPOSE 8000

# Commande de démarrage
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]