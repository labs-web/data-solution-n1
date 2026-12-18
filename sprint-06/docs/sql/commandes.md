# Vérification de l'environnement MySQL & Workbench (`T.124.110`)

## 1. Informations du service Windows MySQL
- **Nom du SGBDR :** MySQL Server (installé via MySQL Installer)
- **Mode d'exécution :** Service Windows natif (démarrage automatique)
- **Hôte :** 127.0.0.1 (localhost)
- **Port d'écoute :** 3306
- **Utilisateur administrateur :** root
- **Mot de passe configuré :** Configuré lors de l'installation locale (`admin` en environnement N1)
- **Client d'administration :** MySQL Workbench

## 2. Requête de diagnostic exécutée
```sql
SELECT VERSION();
```

## 3. Résultat obtenu
- Connexion établie avec succès depuis MySQL Workbench.
- Le serveur MySQL répond correctement aux requêtes SQL.
