FROM php:8.3-cli

# Installer les dépendances système nécessaires
RUN apt-get update && apt-get install -y \
    libssl-dev pkg-config git unzip zlib1g-dev libicu-dev g++ gnupg2 \
    && pecl install mongodb-1.20.0 \
    && docker-php-ext-enable mongodb

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Créer le dossier de travail
WORKDIR /app

# Copier les fichiers de l'application
COPY . .

# Installer les dépendances PHP
RUN composer install --no-interaction --no-progress --optimize-autoloader

# Démarrer le serveur PHP
CMD ["php", "-S", "0.0.0.0:80", "-t", "public"]

# Ouvrir le port HTTP
EXPOSE 80