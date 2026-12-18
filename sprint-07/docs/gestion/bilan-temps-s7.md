# Bilan d'avancement et mesure des écarts de temps — Sprint S7 (`T.152.251`)

| Tâche technique (`src/categories.php` & espace public) | Temps estimé | Temps réel | Écart constaté | Cause principale |
| :--- | :---: | :---: | :---: | :--- |
| 1. Formulaire et liens de filtrage HTML/CSS | 0 h 45 | 0 h 45 | **0 min** | Conforme aux attentes. |
| 2. Requête SQL préparée (`WHERE categorie_id = :id` dans `src/categories.php`) | 1 h 00 | 1 h 45 | **+ 45 min** | Mise au point des paramètres liés PDO. |
| 3. Affichage dynamique des résultats et recette | 1 h 15 | 1 h 00 | **- 15 min** | Réutilisation des cartes CSS existantes. |
| **Total du sprint** | **3 h 00** | **3 h 30** | **+ 30 min** | Retard absorbé sans dépasser la journée. |

## Conclusion pour le sprint suivant

La requête préparée PDO a demandé 45 minutes supplémentaires pour maîtriser les paramètres liés ; pour le prochain sprint, prévoir une marge de 30 minutes sur les nouvelles interactions SQL.
