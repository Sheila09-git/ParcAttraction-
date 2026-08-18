<?php

session_start();
require "db.php";

if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit();
}

$ancien = $_POST["ancien_mdp"];
$nouveau = $_POST["nouveau_mdp"];
$confirmation = $_POST["confirmation_mdp"];

$sql = "SELECT email, mdp_hash
        FROM utilisateur
        WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION["id"]]);

$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!password_verify($ancien, $utilisateur["mdp_hash"])) {

    $_SESSION["erreur"] = "Le mot de passe actuel est incorrect.";

    header("Location: profil.php");
    exit();
}

if (strlen($nouveau) < 8) {

    $_SESSION["erreur"] = "Le mot de passe doit contenir au moins 8 caractères.";

    header("Location: profil.php");
    exit();
}
if (!preg_match('/[A-Z]/', $nouveau)) {
    $_SESSION["erreur"] = "Le mot de passe doit contenir au moins une majuscule.";
    header("Location: profil.php");
    exit();
}


if (!preg_match('/[a-z]/', $nouveau)) {
    $_SESSION["erreur"] = "Le mot de passe doit contenir au moins une minuscule.";
    header("Location: profil.php");
    exit();
}
if (!preg_match('/[0-9]/', $nouveau)) {
    $_SESSION["erreur"] = "Le mot de passe doit contenir au moins un chiffre.";
    header("Location: profil.php");
    exit();
}

if (!preg_match('/[\W_]/', $nouveau)) {
    $_SESSION["erreur"] = "Le mot de passe doit contenir au moins un caractère spécial.";
    header("Location: profil.php");
    exit();
}
if ($nouveau != $confirmation) {

    $_SESSION["erreur"] = "Les mots de passe ne correspondent pas.";

    header("Location: profil.php");
    exit();
}

$hash = password_hash($nouveau, PASSWORD_DEFAULT);

$sql = "UPDATE utilisateur
        SET mdp_hash = ?
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $hash,
    $_SESSION["id"]
]);

$_SESSION["success"] = "Votre mot de passe a été modifié avec succès.";

header("Location: profil.php");
exit();
