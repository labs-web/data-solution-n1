# Entités et Dépendances Fonctionnelles (`UA.112.13`)

## Entités identifiées

- **Categorie** (`id_categorie`, `nom`)
- **Article** (`id_article`, `titre`, `contenu`, `date_publication`, `image`, `temps_lecture`, `#id_categorie`, `#id_utilisateur`)
- **Utilisateur** (`id_utilisateur`, `nom`, `email`, `mot_de_passe`)

## Dépendances fonctionnelles principales

- `id_article` → `titre`, `contenu`, `date_publication`, `image`, `temps_lecture`, `id_categorie`, `id_utilisateur`
- `id_categorie` → `nom`
- `id_utilisateur` → `nom`, `email`, `mot_de_passe`
