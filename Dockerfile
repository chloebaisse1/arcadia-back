FROM php:8.3-cli

# Installer les dépendances système
RUN apt-get update && apt-get install -y \
    libssl-dev pkg-config git unzip zlib1g-dev libicu-dev g++ gnupg2 curl libxml2-dev libzip-dev \
    && pecl install mongodb-1.19.1 \
    && docker-php-ext-enable mongodb \
    && docker-php-ext-install intl pdo pdo_mysql zip

# Installer Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Empêcher Symfony d'exécuter automatiquement des scripts post-install
ENV SYMFONY_SKIP_AUTO_RUN=1

# Définir le dossier de travail
WORKDIR /app

# Copier les fichiers de l'application
COPY . .

# Installer les dépendances PHP
RUN composer install --no-interaction --no-progress --optimize-autoloader

# Exposer le port HTTP
EXPOSE 80

# Démarrer le serveur PHP natif
CMD ["php", "-S", "0.0.0.0:80", "-t", "public"]