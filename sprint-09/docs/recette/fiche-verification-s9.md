# Fiche de Vérification — Sprint S9 (`T.131.111`)

## Contrôles fonctionnels CRUD Articles (`src/admin/articles/`)
- Création d'un article via `src/admin/articles/form.php` avec titre, contenu, catégorie et auteur : redirection PRG vers `liste.php`.
- Modification d'un article existant (`form.php?id=...`) et persistance vérifiée en base MySQL `blog_n1`.
- Suppression d'un article (`liste.php?supprimer=...`) après confirmation JavaScript `.js-confirm-delete` (`src/js/admin.js`).
- Upload d'image vérifié (`<= 2 Mo`, extensions `jpg`, `jpeg`, `png`, `webp`, contrôle MIME `finfo_file`).
- Syntaxe PHP (`php -l`) validée sans erreur sur tous les fichiers de `src/`.
