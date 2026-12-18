# Relations et Cardinalités du Blog (`T.112.141`)

| Association | Entité A (Cardinalité) | Entité B (Cardinalité) | Sens métier |
| :--- | :--- | :--- | :--- |
| `Appartenir` | `Article` `(1,1)` | `Categorie` `(0,n)` | Un article appartient à une seule catégorie ; une catégorie regroupe plusieurs articles. |
| `Rédiger` | `Article` `(1,1)` | `Utilisateur` `(0,n)` | Un article est rédigé par un seul auteur ; un auteur rédige plusieurs articles. |
