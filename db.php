<?php
$host = "localhost";
$dbname = "monparcattraction";
$user = "root";
$pass = "root";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
    );
} catch (PDOException $e) {
    die("Erreur connexion BDD : " . $e->getMessage());
}
