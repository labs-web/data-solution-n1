# Tables Simples du Blog Personnel (`T.112.151`)

Transformation directe des `4` entités principales du MCD en tables simples (avant ajout des clés étrangères) :

```text
Table : VILLE
-------------
id_ville (PK)
nom_ville

Table : AUTEUR
--------------
id_auteur (PK)
nom_auteur
prenom_auteur
email_auteur

Table : CATEGORIE
-----------------
id_categorie (PK)
nom_categorie

Table : ARTICLE
---------------
id_article (PK)
titre_article
contenu_article
date_publication
statut_article
image_article
```
