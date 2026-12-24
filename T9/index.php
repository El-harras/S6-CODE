<?php
// index.php
require_once 'db.php'; // Importer la connexion

// La variable $pdo est maintenant magiquement disponible !
$stmt = $pdo->query("SELECT * FROM articles");
$articles = $stmt->fetchAll();

require 'index-template.php';
?>