# `data-solution-n1` — Snapshots Solutions Palier N1

Ce dépôt héberge les `12` snapshots progressifs (`sprint-01/` à `sprint-12/`) de la solution de référence du projet **Mon Blog Personnel** pour le **Palier N1 (S'initier / Programmer)**.

## Progression par Session (`sprint-01` à `sprint-12`)

- `sprint-01/` — **Premiers pas dans le Web :** livrables réels des tutoriels dans `docs/` (`analyse/`, `conception/`, `veille/{lien,requete-http,synthese,outils,slide}.md`) et `sandbox-js/` (`bonjour.js`, `presentation.js`, `article.js`, `echange.js`), sans code HTML/CSS (`13` fichiers).
- `sprint-02/` — **Page Article HTML/CSS :** code source autonome du Blog isolé dans `src/` (`public-article.html`, `css/style.css`, `images/`), exercices `sandbox-js/` (`booleen.js`, `conditions.js`, `boucles.js`, `pyramide.js`, `debug.html`) et `6` documents `docs/` réels (`17` fichiers).
- `sprint-03/` — **Page d'Accueil Statique :** code source dans `src/` (`public-index.html`, `public-article.html`, `css/{global,layout,components,pages}.css`, `images/`), `6` scripts `sandbox-js/` (`tableaux.js`, `tableaux-modifier.js`, `decompte.js`, `caisse.js`, `algorithmes.js`, `synthese-ventes.js`) et `4` documents `docs/` (`20` fichiers).
- `sprint-04/` — **Page d'Accueil Dynamique PHP :** code source PHP procédural isolé dans `src/` (`index.php`, `index-template.php`, `css/`, `images/`), premiers scripts dans `exercices/` (`test-serveur.php`, `hello.php`), `docs/` (`relations-cardinalites.md`, `mcd-blog.md`, `slide.md`), `README.md` et `serve.ps1` (`-t src`, `16` fichiers).
- `sprint-05/` — **Données Fichiers & Fonctions :** code PHP/JSON isolé dans `src/` (`index.php`, `fonctions.php`, `index-template.php`, `data/articles.json`, `data/categories.json`, `css/`, `images/`), fonctions JS dans `sandbox-js/fonctions.js`, livrables réels dans `docs/` (`tables-simples.md`, `tables-fk.md`, `mld-complet.md`, `decoupage-sprint5.md`, `slide.md`), `README.md` et `serve.ps1` (`-t src`, `20` fichiers).
- `sprint-06/` — **Connexion BDD MySQL :** application PDO isolée dans `src/` (`database.sql` avec hash bcrypt valide pour `admin@blog.local` / `admin`, `db.php`, `install.php`, `index.php`, `index-template.php`, `css/`, `images/`), exercices Xdebug dans `exercices/` (`test-debug.php`, `statistiques.php`), livrables SQL/Kanban/Veille dans `docs/`, `README.md` et `serve.ps1` (`-t src`, `21` fichiers).
- `sprint-07/` — **Filtres & Espace Public :** espace public complet isolé dans `src/` (`article.php`, `categories.php`, `apropos.php`, leurs templates, CSS `:root` et `js/script.js`), script `sandbox-js/solution.js`, livrables SQL/Gestion/Veille dans `docs/`, `.gitignore`, `README.md` et `serve.ps1` (`-t src`, `27` fichiers).
- `sprint-08/` — **CRUD Catégories Admin :** création de `admin/index.php`, `admin/categories/` (`liste.php`, `form.php` et templates), `admin/css/admin-style.css` et `js/admin.js` (`27` fichiers).
- `sprint-09/` — **CRUD Articles Admin :** création de `admin/articles/` (`liste.php`, `form.php` avec upload image sécurisé, et templates) avec jointures SQL (`31` fichiers).
- `sprint-10/` — **Authentification Admin :** ajout de `admin/auth/` (`check.php`, `login.php`, `login-template.php`, `logout.php`), protection des contrôleurs admin et validation JS côté client (`35` fichiers).
- `sprint-11/` — **Recherche & Filtres Admin :** recherche par mot-clé (`GET` `q`) et filtrage par catégorie (`GET` `categorie_id`) en PDO préparé dans `admin/articles/liste.php` et `admin/categories/liste.php`, plus interactions DOM dans `js/admin.js` (`35` fichiers).
- `sprint-12/` — **Finalisation & Soutenance :** ajout de `README.md` et finalisation CSS3 responsive (`@media` queries Public et Admin) alignée sur `realisation-globale/app/` (`36` fichiers).

## Dépôt associé

- Lancer tous les snapshots depuis un seul serveur local : exécuter `./serve.ps1` à la racine de `data-solution-n1/` et ouvrir `http://localhost:8000` (`index.php`).
- Réalisation globale et fiches d'incréments : [data-realisation-n1](../data-realisation-n1/README.md).
