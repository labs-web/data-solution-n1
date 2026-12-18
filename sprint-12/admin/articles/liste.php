<?php
// liste.php : Liste, recherche et filtrage des articles pour l'administration
require_once '../auth/check.php';
require_once '../../db.php';

// Si une demande de suppression est envoyée
if (isset($_GET['supprimer'])) {
    $idASupprimer = (int)$_GET['supprimer'];
    $stmtDel = $pdo->prepare("DELETE FROM articles WHERE id = :id");
    $stmtDel->execute(['id' => $idASupprimer]);

    // Redirection
    header("Location: liste.php");
    exit();
}

// Paramètres de recherche et de filtrage S11
$q = trim($_GET['q'] ?? '');
$categorieId = isset($_GET['categorie_id']) && $_GET['categorie_id'] !== '' ? (int)$_GET['categorie_id'] : 0;

// Récupération des catégories pour le filtre
$stmtCategories = $pdo->query("SELECT id, libelle FROM categories ORDER BY libelle ASC");
$categories = $stmtCategories->fetchAll();

// Construction sécurisée de la requête filtrée (100 % PDO préparé)
$conditions = [];
$params = [];

if ($q !== '') {
    $conditions[] = "(a.titre LIKE :q_titre OR a.contenu LIKE :q_contenu)";
    $params['q_titre'] = '%' . $q . '%';
    $params['q_contenu'] = '%' . $q . '%';
}

if ($categorieId > 0) {
    $conditions[] = "a.categorie_id = :categorie_id";
    $params['categorie_id'] = $categorieId;
}

$sql = "
    SELECT a.id, a.titre, a.date_creation, c.libelle AS categorie_libelle, aut.nom, aut.prenom
    FROM articles a
    JOIN categories c ON a.categorie_id = c.id
    JOIN auteurs aut ON a.auteur_id = aut.id
";

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY a.date_creation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

// Inclure la vue
require 'liste-template.php';
?>
