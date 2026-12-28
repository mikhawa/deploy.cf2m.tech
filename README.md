# deploy.cf2m.tech

test de déploiement Docker

## Dates de mises à jour
- 2026-12-25
- 

## Mode dev

Création de 2 images docker, une pour PHP 8.5 et une autre pour nginx, pour pouvoir servir des fichiers depuis le dossier public du dossier actuel

### Lancer l'environnement

Le mode dev combine `compose.yaml` (base) et `compose.dev.yaml` (réglages du dev, dont le port 8080).

Une seule fois après le clonage, créer à la racine du dépôt un fichier `.env` qui charge les deux automatiquement :

```bash
echo 'COMPOSE_FILE=compose.yaml:compose.dev.yaml' > .env
```

Ce fichier est ignoré par git : il ne doit pas exister en production. Sans lui, `docker compose up` lance le mode prod et aucun port n'est publié.

Ensuite, depuis la racine du dépôt :

```bash
# Construire les images et démarrer les conteneurs
docker compose up -d --build

# Vérifier que les conteneurs tournent
docker compose ps

# Suivre les logs
docker compose logs -f

# Arrêter les conteneurs
docker compose down
```

### URL

- Site : http://localhost:8080

Le dossier `public/` est monté en volume et OPcache relit les fichiers modifiés : les changements sont visibles directement, sans reconstruire les images.

## Mode prod

Exportation de ces images pour tester l'intégration via github sur un VPS avec Dockploy.

### URL

- Site : http://deploy.cf2m.tech/

### Différences avec le dev

- `compose.yaml` seul : le code est figé dans les images, aucun volume, aucun port publié sur le serveur. Seul Traefik (le proxy de Dokploy) atteint nginx.
- OPcache ne vérifie plus si les fichiers ont changé (`opcache.validate_timestamps = 0`).
- Les versions de PHP et de nginx ne sont plus annoncées dans les en-têtes HTTP.
- nginx compresse les réponses (gzip), met en cache les fichiers statiques et ajoute des en-têtes de sécurité.

### Configuration Dokploy

1. Créer une application de type **Docker Compose** liée au dépôt GitHub, branche `main`.
2. Fichier compose : `compose.yaml` (jamais `compose.dev.yaml`).
3. Onglet **Domains** : ajouter `deploy.cf2m.tech`, service `nginx`, port `80`. Dokploy ajoute lui-même les labels Traefik et le réseau `dokploy-network`.
4. Chez le fournisseur DNS : un enregistrement A `deploy.cf2m.tech` vers l'adresse IP du VPS.
5. Déployer.

Pour passer en HTTPS, activer Let's Encrypt sur le domaine dans Dokploy.

### Tester en local comme en prod

Indiquer `compose.yaml` explicitement, pour ignorer le fichier `.env` du dev :

```bash
docker compose -f compose.yaml up -d --build
docker compose -f compose.yaml down
```

Aucun port n'est publié : le site n'est pas accessible depuis http://localhost dans ce mode. Pour le vérifier, interroger nginx depuis le réseau Docker :

```bash
docker run --rm --network deploycf2mtech_default curlimages/curl -s -H 'Host: deploy.cf2m.tech' http://nginx/
```
