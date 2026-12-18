# Modèle Conceptuel de Données — Blog Personnel (`T.112.142`)

- **Categorie** (`id_categorie`, `nom`)
- **Utilisateur** (`id_utilisateur`, `nom`, `email`, `mot_de_passe`)
- **Article** (`id_article`, `titre`, `contenu`, `date_publication`, `image`, `temps_lecture`)

## Associations
- `Article (1,1)` — `Appartenir` — `(0,n) Categorie`
- `Article (1,1)` — `Rédiger` — `(0,n) Utilisateur`
