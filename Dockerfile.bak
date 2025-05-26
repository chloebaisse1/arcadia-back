FROM php:8.3-cli

# Installer les dépendances système nécessaires
RUN apt-get update && apt-get install -y \
    libssl-dev pkg-config git unzip zlib1g-dev libicu-dev g++ gnupg2 curl \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb \
    && docker-php-ext-install intl pdo pdo_mysql zip

# Installer Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Désactiver les scripts auto Symfony pour éviter les erreurs si symfony-cli est absent
ENV SYMFONY_SKIP_AUTO_RUN=1

# Définir le dossier de travail
WORKDIR /app

# Copier le code source
COPY . .

# Installer les dépendances PHP
RUN composer install --no-interaction --no-progress --optimize-autoloader

# Exposer le port (80 est OK pour Railway)
EXPOSE 80

# Lancer le serveur Symfony avec PHP natif
CMD ["php", "-S", "0.0.0.0:80", "-t", "public"]