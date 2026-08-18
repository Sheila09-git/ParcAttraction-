<?php

include "db.php";
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: connexion.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: profil.php");
    exit();
}

$idReservation = (int) $_GET['id'];

$sql = "SELECT reservation.*,
               attraction.nom,
               attraction.id AS attraction_id
        FROM reservation
        INNER JOIN attraction
        ON reservation.attraction_id = attraction.id
        WHERE reservation.id = ?
        AND reservation.utilisateur_id = ?
        AND reservation.statut = 'confirmee'";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $idReservation,
    $_SESSION['id']
]);

$reservation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reservation) {

    $_SESSION['erreur'] =
        "Vous ne pouvez pas laisser un avis.";

    header("Location: profil.php");
    exit();
}
$sql = "SELECT *
        FROM avis
        WHERE utilisateur_id=?
        AND attraction_id=?";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    $_SESSION['id'],
    $reservation['attraction_id']
]);

if ($stmt->rowCount() > 0) {

    $_SESSION['erreur'] = "Vous avez déjà laissé un avis.";

    header("Location: profil.php");
    exit();
}
if (isset($_POST['publier'])) {

    $note = (int)$_POST['note'];

    $message = trim($_POST['message']);

    if ($note < 1 || $note > 5) {

        $erreur = "La note est invalide.";
    } elseif (empty($message)) {

        $erreur = "Veuillez écrire un avis.";
    } else {

        $sql = "INSERT INTO avis
        (
        note,
        message,
        statut_moderation,
        utilisateur_id,
        attraction_id
        )

        VALUES(?,?,?,?,?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([

            $note,
            $message,
            "en_attente",
            $_SESSION['id'],
            $reservation['attraction_id']

        ]);

        $_SESSION['success'] = "Merci pour votre avis.";

        header("Location: profil.php");

        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styleavis.css">
    <title>Avis</title>
</head>

<body>
    <div class="container py-5">

        <div class="card shadow p-4">

            <h2>

                Laisser un avis

            </h2>

            <p>

                Attraction :

                <strong>

                    <?= htmlspecialchars($reservation['nom']); ?>

                </strong>

            </p>

            <?php if (isset($erreur)): ?>

                <div class="alert alert-danger">

                    <?= $erreur ?>

                </div>

            <?php endif; ?>

            <form method="post">

                <div class="mb-3">

                    <label>

                        Note

                    </label>

                    <div class="rating">

                        <input type="radio" name="note" value="5" id="5">

                        <label for="5">★</label>

                        <input type="radio" name="note" value="4" id="4">

                        <label for="4">★</label>

                        <input type="radio" name="note" value="3" id="3">

                        <label for="3">★</label>

                        <input type="radio" name="note" value="2" id="2">

                        <label for="2">★</label>

                        <input type="radio" name="note" value="1" id="1">

                        <label for="1">★</label>

                    </div>

                </div>

                <div class="mb-3">

                    <label>

                        Votre avis

                    </label>

                    <textarea
                        name="message"
                        class="form-control"
                        rows="5"
                        placeholder="Partagez votre expérience..."></textarea>

                </div>

                <button
                    name="publier"
                    class="btn btn-success">

                    Publier

                </button><br>

                <a
                    href="profil.php"
                    class="btn btn-secondary">

                    Retour

                </a>

            </form>

        </div>

    </div>
</body>

</html>