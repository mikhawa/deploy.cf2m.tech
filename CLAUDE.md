# CLAUDE.md

Ce fichier fournit des instructions à Claude Code (claude.ai/code) pour travailler sur le code de ce dépôt.

## Mémoire du projet

Les consignes de l'utilisateur (langue, git, etc.) sont dans `MEMOIRE.md`, à lire et à respecter :

@MEMOIRE.md

## État du projet

Le dépôt contient les deux Dockerfile (`docker/php/Dockerfile`, `docker/nginx/Dockerfile`), la configuration nginx (`docker/nginx/default.conf`) et une page de test `public/index.php`. Il n'y a pas encore de fichier compose, ni de lint ou de tests.

Les deux images se construisent depuis la racine du dépôt (le contexte de build doit inclure `public/`) :

```bash
docker build -f docker/php/Dockerfile -t deploy-cf2m-php .
docker build -f docker/nginx/Dockerfile -t deploy-cf2m-nginx .
```

Points d'architecture :
- Les deux images copient `public/` dans `/var/www/html/public` : nginx sert les fichiers statiques et PHP-FPM exécute les `.php`. Ce chemin doit rester identique dans les deux images, sinon `SCRIPT_FILENAME` ne correspond plus.
- nginx joint PHP-FPM via `fastcgi_pass php:9000` : le conteneur PHP doit s'appeler `php` sur le réseau Docker (nom de service dans un futur compose).

## Objectif (d'après le README)

C'est un bac à sable pour tester le déploiement Docker, pour le domaine `deploy.cf2m.tech`.

- **Mode dev :** deux images Docker, une pour **PHP 8.5** (PHP-FPM) et une pour **nginx**. Elles servent les fichiers du dossier `public/` à la racine du dépôt : la racine web de nginx est donc `public/`.
- **Mode prod :** les mêmes images servent à tester le déploiement depuis GitHub vers un VPS qui fait tourner **Dokploy** (écrit « Dockploy » dans le README).

Garder les mêmes images en dev et en prod. Le but du projet est de vérifier que ce qui tourne en local est bien ce qui est déployé.

## Conventions

- Les branches sont nommées `feature/NN-description` (par exemple `feature/01-create-claude-init`), et les PR ciblent `main`.
- Le développeur utilise JetBrains PhpStorm (`.idea/` est ignoré par git) sous WSL2. Attention aux fins de ligne : les copies de travail de `README.md` et `.gitignore` ont été converties en CRLF alors que les versions commitées sont en LF, donc git affiche toutes les lignes comme modifiées. Écrire les nouveaux fichiers en LF, surtout les scripts shell, les Dockerfile et les configurations nginx qui tournent dans des conteneurs Linux.
