<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories - Admin Mon Blog</title>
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
            <a href="liste.php" class="lien-menu actif">Catégories</a>
            <a href="../articles/liste.php" class="lien-menu">Articles</a>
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
                <input type="search" name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher une catégorie...">
                <button type="submit" class="bouton-action">Rechercher</button>
                <a href="liste.php" class="bouton-action js-reset-filtres">Réinitialiser</a>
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
                    <h1 class="titre-page">Gestion des Catégories</h1>
                    <p class="texte-aide">Organisez le contenu de votre blog.</p>
                </div>
                <a href="form.php" class="bouton-enregistrer">Nouvelle Catégorie</a>
            </div>

            <!-- Tableau des catégories -->
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Nom de la catégorie</th>
                        <th>Couleur</th>
                        <th>Nombre d'articles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($categories) > 0): ?>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($cat['libelle'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars(ucfirst($cat['couleur']), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int)$cat['nb_articles'] ?> article(s)</td>
                                <td>
                                    <div class="actions-table">
                                        <a href="form.php?id=<?= (int)$cat['id'] ?>" class="bouton-action">Éditer</a>
                                        <a href="liste.php?supprimer=<?= (int)$cat['id'] ?>"
                                           class="bouton-action bouton-supprimer js-confirm-delete"
                                           data-confirm="Voulez-vous vraiment supprimer cette catégorie ? (Les articles liés seront également supprimés)">
                                           Supprimer
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="cellule-vide">Aucune catégorie trouvée.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </main>
    </div>

    <script defer src="../../js/admin.js"></script>
</body>
</html>
