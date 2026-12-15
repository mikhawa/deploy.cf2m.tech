# Image PHP 8.5 (PHP-FPM) qui exécute le code du dossier public/
FROM php:8.5-fpm-alpine

# Configuration PHP de production fournie par l'image officielle
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

WORKDIR /var/www/html

# Le code est copié dans l'image pour la prod (Dokploy).
# En dev, ce dossier peut être remplacé par un volume monté.
COPY --chown=www-data:www-data public/ ./public/

# PHP-FPM écoute sur le port 9000 (valeur par défaut de l'image)
EXPOSE 9000
