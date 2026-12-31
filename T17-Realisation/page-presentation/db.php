<?php

$host = '127.0.0.1';
$dbname = 'Realisation';
$username = 'root';
$password = 'M123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=ute8mb4;", $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);


} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
;

?>