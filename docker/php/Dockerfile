# Image PHP 8.5 (PHP-FPM) qui exécute le code du dossier public/
FROM php:8.5-fpm-alpine

# Configuration PHP de production fournie par l'image officielle
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Réglages de production (OPcache, masquage de la version de PHP)
COPY docker/php/conf.d/prod.ini "$PHP_INI_DIR/conf.d/zz-prod.ini"

# En prod, OPcache ne vérifie pas si les fichiers ont changé : le code est figé dans l'image.
# Le dev remet cette variable à 1 (voir compose.dev.yaml).
ENV PHP_OPCACHE_VALIDATE_TIMESTAMPS=0

WORKDIR /var/www/html

# Le code est copié dans l'image pour la prod (Dokploy).
# En dev, ce dossier est remplacé par un volume monté.
COPY --chown=www-data:www-data public/ ./public/

# PHP-FPM écoute sur le port 9000 (valeur par défaut de l'image)
EXPOSE 9000
