<?php

session_start();
require "db.php";

if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit();
}

$nom = trim($_POST["nom"]);
$prenom = trim($_POST["prenom"]);
$email = trim($_POST["email"]);

$erreurs = [];
if (empty($nom)) {
    $erreurs[] = "Le nom est obligatoire.";
}

if (empty($prenom)) {
    $erreurs[] = "Le prénom est obligatoire.";
}
if (!preg_match("/^[a-zA-Z-' ]*$/", $nom)) {
    $erreurs[] = "Le nom ne doit contenir que des lettres.";
}
if (!preg_match("/^[a-zA-Z-' ]*$/", $prenom)) {
    $erreurs[] = "Le prénom ne doit contenir que des lettres.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "Adresse e-mail invalide.";
}

$sql = "SELECT id
        FROM utilisateur
        WHERE email = ?
        AND id != ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$email, $_SESSION["id"]]);

if ($stmt->rowCount() > 0) {
    $erreurs[] = "Cette adresse e-mail est déjà utilisée.";
}

if (!empty($erreurs)) {

    $_SESSION["erreur"] = implode("<br>", $erreurs);

    header("Location: profil.php");
    exit();
}

$sql = "UPDATE utilisateur
        SET nom = ?,
            prenom = ?,
            email = ?
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $nom,
    $prenom,
    $email,
    $_SESSION["id"]
]);

$_SESSION["success"] = "Vos informations ont été mises à jour.";

header("Location: profil.php");
exit();
