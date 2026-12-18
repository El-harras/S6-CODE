<?php

require_once 'db.php';

$stmt_competences = $pdo->query("SELECT * FROM competences;");
$stmt_projets = $pdo->query("SELECT * FROM projets;");

$competences = $stmt_competences->fetchAll();
$projets = $stmt_projets->fetchAll();

require 'Accueil.php';

