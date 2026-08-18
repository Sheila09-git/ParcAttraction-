<?php

session_start();

require "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

$id = $_POST["id"];

$sql = "UPDATE offre

SET

nom=?,
type=?,
quantite_achetee=?,
quantite_offerte=?,
pourcentage_reduction=?,
statut=?

WHERE id=?";

$stmt = $pdo->prepare($sql);

$stmt->execute([

    $_POST["nom"],
    $_POST["type"],
    $_POST["quantite_achetee"],
    $_POST["quantite_offerte"],
    $_POST["pourcentage_reduction"],
    $_POST["statut"],
    $id

]);

$_SESSION["success"] = "Offre modifiée.";

header("Location: offres.php");
exit;
