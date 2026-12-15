# deploy.cf2m.tech

test de déploiement Docker

## Mode dev

Création de 2 images docker, une pour PHP 8.5 et une autre pour nginx, pour pouvoir servir des fichiers depuis le dossier public du dossier actuel

### Lancer l'environnement

Depuis la racine du dépôt :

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

Le dossier `public/` est monté en volume : les modifications des fichiers sont visibles directement, sans reconstruire les images.

## Mode prod

Exportation de ces images pour tester l'intégration via github sur un VPS avec Dockploy.

### Tester en local comme en prod

Pour lancer les images sans volume ni port publié (configuration de prod, sans `compose.override.yaml`) :

```bash
docker compose -f compose.yaml up -d --build
docker compose -f compose.yaml down
```

### Dokploy

- Fichier compose : `compose.yaml`
- Domaine : à rattacher au service `nginx`, port `80`
