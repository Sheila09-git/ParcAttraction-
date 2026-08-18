<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require "db.php";


if (!isset($_SESSION["id"]) || $_SESSION["role"] != "admin") {

    header("Location: connexion.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $titre = trim($_POST["titre"]);
    $date_debut = $_POST["date_debut"];
    $date_fin = $_POST["date_fin"];



    if (empty($titre) || empty($date_debut) || empty($date_fin)) {

        $_SESSION["erreur"] = "Tous les champs sont obligatoires.";

        header("Location: gestion_concours.php");
        exit;
    }
    if ($date_fin < $date_debut) {

        $_SESSION["erreur"] = "La date de fin doit être après la date de début.";

        header("Location: gestion_concours.php");
        exit;
    }
    $sql = "INSERT INTO concours
    (
        titre,
        date_debut,
        date_fin,
        statut
    )

    VALUES
    (
        ?,
        ?,
        ?,
        ?
    )
    ";

    $aujourdhui = date("Y-m-d");

    if ($aujourdhui < $date_debut) {

        $statut = "a_venir";
    } elseif ($aujourdhui <= $date_fin) {

        $statut = "en_cours";
    } else {

        $statut = "termine";
    }


    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $titre,
        $date_debut,
        $date_fin,
        $statut
    ]);


    $_SESSION["succes"] = "Concours créé avec succès.";


    header("Location: gestion_concours.php");

    exit;
}
