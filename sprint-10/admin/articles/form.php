<?php
// form.php : Ajouter ou modifier un article
require_once '../auth/check.php';
require_once '../../db.php';

$erreur = "";
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Valeurs par défaut
$titre = "";
$contenu = "";
$categorie_id = "";
$auteur_id = "";
$image_existante = "";

// 1. Récupération des catégories et auteurs pour les listes déroulantes
$stmtCat = $pdo->query("SELECT id, libelle FROM categories ORDER BY libelle ASC");
$categories = $stmtCat->fetchAll();

$stmtAut = $pdo->query("SELECT id, nom, prenom FROM auteurs ORDER BY nom ASC");
$auteurs = $stmtAut->fetchAll();

// 2. Si c'est une modification, on récupère les données
if ($id && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $article = $stmt->fetch();

    if ($article) {
        $titre = $article['titre'];
        $contenu = $article['contenu'];
        $categorie_id = $article['categorie_id'];
        $auteur_id = $article['auteur_id'];
        $image_existante = $article['image'];
    } else {
        die("Erreur : Article introuvable.");
    }
}

// 3. Si le formulaire est soumis (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre_article'] ?? '');
    $contenu = trim($_POST['contenu_article'] ?? '');
    $categorie_id = (int)($_POST['categorie_article'] ?? 0);
    $auteur_id = (int)($_POST['auteur_article'] ?? 0);
    $image_existante = trim($_POST['image_existante'] ?? '');
    $image_nom = $image_existante !== '' ? $image_existante : 'article-example.png';

    // Validation des champs obligatoires
    if (empty($titre) || empty($contenu) || $categorie_id <= 0 || $auteur_id <= 0) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    }

    // Gestion sécurisée de l'upload d'image (N1)
    if ($erreur === '' && isset($_FILES['image_article']) && $_FILES['image_article']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image_article']['error'] !== UPLOAD_ERR_OK) {
            $erreur = "Erreur lors du téléchargement de l'image.";
        } else {
            $tailleMax = 2 * 1024 * 1024; // 2 Mo
            $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];
            $mimesAutorises = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp'
            ];

            $tmpName = $_FILES['image_article']['tmp_name'];
            $nomOriginal = $_FILES['image_article']['name'] ?? '';
            $extension = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));

            if ($_FILES['image_article']['size'] > $tailleMax) {
                $erreur = "L'image dépasse la taille maximale autorisée (2 Mo).";
            } elseif (!in_array($extension, $extensionsAutorisees, true)) {
                $erreur = "Extension de fichier non autorisée. Formats acceptés : JPG, JPEG, PNG, WEBP.";
            } else {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeReel = $finfo ? finfo_file($finfo, $tmpName) : false;
                if ($finfo) {
                    finfo_close($finfo);
                }

                if ($mimeReel === false || !in_array($mimeReel, array_values($mimesAutorises), true) || $mimesAutorises[$extension] !== $mimeReel) {
                    $erreur = "Type MIME de l'image invalide. Formats acceptés : JPG, PNG, WEBP.";
                } else {
                    $baseNom = pathinfo($nomOriginal, PATHINFO_FILENAME);
                    $baseNomSain = preg_replace('/[^a-zA-Z0-9_-]/', '-', $baseNom);
                    $baseNomSain = trim((string)$baseNomSain, '-');
                    if ($baseNomSain === '') {
                        $baseNomSain = 'article';
                    }

                    $nomFichierUnique = $baseNomSain . '-' . uniqid() . '.' . $extension;
                    $dossierImages = '../../images/';

                    if (!is_dir($dossierImages) || !move_uploaded_file($tmpName, $dossierImages . $nomFichierUnique)) {
                        $erreur = "Impossible d'enregistrer l'image sur le serveur.";
                    } else {
                        $image_nom = $nomFichierUnique;
                    }
                }
            }
        }
    }

    if ($erreur === '') {
        if ($id) {
            // Mode modification (UPDATE)
            $stmt = $pdo->prepare("UPDATE articles SET titre = :titre, contenu = :contenu, categorie_id = :categorie_id, auteur_id = :auteur_id, image = :image WHERE id = :id");
            $stmt->execute([
                'titre' => $titre,
                'contenu' => $contenu,
                'categorie_id' => $categorie_id,
                'auteur_id' => $auteur_id,
                'image' => $image_nom,
                'id' => $id
            ]);
        } else {
            // Mode création (INSERT)
            $stmt = $pdo->prepare("INSERT INTO articles (titre, contenu, categorie_id, auteur_id, image, date_creation) VALUES (:titre, :contenu, :categorie_id, :auteur_id, :image, NOW())");
            $stmt->execute([
                'titre' => $titre,
                'contenu' => $contenu,
                'categorie_id' => $categorie_id,
                'auteur_id' => $auteur_id,
                'image' => $image_nom
            ]);
        }

        // Redirection vers la liste
        header("Location: liste.php");
        exit();
    }
}

// Inclure la vue
require 'form-template.php';
?>
