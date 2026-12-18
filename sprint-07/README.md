# Sprint 07 — Filtres & Espace Public (Session S7)

Ce dossier sépare les livrables documentaires (`docs/`), l'algorithmique JavaScript (`sandbox-js/`) et le code source de l'application **Blog Personnel** (`src/`).

## Structure des livrables (`27` fichiers)

- `.gitignore` (`T.151.151` — exclusions locales `vendor/`, `.env`, `*.log`)
- `docs/` (`3` fichiers) :
  - `sql/requetes.sql` (`T.124.131` — requêtes `SELECT ... WHERE`)
  - `gestion/bilan-temps-s7.md` (`T.152.251`)
  - `veille/slide.md` (`T.161.171`)
- `sandbox-js/` (`1` fichier, hors `src/`, `UA.121.15`) :
  - `solution.js` (`T.121.151`–`T.121.156`)
- `src/` (`20` fichiers, `UA.122.24`, `UA.122.31`, `UA.123.17`, `UA.124.23`, `UA.125.15`) :
  - `index.php`, `index-template.php`, `article.php`, `article-template.php`, `categories.php`, `categories-template.php`, `apropos.php`, `apropos-template.php`
  - `database.sql`, `db.php`, `install.php`
  - `js/script.js`
  - `css/` (`global.css`, `layout.css`, `components.css`, `pages.css`)
  - `images/` (`article-cover.png`, `article-example.png`, `author.jpg`)
- `serve.ps1` et `README.md` (`2` fichiers).

## Lancement local

```powershell
./serve.ps1
```

Ouvrir `http://localhost:8000` (le serveur sert `src/`).
