# Sprint 11 — Recherche & Filtres Admin (Session S11)

Ce dossier sépare les livrables documentaires (`docs/`) et le code source de l'application **Blog Personnel** (`src/`).

## Structure des livrables (`40` fichiers)

- `docs/` (`2` fichiers) :
  - `recette/rapport-non-regression-s11.md` (`T.131.121`)
  - `veille/slide.md` (`T.161.1111`)
- `exercices/` (`1` fichier, hors `src/`, `UA.122.35`) :
  - `dom-elements.html` (`T.122.351` — `createElement`, `appendChild`, `remove`, `classList`)
- `src/` (`35` fichiers) :
  - Socle S10 + recherche par mot-clé (`GET q`) et filtrage par catégorie (`GET categorie_id`) en PDO préparé dans `admin/articles/` et `admin/categories/`, plus interactions DOM `js/admin.js`
- `serve.ps1` et `README.md` (`2` fichiers).

## Lancement local

```powershell
./serve.ps1
```

Ouvrir `http://localhost:8000/admin/` (compte : `admin@blog.local` / `admin`).
