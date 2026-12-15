# Image nginx qui sert les fichiers statiques de public/
# et transmet les requêtes PHP au conteneur PHP-FPM
FROM nginx:1.29-alpine

# Remplace la configuration par défaut du site
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

WORKDIR /var/www/html

# nginx a besoin des fichiers statiques (CSS, JS, images...) dans sa propre image.
# En dev, ce dossier peut être remplacé par un volume monté.
COPY public/ ./public/

EXPOSE 80
