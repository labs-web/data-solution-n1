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
- `sprint-08/` — **CRUD Catégories Admin :** interface d'administration isolée dans `src/admin/` (`categories/liste.php`, `form.php`, PRG, `admin/css/admin-style.css`, `js/admin.js`), script `sandbox-js/tri.js`, `docs/` (`message-sos.md`, `slide.md`), `README.md` et `serve.ps1` (`-t src`, `32` fichiers).
- `sprint-09/` — **CRUD Articles Admin :** création de `src/admin/articles/` (`liste.php`, `form.php` avec upload image sécurisé, jointures SQL), script `sandbox-js/solution.js`, `docs/` (`daily-reporting-s9.md`, `fiche-verification-s9.md`, `slide.md`), `README.md` et `serve.ps1` (`-t src`, `37` fichiers).
- `sprint-10/` — **Authentification Admin :** ajout de `src/admin/auth/` (`check.php`, `login.php`, `login-template.php`, `logout.php`), protection des contrôleurs et validation JS client, `docs/` (`synthese-projet-s10.md`, `slide.md`), `README.md` et `serve.ps1` (`-t src`, `39` fichiers).
- `sprint-11/` — **Recherche & Filtres Admin :** recherche (`GET` `q`) et filtrage (`GET` `categorie_id`) en PDO préparé dans `src/admin/`, interactions DOM `src/js/admin.js`, exercice DOM `exercices/dom-elements.html`, `docs/` (`rapport-non-regression-s11.md`, `slide.md`), `README.md` et `serve.ps1` (`-t src`, `40` fichiers).
- `sprint-12/` — **Finalisation & Soutenance :** design responsive CSS3 (`@media` Public et Admin) aligné sur `realisation-globale/app/` dans `src/` (avec `src/README.md` applicatif), `docs/` (`cahier-recette-finale-s12.md`, `slide.md`), `README.md` de sprint et `serve.ps1` (`-t src`, `40` fichiers).

## Dépôt associé

- Lancer tous les snapshots depuis un seul serveur local : exécuter `./serve.ps1` à la racine de `data-solution-n1/` et ouvrir `http://localhost:8000` (`index.php`).
- Réalisation globale et fiches d'incréments : [data-realisation-n1](../data-realisation-n1/README.md).
