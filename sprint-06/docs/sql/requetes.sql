-- Requêtes SQL S6 (T.124.121 & T.124.122) : Sélection, projection, tri, limite et jointure JOIN
-- Projet : Blog Personnel N1

USE blog_n1;

-- 1. Projection de colonnes utiles, tri chronologique et limite (T.124.121)
SELECT id, titre, date_creation
FROM articles
ORDER BY date_creation DESC
LIMIT 6;

-- 2. Jointure avec la table categories et alias complets pour src/index.php (T.124.122)
SELECT a.*, c.libelle AS categorie_libelle, c.couleur AS categorie_couleur
FROM articles a
JOIN categories c ON a.categorie_id = c.id
ORDER BY a.date_creation DESC
LIMIT 6;
