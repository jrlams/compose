FROM php:8.2-fpm

# Installation de l'extension mysqli pour la connexion à la base de données
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Définition du dossier de travail
WORKDIR /var/www/html