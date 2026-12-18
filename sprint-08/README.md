# Sprint 08 — CRUD Catégories Admin (Session S8)

Ce dossier sépare les livrables documentaires (`docs/`), l'algorithmique JavaScript (`sandbox-js/`) et le code source de l'application **Blog Personnel** (`src/`).

## Structure des livrables (`32` fichiers)

- `docs/` (`2` fichiers) :
  - `gestion/message-sos.md` (`T.152.261`)
  - `veille/slide.md` (`T.161.181`)
- `sandbox-js/` (`1` fichier, hors `src/`, `UA.121.16`) :
  - `tri.js` (`T.121.161`–`T.121.166`)
- `src/` (`27` fichiers) :
  - Espace public + BDD (`index*.php`, `article*.php`, `categories*.php`, `apropos*.php`, `db.php`, `database.sql`, `install.php`, `css/`, `images/`, `js/script.js`)
  - Administration catégories (`admin/index.php`, `admin/categories/{liste,liste-template,form,form-template}.php`, `admin/css/admin-style.css`, `js/admin.js`)
- `serve.ps1` et `README.md` (`2` fichiers).

## Lancement local

```powershell
./serve.ps1
```

Ouvrir `http://localhost:8000` (ou `http://localhost:8000/admin/`).
