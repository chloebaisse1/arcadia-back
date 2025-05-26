FROM php:8.3-cli

# Installer les dépendances système nécessaires
RUN apt-get update && apt-get install -y \
    libssl-dev pkg-config git unzip zlib1g-dev libicu-dev g++ gnupg2 curl \
    && pecl install mongodb-1.20.0 \
    && docker-php-ext-enable mongodb

# Installer Composer manuellement
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

ENV SYMFONY_SKIP_AUTO_RUN=1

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