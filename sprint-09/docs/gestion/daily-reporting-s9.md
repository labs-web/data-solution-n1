# Daily Reporting — Sprint S9 (`T.152.271`)

- **Développeur :** Référence Formateur (N1)
- **Sprint :** S9 — CRUD Articles Admin

### 1. Ce qui a été réalisé aujourd'hui
- Création du formulaire d'ajout et d'édition d'article dans `src/admin/articles/form.php` et `form-template.php`.
- Écriture du traitement `$_POST` avec requêtes préparées PDO (`INSERT` / `UPDATE`) et redirection PRG vers `src/admin/articles/liste.php`.
- Ajout du chargement des catégories et auteurs dans les listes déroulantes et affichage de la liste des articles avec jointures SQL.

### 2. Ce qui est prévu demain
- Finaliser les vérifications de sécurité sur l'upload d'image (`$_FILES['image_article']`, extensions et type MIME).
- Compléter la fiche de vérification S9 (`docs/recette/fiche-verification-s9.md`).

### 3. Difficultés / Points d'alerte
- Vérifier que les images téléversées dans `src/images/` respectent la taille maximale de `2 Mo` et les extensions autorisées (`jpg`, `jpeg`, `png`, `webp`).
