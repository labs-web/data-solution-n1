# Sprint 10 — Authentification Admin (Session S10)

Ce dossier sépare les livrables documentaires (`docs/`) et le code source de l'application **Blog Personnel** (`src/`).

## Structure des livrables (`39` fichiers)

- `docs/` (`2` fichiers) :
  - `gestion/synthese-projet-s10.md` (`T.152.281`)
  - `veille/slide.md` (`T.161.1101`)
- `src/` (`35` fichiers) :
  - Socle S9 + module d'authentification (`admin/auth/{check,login,login-template,logout}.php`, validation JS client `js/admin.js`, hash bcrypt `database.sql`)
- `serve.ps1` et `README.md` (`2` fichiers).

## Lancement local

```powershell
./serve.ps1
```

Ouvrir `http://localhost:8000/admin/` (compte : `admin@blog.local` / `admin`).
