# CLAUDE.md

Ce fichier fournit des instructions à Claude Code (claude.ai/code) pour travailler sur le code de ce dépôt.

## Mémoire du projet

Les consignes de l'utilisateur (langue, git, etc.) sont dans `MEMOIRE.md`, à lire et à respecter :

@MEMOIRE.md

## État du projet

Le dépôt n'en est qu'à ses débuts. Il ne contient que `README.md` et `.gitignore`. Il n'y a encore ni Dockerfile, ni fichier compose, ni code PHP, ni dossier `public/`, donc aucune commande de build, de lint ou de test. Mettre ce fichier à jour dès qu'ils existeront.

## Objectif (d'après le README)

C'est un bac à sable pour tester le déploiement Docker, pour le domaine `deploy.cf2m.tech`.

- **Mode dev :** deux images Docker, une pour **PHP 8.5** (PHP-FPM) et une pour **nginx**. Elles servent les fichiers du dossier `public/` à la racine du dépôt : la racine web de nginx est donc `public/`.
- **Mode prod :** les mêmes images servent à tester le déploiement depuis GitHub vers un VPS qui fait tourner **Dokploy** (écrit « Dockploy » dans le README).

Garder les mêmes images en dev et en prod. Le but du projet est de vérifier que ce qui tourne en local est bien ce qui est déployé.

## Conventions

- Les branches sont nommées `feature/NN-description` (par exemple `feature/01-create-claude-init`), et les PR ciblent `main`.
- Le développeur utilise JetBrains PhpStorm (`.idea/` est ignoré par git) sous WSL2. Attention aux fins de ligne : les copies de travail de `README.md` et `.gitignore` ont été converties en CRLF alors que les versions commitées sont en LF, donc git affiche toutes les lignes comme modifiées. Écrire les nouveaux fichiers en LF, surtout les scripts shell, les Dockerfile et les configurations nginx qui tournent dans des conteneurs Linux.
