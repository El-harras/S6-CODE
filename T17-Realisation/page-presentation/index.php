<?php
require_once 'db.php';

$stmt_option = $pdo->query('SELECT * FROM options;');
$stmt_etape = $pdo->query('SELECT * FROM etapes;');

$options = $stmt_option->fetchAll();
$etapes = $stmt_etape->fetchAll() ;

require 'page-presentation.php';