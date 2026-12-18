# Sprint 09 — CRUD Articles Admin (Session S9)

Ce dossier sépare les livrables documentaires (`docs/`), l'algorithmique JavaScript (`sandbox-js/`) et le code source de l'application **Blog Personnel** (`src/`).

## Structure des livrables (`37` fichiers)

- `docs/` (`3` fichiers) :
  - `gestion/daily-reporting-s9.md` (`T.152.271`)
  - `recette/fiche-verification-s9.md` (`T.131.111`)
  - `veille/slide.md` (`T.161.191`)
- `sandbox-js/` (`1` fichier, hors `src/`, `UA.121.17`) :
  - `solution.js` (`T.121.171`–`T.121.176`)
- `src/` (`31` fichiers) :
  - Socle S8 + CRUD articles (`admin/articles/{liste,liste-template,form,form-template}.php` avec upload image sécurisé `2 Mo` / MIME)
- `serve.ps1` et `README.md` (`2` fichiers).

## Lancement local

```powershell
./serve.ps1
```

Ouvrir `http://localhost:8000` (ou `http://localhost:8000/admin/`).
