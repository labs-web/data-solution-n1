# Rapport de Non-Régression — Sprint S11 (`T.131.121`)

## Vérifications de non-régression (`src/admin/`)
- **Recherche textuelle (`GET q`) :** filtrage préparé PDO (`LIKE :q_titre OR LIKE :q_contenu`) validé sur `src/admin/articles/liste.php` et `src/admin/categories/liste.php`.
- **Filtre catégorie (`GET categorie_id`) :** sélection cumulable avec la recherche par mot-clé et soumission automatique via `src/js/admin.js` (`.js-filtre-categorie`).
- **Non-régression S1–S10 :** espace public, authentification (`check.php`) et opérations CRUD intactes ; `0` erreur `php -l`.
