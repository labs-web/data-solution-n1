# Cahier de Recette Finale — Sprint S12

## Parcours complet vérifié (`src/`)
1. **Installation BDD :** exécution de `src/install.php` (ou import `src/database.sql`) → base `blog_n1` créée avec compte admin (`admin@blog.local` / `admin`).
2. **Espace public :** accueil (`src/index.php`), détail article (`src/article.php?id=`), filtrage catégorie (`src/categories.php?id=`), À propos (`src/apropos.php`), CSS responsive (`@media` `900px` / `640px`) et `src/js/script.js`.
3. **Espace admin protégé :** connexion (`src/admin/auth/login.php`), CRUD catégories (`src/admin/categories/`), CRUD articles avec upload image (`src/admin/articles/`), recherche `q` + filtre `categorie_id`, déconnexion (`logout.php`).
4. **Qualité :** `0` erreur `php -l`, encodage UTF-8 sans BOM et échappement `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
