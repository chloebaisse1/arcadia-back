FROM php:8.3-cli

# Installer les dépendances système et l'extension MongoDB
RUN apt-get update && apt-get install -y \
    libssl-dev pkg-config git unzip zlib1g-dev libicu-dev g++ gnupg2 \
    && pecl install mongodb-1.20.0 \
    && docker-php-ext-enable mongodb

# Installer Composer depuis l'image officielle
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# Définir le dossier de travail
WORKDIR /code

# Copier tous les fichiers de l'application dans le conteneur
COPY . .

# Installer les dépendances PHP
RUN composer install --no-interaction --no-progress --optimize-autoloader

# Démarrer le serveur Symfony sur le port 8000
CMD ["php", "-S", "0.0.0.0:${PORT}", "-t", "public"]

# Exposer le port utilisé par Symfony
EXPOSE ${PORT}