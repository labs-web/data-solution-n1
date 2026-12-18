# Découpage Technique — Sprint S5 (`T.152.231`)

## Mission globale du Sprint S5

Créer une page PHP modulaire qui charge la collection d'articles et de catégories depuis des fichiers JSON externes via des fonctions dédiées, puis les affiche dans la page d'accueil.

## Plan des 4 sous-tâches ordonnées

| Étape | Intitulé technique de l'action | Fichier cible | Condition de validation |
| :---: | :--- | :--- | :--- |
| **1** | Structurer les collections d'articles et de catégories au format JSON | `src/data/articles.json`, `src/data/categories.json` | Les deux fichiers JSON sont valides et décodables sans erreur. |
| **2** | Isoler la lecture JSON dans les fonctions `get_derniers_articles()` et `get_categories()` | `src/fonctions.php` | `php -l src/fonctions.php` ne retourne aucune erreur de syntaxe. |
| **3** | Inclure `fonctions.php` avec `require_once` et appeler les fonctions dans le contrôleur | `src/index.php` | Le contrôleur alimente `$articles` et `$categories` puis charge `src/index-template.php`. |
| **4** | Recette visuelle et test complet dans le navigateur | Navigateur Web | Les `2` articles et les filtres de catégories s'affichent sans erreur PHP sur `http://localhost:8000`. |

## Vérification finale

L'étape finale (`Étape 4`) assure la recette complète sur `http://localhost:8000` après vérification syntaxique CLI.
