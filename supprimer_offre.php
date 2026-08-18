<?php

session_start();

require "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);


$sql = "DELETE FROM offre WHERE id=?";

$stmt = $pdo->prepare($sql);

$stmt->execute([

    $_POST["id"]

]);

$_SESSION["success"] = "Offre supprimée.";

header("Location: offres.php");
exit;
