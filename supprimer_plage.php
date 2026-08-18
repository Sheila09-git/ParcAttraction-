<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {

    header("Location: connexion.php");
    exit();
}

require "db.php";

$stmt = $pdo->prepare("DELETE FROM plage_horaire WHERE id=?");

$stmt->execute([$_GET["id"]]);

header("Location: crudattractions.php??erreur=suppression_plage");

exit();
