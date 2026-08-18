<?php

session_start();
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

$email = $_POST['email'];
$nombre = (int)$_POST['nombre'];

$sql = $pdo->prepare("SELECT * FROM utilisateur WHERE email=?");
$sql->execute([$email]);

$user = $sql->fetch();

if (!$user) {

    $_SESSION['error'] = "Utilisateur introuvable.";

    header("Location: dashboard_gestionnaire.php");
    exit();
}

$update = $pdo->prepare("UPDATE utilisateur SET jetons=jetons+? WHERE id=?");

$update->execute([$nombre, $user['id']]);

$historique = $pdo->prepare("INSERT INTO transaction_jeton(utilisateur_id,gestionnaire_id,nombre,type)
VALUES(?,?,?,'ajout')");

$historique->execute([
    $user['id'],
    $_SESSION['id'],
    $nombre
]);
$_SESSION['success'] = "Les jetons ont été ajoutés avec succès ";
header("Location: dashboard_gestionnaire.php");
