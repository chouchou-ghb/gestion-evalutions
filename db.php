<?php
// Connexion à la base de données MySQL (PDO)
$host = 'localhost';
$dbname = 'dss_guelma';
$user = 'root';   // utilisateur MySQL
$pass = '';       // mot de passe MySQL (vide par défaut sous XAMPP)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()));
}

// Protège l'affichage contre les failles XSS
function h($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}