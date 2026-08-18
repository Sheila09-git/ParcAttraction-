<?php

session_start();

require "db.php";


if (!isset($_SESSION["id"]) || $_SESSION["role"] != "admin") {

    header("Location: connexion.php");
    exit;
}


if (!isset($_GET["id"])) {

    header("Location: gestion_concours.php");
    exit;
}


$photo_id = intval($_GET["id"]);



$sql = "SELECT *
FROM concours_photo
WHERE id = ?
";


$stmt = $pdo->prepare($sql);

$stmt->execute([$photo_id]);

$photo = $stmt->fetch(PDO::FETCH_ASSOC);



if (!$photo) {

    header("Location: gestion_concours.php");
    exit;
}



if ($photo["gagnant"] == 1) {

    header("Location: gestion_concours.php?concours=" . $photo["concours_id"]);
    exit;
}

$sql = "SELECT *
FROM concours_photo
WHERE concours_id = ?
AND gagnant = 1
";


$stmt = $pdo->prepare($sql);

$stmt->execute([
    $photo["concours_id"]
]);


if ($stmt->rowCount() > 0) {

    $_SESSION["erreur"] = "Un gagnant a déjà été choisi pour ce concours.";

    header("Location: gestion_concours.php?concours=" . $photo["concours_id"]);

    exit;
}

$pdo->beginTransaction();
try {

    $sql = "UPDATE concours_photo
            SET gagnant = 1
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$photo_id]);


    $sql = "UPDATE utilisateur
            SET jetons = jetons + 10
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$photo["utilisateur_id"]]);


    $sql = "UPDATE concours
            SET statut = 'termine'
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$photo["concours_id"]]);


    $pdo->commit();

    $_SESSION["succes"] = "Le gagnant a été choisi avec succès. 10 jetons ont été ajoutés.";
} catch (Exception $e) {

    $pdo->rollBack();

    $_SESSION["erreur"] = "Une erreur est survenue.";
}



header("Location: gestion_concours.php?concours=" . $photo["concours_id"]);

exit;
