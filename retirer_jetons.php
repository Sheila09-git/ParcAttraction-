<?php

session_start();

include "db.php";

$email = $_POST['email'];

$nombre = (int)$_POST['nombre'];

$sql = $pdo->prepare("SELECT * FROM utilisateur WHERE email=?");

$sql->execute([$email]);

$user = $sql->fetch();

if (!$user) {

    die("Utilisateur introuvable");
}

if ($user['jetons'] < $nombre) {

    $_SESSION['error'] = "Le client ne possède pas assez de jetons.";

    header("Location: dashboard_gestionnaire.php");
    exit();
}

$update = $pdo->prepare("UPDATE utilisateur SET jetons=jetons-? WHERE id=?");

$update->execute([$nombre, $user['id']]);

$historique = $pdo->prepare("INSERT INTO transaction_jeton(utilisateur_id,gestionnaire_id,nombre,type)
VALUES(?,?,?,'suppression')");

$historique->execute([
    $user['id'],
    $_SESSION['id'],
    $nombre
]);
$_SESSION['success'] = "Les jetons ont été retirés avec succès.";

header("Location: dashboard_gestionnaire.php");
