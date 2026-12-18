<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? 'Modifier' : 'Ajouter' ?> une Catégorie - Admin Mon Blog</title>
    <!-- Lien vers notre fichier CSS natif -->
    <link rel="stylesheet" href="../css/admin-style.css">
</head>
<body>

    <!-- 1. Barre latérale gauche (Menu) -->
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

    <!-- 2. Zone principale (Droite) -->
    <div class="zone-principale">

        <!-- En-tête haut de la page -->
        <header class="en-tete-haut">
            <form method="GET" action="liste.php" class="barre-recherche">
                <input type="search" name="q" placeholder="Rechercher une catégorie...">
            </form>
            <div class="profil-admin">
                <a href="../../index.php" class="bouton-retour">Voir le site</a>
                <span class="nom-admin">
                    Bonjour, <?= htmlspecialchars($_SESSION['utilisateur_prenom'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>
        </header>

        <!-- Contenu principal -->
        <main class="contenu-page">

            <div class="entete-formulaire">
                <h1 class="titre-page"><?= $id ? 'Modifier la catégorie' : 'Ajouter une Catégorie' ?></h1>
                <a href="liste.php" class="bouton-retour">Retour à la liste</a>
            </div>

            <!-- Affichage des erreurs éventuelles -->
            <?php if (!empty($erreur)): ?>
                <div class="alerte-erreur">
                    <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <!-- Formulaire d'ajout/modification de catégorie -->
            <form action="form.php<?= $id ? '?id=' . (int)$id : '' ?>" method="POST" class="carte-formulaire">

                <div class="corps-formulaire">
                    <!-- Champ Nom -->
                    <div class="groupe-champ">
                        <label for="nom_categorie">Nom de la catégorie <span class="etoile-obligatoire">*</span></label>
                        <input type="text" id="nom_categorie" name="nom_categorie" class="champ-texte"
                               placeholder="Ex: Développement Web"
                               value="<?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?>" required>
                        <p class="texte-aide">Ce nom sera affiché publiquement sur le blog.</p>
                    </div>

                    <!-- Champ Couleur -->
                    <div class="groupe-champ">
                        <label for="couleur_categorie">Couleur <span class="etoile-obligatoire">*</span></label>
                        <select id="couleur_categorie" name="couleur_categorie" class="champ-select" required>
                            <option value="" disabled <?= empty($couleur) ? 'selected' : '' ?>>Sélectionnez une couleur</option>
                            <option value="bleu" <?= $couleur === 'bleu' ? 'selected' : '' ?>>Bleu</option>
                            <option value="rose" <?= $couleur === 'rose' ? 'selected' : '' ?>>Rose</option>
                            <option value="emeraude" <?= $couleur === 'emeraude' ? 'selected' : '' ?>>Émeraude</option>
                            <option value="violet" <?= $couleur === 'violet' ? 'selected' : '' ?>>Violet</option>
                            <option value="orange" <?= $couleur === 'orange' ? 'selected' : '' ?>>Orange</option>
                            <option value="vert" <?= $couleur === 'vert' ? 'selected' : '' ?>>Vert</option>
                        </select>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="pied-formulaire">
                    <a href="liste.php" class="bouton-annuler">Annuler</a>
                    <button type="submit" class="bouton-enregistrer">
                        <?= $id ? 'Mettre à jour' : 'Enregistrer' ?>
                    </button>
                </div>

            </form>
        </main>
    </div>

    <script defer src="../../js/admin.js"></script>
</body>
</html>
