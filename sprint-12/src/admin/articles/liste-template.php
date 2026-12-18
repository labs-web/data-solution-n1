<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles - Admin Mon Blog</title>
    <!-- On utilise le CSS de l'administration -->
    <link rel="stylesheet" href="../css/admin-style.css">
</head>
<body>

    <!-- 1. BARRE LATÉRALE (Sidebar) -->
    <aside class="barre-laterale">
        <div class="en-tete-logo">
            <div class="logo-icone">B.</div>
            <div>
                <h2 class="titre-admin-logo">Admin</h2>
                <span class="sous-titre-admin-logo">Mon Blog</span>
            </div>
        </div>

        <nav class="menu-navigation">
            <a href="../categories/liste.php" class="lien-menu">Catégories</a>
            <a href="liste.php" class="lien-menu actif">Articles</a>
        </nav>

        <div class="pied-barre-laterale">
            <a href="../auth/logout.php" class="lien-menu lien-deconnexion">Déconnexion</a>
        </div>
    </aside>

    <!-- 2. ZONE PRINCIPALE -->
    <div class="zone-principale">

        <!-- En-tête du haut (Topbar) -->
        <header class="en-tete-haut">
            <form method="GET" action="liste.php" class="barre-recherche">
                <?php if ($categorieId > 0): ?>
                    <input type="hidden" name="categorie_id" value="<?= (int)$categorieId ?>">
                <?php endif; ?>
                <input type="search" name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher un article...">
                <button type="submit" class="bouton-action">Rechercher</button>
            </form>

            <div class="profil-admin">
                <a href="../../index.php" class="bouton-retour">Voir le site</a>
                <span class="nom-admin">
                    Bonjour, <?= htmlspecialchars($_SESSION['utilisateur_prenom'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>
        </header>

        <!-- Contenu de la page -->
        <main class="contenu-page">

            <div class="entete-formulaire">
                <div>
                    <h1 class="titre-page">Gestion des Articles</h1>
                    <p class="texte-aide">Gérez le contenu de votre blog.</p>
                </div>
                <a href="form.php" class="bouton-enregistrer">Nouvel Article</a>
            </div>

            <!-- Barre de recherche et filtrage S11 -->
            <form method="GET" action="liste.php" class="barre-filtres">
                <input type="search" name="q" class="champ-texte champ-filtre-recherche"
                       value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="Mot-clé dans le titre ou le contenu...">
                <select name="categorie_id" class="champ-select champ-filtre-select js-filtre-categorie">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= $categorieId === (int)$cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['libelle'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="actions-filtres">
                    <button type="submit" class="bouton-enregistrer">Filtrer</button>
                    <a href="liste.php" class="bouton-annuler js-reset-filtres">Réinitialiser</a>
                </div>
            </form>

            <!-- Tableau des articles -->
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Titre de l'article</th>
                        <th>Catégorie</th>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($articles) > 0): ?>
                        <?php foreach ($articles as $article): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($article['titre'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                                    <span class="sous-titre-article">
                                        Par <?= htmlspecialchars($article['prenom'] . ' ' . $article['nom'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($article['categorie_libelle'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars(date('d M Y', strtotime($article['date_creation'])), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <div class="actions-table">
                                        <a href="form.php?id=<?= (int)$article['id'] ?>" class="bouton-action">Éditer</a>
                                        <a href="liste.php?supprimer=<?= (int)$article['id'] ?>"
                                           class="bouton-action bouton-supprimer js-confirm-delete"
                                           data-confirm="Voulez-vous vraiment supprimer cet article ?">
                                           Supprimer
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="cellule-vide">Aucun article trouvé.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </main>
    </div>

    <script defer src="../../js/admin.js"></script>
</body>
</html>
