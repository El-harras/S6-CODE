<?php
// S6 : Connexion à la base de données relationnelle via PDO
require_once 'db.php';

// 1. Récupération des articles avec leur catégorie associée

$stmt = $pdo->query($sql);
$articles = $stmt->fetchAll();

// 2. Récupération de la liste des catégories pour la navigation
$stmtCategories = $pdo->query("SELECT * FROM categories ORDER BY libelle ASC");
$categories = $stmtCategories->fetchAll();

// 3. Délégation de l'affichage à la vue
require 'index-template.php';
?>