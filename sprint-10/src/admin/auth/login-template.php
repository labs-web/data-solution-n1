<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Admin Mon Blog</title>
    <!-- On utilise le CSS de l'administration -->
    <link rel="stylesheet" href="../css/admin-style.css">
</head>
<body class="page-login">

    <main class="carte-login">

        <div class="logo-icone logo-login">B.</div>
        <h1>Bienvenue</h1>
        <p>Connectez-vous à votre espace administrateur</p>

        <?php if (!empty($erreur)): ?>
            <div class="alerte-erreur">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="alerte-erreur js-login-erreur" hidden></div>

        <form action="login.php" method="POST" class="formulaire-login js-form-login">

            <div class="groupe-champ">
                <label for="email">Adresse email</label>
                <!-- On conserve la valeur saisie en cas d'erreur -->
                <input type="email" id="email" name="email" class="champ-texte" placeholder="admin@blog.local" value="<?= htmlspecialchars($_POST['email'] ?? 'admin@blog.local', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="groupe-champ">
                <div class="entete-mot-de-passe">
                    <label for="password">Mot de passe</label>
                    <a href="#password" class="lien-oublie">Oublié ?</a>
                </div>
                <input type="password" id="password" name="password" class="champ-texte" placeholder="••••••••" value="admin" required>
            </div>

            <button type="submit" class="bouton-login">
                Se connecter
            </button>

        </form>

    </main>

    <footer class="pied-login">
        <a href="../../index.php" class="lien-retour-public">Retour au site public</a>
    </footer>

    <script defer src="../../js/admin.js"></script>
</body>
</html>
