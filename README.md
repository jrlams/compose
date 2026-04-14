# TP : Stack LAMP avec Docker Compose

Ce projet consiste en la mise en place d'une architecture LAMP (Linux, Apache, MySQL, PHP) conteneurisée à l'aide de Docker Compose. Chaque service fonctionne de manière isolée dans son propre conteneur.

---

## 1. Architecture du Projet

L'arborescence respecte la structure demandée pour le TP :

```
stack_lamp/
├── docker-compose.yml
├── php/
│   └── Dockerfile
├── apache/
│   └── my-vhost.conf
├── src/
│   └── index.php
└── images/
    └── image.png (Capture d'écran du résultat)
```

---

## 2. Description des Services

| Service | Image | Rôle |
|---|---|---|
| `apache` | `httpd:latest` | Serveur web, redirige les requêtes PHP via `mod_proxy_fcgi` |
| `php` | `php:8.2-fpm` (Dockerfile custom) | Interpréteur PHP avec extension `mysqli` |
| `db` | `mysql:8.0` | Base de données nommée `company` |

---

## 3. Installation et Lancement

Pour déployer la stack, exécutez la commande suivante à la racine du projet :

```bash
docker compose up -d
```

Une fois lancée, la stack est accessible à l'adresse :

```
http://localhost:8081
```

> Ou l'IP de votre instance WSL.

---

## 4. Preuve de fonctionnement

La capture d'écran ci-dessous confirme que :

1. Le serveur Apache traite correctement les fichiers PHP.
2. Le module PHP est capable de se connecter avec succès à la base de données MySQL via le réseau interne de Docker.

![Succès de la connexion](./images/image.png)

---

## 5. Commandes utiles

| Commande | Description |
|---|---|
| `docker compose down` | Arrêter la stack |
| `docker logs mysql-db` | Voir les logs de la base de données |
| `docker compose ps` | Vérifier l'état des conteneurs |