
FROM php:8.3-apache

# Installation des dependances systeme
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libssl-dev \
    pkg-config \
    && docker-php-ext-install pdo_mysql zip \
    && pecl install mongodb-2.1.1 \
    && docker-php-ext-enable mongodb \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Installation de Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Activation de la reecriture des URL
RUN a2enmod rewrite

# Configuration du dossier public Apache
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf

# Autorisation de la reecriture dans le dossier public
RUN printf '<Directory /var/www/html/public>\n\
    AllowOverride All\n\
    Require all granted\n\
    Options -Indexes\n\
    </Directory>\n' \
    > /etc/apache2/conf-available/techcare.conf \
    && a2enconf techcare

WORKDIR /var/www/html

EXPOSE 80
