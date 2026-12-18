<?php
// liste.php : Liste et recherche des catégories pour l'administration
require_once '../auth/check.php';
require_once '../../db.php';

// Si une demande de suppression est envoyée
if (isset($_GET['supprimer'])) {
    $idASupprimer = (int)$_GET['supprimer'];
    // On supprime la catégorie (les articles liés seront supprimés grâce au ON DELETE CASCADE dans la BDD)
    $stmtDel = $pdo->prepare("DELETE FROM categories WHERE id = :id");
    $stmtDel->execute(['id' => $idASupprimer]);

    // Redirection pour éviter de resoumettre en rafraîchissant la page
    header("Location: liste.php");
    exit();
}

// Paramètre de recherche S11
$q = trim($_GET['q'] ?? '');

// Récupération des catégories avec le nombre d'articles (filtrée si recherche active)
$sql = "
    SELECT c.*, COUNT(a.id) AS nb_articles
    FROM categories c
    LEFT JOIN articles a ON c.id = a.categorie_id
";
$params = [];

if ($q !== '') {
    $sql .= " WHERE c.libelle LIKE :q";
    $params['q'] = '%' . $q . '%';
}

$sql .= " GROUP BY c.id ORDER BY c.libelle ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$categories = $stmt->fetchAll();

// Inclure la vue
require 'liste-template.php';
?>
