<?php
// index.php : Portail d'accès aux 12 snapshots de sprints (data-solution-n1)
$sprints = [
    [
        'code' => 'Sprint 01',
        'titre' => 'Premiers pas dans le Web',
        'dossier' => 'sprint-01',
        'entree' => 'sprint-01/README.md',
        'entree_label' => 'Voir les livrables S1',
        'liens_secondaires' => [
            ['url' => 'sprint-01/docs/analyse/contexte-et-acteurs.md', 'label' => 'Analyse du Blog'],
            ['url' => 'sprint-01/sandbox-js/presentation.js', 'label' => 'Sandbox JS']
        ],
        'stack' => 'Node.js / Sandbox JS',
        'resume' => 'Découverte du Web, analyse et conception initiale dans docs/, et premiers scripts JavaScript Node.js dans sandbox-js/ (0 HTML/CSS).'
    ],
    [
        'code' => 'Sprint 02',
        'titre' => 'Page Article HTML/CSS',
        'dossier' => 'sprint-02',
        'entree' => 'sprint-02/src/public-article.html',
        'entree_label' => 'Ouvrir la page article',
        'liens_secondaires' => [
            ['url' => 'sprint-02/README.md', 'label' => 'Livrables S2'],
            ['url' => 'sprint-02/sandbox-js/conditions.js', 'label' => 'Sandbox JS']
        ],
        'stack' => 'HTML5 / CSS3 / Sandbox JS',
        'resume' => 'Page statique autonome de détail d\'article dans src/ (public-article.html + css/style.css), scripts conditions/boucles/pyramide dans sandbox-js/ et 6 livrables dans docs/.'
    ],
    [
        'code' => 'Sprint 03',
        'titre' => 'Page d\'Accueil Statique',
        'dossier' => 'sprint-03',
        'entree' => 'sprint-03/src/public-index.html',
        'entree_label' => 'Ouvrir l\'accueil HTML',
        'liens_secondaires' => [
            ['url' => 'sprint-03/src/public-article.html', 'label' => 'Page article HTML'],
            ['url' => 'sprint-03/sandbox-js/tableaux.js', 'label' => 'Sandbox JS'],
            ['url' => 'sprint-03/README.md', 'label' => 'Livrables S3']
        ],
        'stack' => 'HTML5 / CSS3 / Sandbox JS',
        'resume' => 'Page d\'accueil et page article dans src/ (4 CSS modulaires global, layout, components, pages), 6 scripts tableaux dans sandbox-js/ et 4 livrables dans docs/.'
    ],
    [
        'code' => 'Sprint 04',
        'titre' => 'Page d\'Accueil Dynamique PHP',
        'dossier' => 'sprint-04',
        'entree' => 'sprint-04/src/index.php',
        'entree_label' => 'Ouvrir le site PHP',
        'liens_secondaires' => [
            ['url' => 'sprint-04/exercices/test-serveur.php', 'label' => 'Exercices PHP'],
            ['url' => 'sprint-04/README.md', 'label' => 'Livrables S4']
        ],
        'stack' => 'PHP Procédural / Conception MCD',
        'resume' => 'Séparation traitement/affichage dans src/ (index.php + index-template.php), exercices initiaux dans exercices/ et livrables MCD/Veille dans docs/.'
    ],
    [
        'code' => 'Sprint 05',
        'titre' => 'Données Fichiers & Fonctions',
        'dossier' => 'sprint-05',
        'entree' => 'sprint-05/src/index.php',
        'entree_label' => 'Ouvrir le site PHP',
        'liens_secondaires' => [
            ['url' => 'sprint-05/sandbox-js/fonctions.js', 'label' => 'Sandbox JS'],
            ['url' => 'sprint-05/README.md', 'label' => 'Livrables S5']
        ],
        'stack' => 'PHP / JSON / Sandbox JS',
        'resume' => 'Extraction des fonctions modulaires dans src/fonctions.php, données JSON dans src/data/, fonctions JS dans sandbox-js/ et MLD/Gestion/Veille dans docs/.'
    ],
    [
        'code' => 'Sprint 06',
        'titre' => 'Connexion BDD MySQL',
        'dossier' => 'sprint-06',
        'entree' => 'sprint-06/src/index.php',
        'entree_label' => 'Ouvrir le site PHP',
        'liens_secondaires' => [
            ['url' => 'sprint-06/src/install.php', 'label' => 'Installer la BDD'],
            ['url' => 'sprint-06/README.md', 'label' => 'Livrables S6']
        ],
        'stack' => 'MySQL / PDO',
        'resume' => 'Schéma MySQL blog_n1 dans src/ (database.sql, install.php, db.php, index.php), exercices Xdebug dans exercices/ et SQL/Kanban/Veille dans docs/.'
    ],
    [
        'code' => 'Sprint 07',
        'titre' => 'Filtres & Espace Public',
        'dossier' => 'sprint-07',
        'entree' => 'sprint-07/src/index.php',
        'entree_label' => 'Ouvrir le site public',
        'liens_secondaires' => [
            ['url' => 'sprint-07/src/categories.php', 'label' => 'Catégories'],
            ['url' => 'sprint-07/src/apropos.php', 'label' => 'À propos'],
            ['url' => 'sprint-07/sandbox-js/solution.js', 'label' => 'Sandbox JS'],
            ['url' => 'sprint-07/README.md', 'label' => 'Livrables S7']
        ],
        'stack' => 'PDO / JS Vanilla / CSS :root',
        'resume' => 'Espace public complet dans src/ (article.php, categories.php, apropos.php, css :root, js/script.js), solution.js dans sandbox-js/, .gitignore et docs/.'
    ],
    [
        'code' => 'Sprint 08',
        'titre' => 'CRUD Catégories Admin',
        'dossier' => 'sprint-08',
        'entree' => 'sprint-08/src/index.php',
        'entree_label' => 'Site public',
        'liens_secondaires' => [
            ['url' => 'sprint-08/src/admin/index.php', 'label' => 'Espace Admin'],
            ['url' => 'sprint-08/src/install.php', 'label' => 'Installer la BDD'],
            ['url' => 'sprint-08/sandbox-js/tri.js', 'label' => 'Sandbox JS'],
            ['url' => 'sprint-08/README.md', 'label' => 'Livrables S8']
        ],
        'stack' => 'PHP Admin / JS / Tri JS',
        'resume' => 'Interface admin dans src/admin/ (CRUD catégories PRG), js/admin.js, tri.js dans sandbox-js/ et docs/ (message-sos.md, slide.md).'
    ],
    [
        'code' => 'Sprint 09',
        'titre' => 'CRUD Articles Admin',
        'dossier' => 'sprint-09',
        'entree' => 'sprint-09/src/index.php',
        'entree_label' => 'Site public',
        'liens_secondaires' => [
            ['url' => 'sprint-09/src/admin/index.php', 'label' => 'Espace Admin'],
            ['url' => 'sprint-09/src/install.php', 'label' => 'Installer la BDD'],
            ['url' => 'sprint-09/sandbox-js/solution.js', 'label' => 'Sandbox JS'],
            ['url' => 'sprint-09/README.md', 'label' => 'Livrables S9']
        ],
        'stack' => 'PHP / Upload Sécurisé / JS',
        'resume' => 'CRUD complet des articles dans src/admin/articles/ (jointures + upload sécurisé), solution.js dans sandbox-js/ et docs/ (daily-reporting, recette, veille).'
    ],
    [
        'code' => 'Sprint 10',
        'titre' => 'Authentification Admin',
        'dossier' => 'sprint-10',
        'entree' => 'sprint-10/src/index.php',
        'entree_label' => 'Site public',
        'liens_secondaires' => [
            ['url' => 'sprint-10/src/admin/index.php', 'label' => 'Connexion Admin'],
            ['url' => 'sprint-10/src/install.php', 'label' => 'Installer la BDD'],
            ['url' => 'sprint-10/README.md', 'label' => 'Livrables S10']
        ],
        'stack' => 'Sessions / Bcrypt / JS',
        'resume' => 'Authentification complète dans src/admin/auth/ (login, logout, check), sessions $_SESSION, password_verify(), validation JS et docs/ S10.'
    ],
    [
        'code' => 'Sprint 11',
        'titre' => 'Recherche & Filtres Admin',
        'dossier' => 'sprint-11',
        'entree' => 'sprint-11/src/index.php',
        'entree_label' => 'Site public',
        'liens_secondaires' => [
            ['url' => 'sprint-11/src/admin/index.php', 'label' => 'Espace Admin'],
            ['url' => 'sprint-11/src/install.php', 'label' => 'Installer la BDD'],
            ['url' => 'sprint-11/README.md', 'label' => 'Livrables S11']
        ],
        'stack' => 'PDO LIKE / Filtres GET',
        'resume' => 'Recherche GET q et filtre GET categorie_id en PDO préparé dans src/admin/, interactions DOM dans src/js/admin.js et docs/ (recette, veille).'
    ],
    [
        'code' => 'Sprint 12',
        'titre' => 'Finalisation & Soutenance',
        'dossier' => 'sprint-12',
        'entree' => 'sprint-12/src/index.php',
        'entree_label' => 'Site public',
        'liens_secondaires' => [
            ['url' => 'sprint-12/src/admin/index.php', 'label' => 'Espace Admin'],
            ['url' => 'sprint-12/src/install.php', 'label' => 'Installer la BDD'],
            ['url' => 'sprint-12/README.md', 'label' => 'Livrables S12']
        ],
        'stack' => 'CSS3 Responsive / Final',
        'resume' => 'Design responsive CSS3 pur (@media max-width 900px / 640px) dans src/, parité complète avec l\'application de référence et docs/ (recette finale, veille).'
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portail des Sprints — Blog Personnel (Palier N1)</title>
    <style>
        :root {
            --fond: #f8fafc;
            --carte: #ffffff;
            --texte: #1e293b;
            --secondaire: #64748b;
            --primaire: #2673e8;
            --primaire-hover: #1c5bba;
            --bordure: #e2e8f0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--fond);
            color: var(--texte);
            line-height: 1.5;
        }
        .conteneur {
            max-width: 1120px;
            margin: 0 auto;
            padding: 32px 20px 64px;
        }
        .entete {
            background: var(--carte);
            border: 1px solid var(--bordure);
            border-radius: 14px;
            padding: 28px;
            margin-bottom: 28px;
        }
        .entete h1 {
            margin: 0 0 8px;
            font-size: 28px;
            color: #0f172a;
        }
        .entete p {
            margin: 0;
            color: var(--secondaire);
        }
        .info-admin {
            margin-top: 14px;
            padding: 12px 16px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            font-size: 14px;
            color: #1e40af;
        }
        .grille {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
        }
        .carte {
            background: var(--carte);
            border: 1px solid var(--bordure);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .carte-haut {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .badge-sprint {
            font-size: 12px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 99px;
            background: #eff6ff;
            color: var(--primaire);
        }
        .badge-stack {
            font-size: 12px;
            color: var(--secondaire);
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 99px;
        }
        .carte h2 {
            margin: 0;
            font-size: 18px;
            color: #0f172a;
        }
        .carte p {
            margin: 0;
            font-size: 14px;
            color: var(--secondaire);
            flex: 1;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding-top: 8px;
            border-top: 1px solid #f1f5f9;
        }
        .btn-primaire {
            display: inline-block;
            padding: 8px 14px;
            background: var(--primaire);
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
        }
        .btn-primaire:hover {
            background: var(--primaire-hover);
        }
        .btn-secondaire {
            display: inline-block;
            padding: 8px 12px;
            background: #ffffff;
            color: var(--texte);
            border: 1px solid var(--bordure);
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
        }
        .btn-secondaire:hover {
            border-color: var(--primaire);
            color: var(--primaire);
        }
    </style>
</head>
<body>
    <div class="conteneur">
        <header class="entete">
            <h1>Portail des Sprints — Blog Personnel (Palier N1)</h1>
            <p>Accédez directement à chacun des 12 snapshots depuis un seul serveur local PHP, avec le rappel des fonctionnalités ajoutées à chaque étape.</p>
            <div class="info-admin">
                <strong>Sprints S06–S12 (MySQL / Admin) :</strong> exécutez <code>install.php</code> une première fois pour créer la base <code>blog_n1</code>. Identifiants admin (S10–S12) : <code>admin@blog.local</code> / <code>admin</code>.
            </div>
        </header>

        <main class="grille">
            <?php foreach ($sprints as $sprint): ?>
                <?php $existe = is_dir(__DIR__ . '/' . $sprint['dossier']); ?>
                <article class="carte">
                    <div class="carte-haut">
                        <span class="badge-sprint"><?= htmlspecialchars($sprint['code'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="badge-stack"><?= htmlspecialchars($sprint['stack'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <h2><?= htmlspecialchars($sprint['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= htmlspecialchars($sprint['resume'], ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="actions">
                        <?php if ($existe): ?>
                            <a href="<?= htmlspecialchars($sprint['entree'], ENT_QUOTES, 'UTF-8') ?>" class="btn-primaire" target="_blank" rel="noopener noreferrer">
                                <?= htmlspecialchars($sprint['entree_label'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                            <?php foreach ($sprint['liens_secondaires'] as $lien): ?>
                                <a href="<?= htmlspecialchars($lien['url'], ENT_QUOTES, 'UTF-8') ?>" class="btn-secondaire" target="_blank" rel="noopener noreferrer">
                                    <?= htmlspecialchars($lien['label'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="badge-stack">Dossier absent</span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </main>
    </div>
</body>
</html>
