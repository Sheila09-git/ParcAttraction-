<?php

session_start();
require "db.php";

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: connexion.php");
    exit;
}

$nom = trim($_POST["nom"]);
$type = $_POST["type"];
$quantite_achetee = (int)$_POST["quantite_achetee"];
$quantite_offerte = (int)$_POST["quantite_offerte"];
$pourcentage = (int)$_POST["pourcentage_reduction"];
$statut = $_POST["statut"];


if ($nom == "") {

    $_SESSION["erreur"] = "Le nom est obligatoire.";
} elseif ($quantite_achetee <= 0) {

    $_SESSION["erreur"] = "La quantité achetée est invalide.";
} elseif ($type == "gratuit" && $quantite_offerte <= 0) {

    $_SESSION["erreur"] = "Le nombre offert est invalide.";
} elseif ($type == "reduction" && ($pourcentage <= 0 || $pourcentage > 100)) {

    $_SESSION["erreur"] = "Le pourcentage est invalide.";
} else {

    $sql = "INSERT INTO offre
    (
        nom,
        type,
        quantite_achetee,
        quantite_offerte,
        pourcentage_reduction,
        statut
    )

    VALUES(?,?,?,?,?,?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([

        $nom,
        $type,
        $quantite_achetee,
        $quantite_offerte,
        $pourcentage,
        $statut

    ]);

    $_SESSION["success"] = "Offre ajoutée avec succès.";
}

header("Location: offres.php");
exit;
