<?php

session_start();

require "db.php";


if (!isset($_SESSION["id"])) {

    header("Location: connexion.php");
    exit;
}


if (!isset($_GET["id"])) {

    header("Location: concours.php");
    exit;
}


$photo_id = $_GET["id"];

$user_id = $_SESSION["id"];
$sql = "SELECT utilisateur_id
        FROM concours_photo
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$photo_id]);

$photo = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$photo) {

    $_SESSION["erreur"] = "Cette photo n'existe pas.";

    header("Location: concours.php");

    exit;
}


if ($photo["utilisateur_id"] == $user_id) {

    $_SESSION["erreur"] = "Vous ne pouvez pas voter pour votre propre photo.";

    header("Location: concours.php");

    exit;
}
$sql = "SELECT concours_photo.id
        FROM concours_photo
        INNER JOIN concours
            ON concours_photo.concours_id = concours.id
        WHERE concours_photo.id = ?
        AND concours.statut = 'en_cours'
        AND concours.date_debut <= CURDATE()
        AND concours.date_fin >= CURDATE()";

$stmt = $pdo->prepare($sql);

$stmt->execute([$photo_id]);

if (!$stmt->fetch()) {

    $_SESSION["erreur"] = "Le vote pour ce concours est terminé.";

    header("Location: concours.php");

    exit;
}
$sql = "SELECT *
FROM concours_vote
WHERE concours_photo_id = ?
AND utilisateur_id = ?
";


$stmt = $pdo->prepare($sql);

$stmt->execute([
    $photo_id,
    $user_id
]);


if ($stmt->rowCount() > 0) {


    $_SESSION["erreur"] = "Vous avez déjà voté pour cette photo.";

    header("Location: concours.php");

    exit;
}



$pdo->beginTransaction();


try {


    $sql = "INSERT INTO concours_vote
    (
        concours_photo_id,
        utilisateur_id
    )

    VALUES
    (?, ?)
    ";


    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $photo_id,
        $user_id
    ]);




    $sql = "UPDATE concours_photo

    SET nb_votes = nb_votes + 1

    WHERE id = ?
    ";


    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $photo_id
    ]);



    $pdo->commit();
} catch (Exception $e) {


    $pdo->rollBack();
}



header("Location: concours.php");

exit;
