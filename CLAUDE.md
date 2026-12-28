# CLAUDE.md

Ce fichier fournit des instructions à Claude Code (claude.ai/code) pour travailler sur le code de ce dépôt.

## Mémoire du projet

Les consignes de l'utilisateur (langue, git, etc.) sont dans `MEMOIRE.md`, à lire et à respecter :

@MEMOIRE.md

## État du projet

Le dépôt contient les deux Dockerfile (`docker/php/Dockerfile`, `docker/nginx/Dockerfile`), la configuration nginx (`docker/nginx/default.conf`) et une page de test `public/index.php`. Il n'y a ni lint ni tests.

```bash
docker compose up -d --build   # dev (avec le .env local) : http://localhost:8080
docker compose down
docker compose -f compose.yaml up -d --build   # prod (compose.yaml seul) : aucun port publié sur l'hôte
```

- `compose.yaml` est la configuration de **production** déployée par Dokploy sur http://deploy.cf2m.tech/ : code figé dans les images, aucun volume, nginx en `expose: 80` (pas de `ports:`). Le domaine, les labels Traefik et le réseau `dokploy-network` sont ajoutés par Dokploy (onglet Domains, service `nginx`, port 80) : ne pas les écrire dans le compose.
- `compose.dev.yaml` ajoute le port 8080, les volumes `./public` et `PHP_OPCACHE_VALIDATE_TIMESTAMPS=1`. Il ne doit pas être renommé `compose.override.yaml`, sinon il risquerait d'être chargé automatiquement en prod. Les réglages propres au dev vont dans ce fichier, jamais dans `compose.yaml`.
- Le fichier `.env` local, ignoré par git, contient `COMPOSE_FILE=compose.yaml:compose.dev.yaml` : c'est lui qui active le mode dev. Sans lui, `docker compose up` lance la prod, sans port publié. Ne jamais le versionner ni mettre `COMPOSE_FILE` dans Dokploy.
- Le contexte de build est la racine du dépôt, pour que `public/` et `docker/` soient accessibles aux deux Dockerfile.

Points d'architecture :
- Les deux images copient `public/` dans `/var/www/html/public` : nginx sert les fichiers statiques et PHP-FPM exécute les `.php`. Ce chemin doit rester identique dans les deux images, sinon `SCRIPT_FILENAME` ne correspond plus.
- nginx joint PHP-FPM via `fastcgi_pass php:9000` : le service PHP doit s'appeler `php`.
- `docker/php/conf.d/prod.ini` fixe `opcache.validate_timestamps` à partir de la variable d'environnement `PHP_OPCACHE_VALIDATE_TIMESTAMPS` (0 par défaut dans le Dockerfile, 1 en dev). En prod, tout changement de code passe donc par une reconstruction de l'image.

## Objectif (d'après le README)

C'est un bac à sable pour tester le déploiement Docker, pour le domaine `deploy.cf2m.tech`.

- **Mode dev :** deux images Docker, une pour **PHP 8.5** (PHP-FPM) et une pour **nginx**. Elles servent les fichiers du dossier `public/` à la racine du dépôt : la racine web de nginx est donc `public/`.
- **Mode prod :** les mêmes images servent à tester le déploiement depuis GitHub vers un VPS qui fait tourner **Dokploy** (écrit « Dockploy » dans le README).

Garder les mêmes images en dev et en prod. Le but du projet est de vérifier que ce qui tourne en local est bien ce qui est déployé.

## Conventions

- Les branches sont nommées `feature/NN-description` (par exemple `feature/01-create-claude-init`), et les PR ciblent `main`.
- Le développeur utilise JetBrains PhpStorm (`.idea/` est ignoré par git) sous WSL2. Attention aux fins de ligne : l'IDE peut convertir des fichiers en CRLF (c'est arrivé à `.gitignore`), et git affiche alors toutes les lignes comme modifiées. Écrire les nouveaux fichiers en LF, surtout les scripts shell, les Dockerfile et les configurations nginx qui tournent dans des conteneurs Linux.
