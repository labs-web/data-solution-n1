# Application Blog N1

Bienvenue dans le code source de l'application "Mon Blog Personnel", développé pour les apprenants de la Spartel Dev Academy (Niveau N1).

## 🚀 Comment lancer le projet ?

### 1. Démarrer le serveur local
Vous pouvez utiliser le script fourni pour lancer un serveur local PHP très rapidement sans avoir besoin de logiciels lourds comme WAMP ou XAMPP.

*   Faites un clic-droit sur le fichier `serve.ps1` et choisissez **"Exécuter avec PowerShell"**.
*   *Ou* dans votre terminal VS Code, tapez : `.\serve.ps1`

L'application sera alors accessible à l'adresse : **http://localhost:8000**

### 2. Installer la Base de Données
Une fois le serveur lancé, la base de données n'est pas encore créée.
Rendez-vous simplement à cette adresse dans votre navigateur :
👉 **http://localhost:8000/install.php**

Ce script va automatiquement créer la base de données `blog_n1`, créer toutes les tables (`utilisateurs`, `categories`, `auteurs`, `articles`) et insérer des données de test.

### 3. Profiter de l'application
*   **Site public** : http://localhost:8000/index.php
*   **Espace Administration** : http://localhost:8000/admin/index.php
    *   *Email* : admin@blog.local
    *   *Mot de passe* : admin

---
*Note : Si vous utilisez WAMP ou XAMPP, placez ce dossier dans `htdocs` ou `www`, allumez MySQL, puis exécutez `install.php` depuis votre navigateur.*
