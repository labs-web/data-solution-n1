# Sprint 06 — Connexion BDD MySQL (Session S6)

Ce dossier sépare les livrables documentaires (`docs/`), les exercices de débogage PHP (`exercices/`) et le code source de l'application **Blog Personnel** (`src/`).

## Structure des livrables (`21` fichiers)

- `docs/` (`5` fichiers) :
  - `sql/commandes.md` (`T.124.110`)
  - `sql/requetes.sql` (`T.124.121`, `T.124.122`)
  - `gestion/tableau-kanban.md` (`T.152.241`)
  - `veille/parametres-url-get/slide.md` (`T.161.161`)
  - `veille/decouvrir-laragon/slide.md` (`T.161.1131`)
- `exercices/` (`2` fichiers, hors `src/`, `UA.125.22`) :
  - `test-debug.php` (`T.125.221`)
  - `statistiques.php` (`T.125.222` — accumulation corrigée `+=`)
- `src/` (`12` fichiers, `UA.124.11`, `UA.124.21`, `UA.124.22`, `UA.125.14`) :
  - `database.sql`, `db.php`, `install.php`, `index.php`, `index-template.php`
  - `css/` (`global.css`, `layout.css`, `components.css`, `pages.css`)
  - `images/` (`article-cover.png`, `article-example.png`, `author.jpg`)
- `serve.ps1` et `README.md` (`2` fichiers).

## Lancement local

```powershell
./serve.ps1
```

Ouvrir `http://localhost:8000` (le serveur sert `src/` ; `install.php` initialise la base `blog_n1` depuis `src/database.sql`).
