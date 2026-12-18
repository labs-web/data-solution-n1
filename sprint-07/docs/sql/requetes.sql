-- Livrable S7 : Requêtes SQL de sélection avec filtrage WHERE (T.124.131)
USE blog_n1;

-- 1. Extraction d'un article précis pour la page de détail (src/article.php)
SELECT a.*, c.libelle AS categorie_libelle, c.couleur AS categorie_couleur,
       aut.nom AS auteur_nom, aut.prenom AS auteur_prenom
FROM articles a
JOIN categories c ON a.categorie_id = c.id
JOIN auteurs aut ON a.auteur_id = aut.id
WHERE a.id = 1;

-- 2. Extraction des articles appartenant à une catégorie (src/categories.php)
SELECT a.*, c.libelle AS categorie_libelle, c.couleur AS categorie_couleur
FROM articles a
JOIN categories c ON a.categorie_id = c.id
WHERE a.categorie_id = 1
ORDER BY a.date_creation DESC;
