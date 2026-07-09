<?php
/**
 * connexion.php
 * -----------------
 * Simple script de connexion (pas de classe, pas de Modèle).
 * On l'inclut en haut de chaque page qui a besoin de la base.
 */

$host     = "localhost";
$dbname   = "mglsi_news";
$user     = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
