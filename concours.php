<?php

session_start();
if (!isset($_SESSION["id"])) {

    header("Location: connexion.php");
    exit;
}
require "db.php";

$sql = "SELECT *
FROM concours
WHERE statut IN ('en_cours', 'termine')
ORDER BY date_debut DESC
";

$stmt = $pdo->query($sql);

$concours = $stmt->fetchAll(PDO::FETCH_ASSOC);


$concours_en_cours = [];
$concours_termines = [];


foreach ($concours as $c) {

    if ($c["statut"] == "en_cours") {

        $concours_en_cours[] = $c;
    } else {

        $concours_termines[] = $c;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Concours photo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styleacc.css">
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg custom-navbar">
            <div class="container-fluid px-4">
                <a class="navbar-brand fw-bold" href="#"> WonderLand</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navMenu">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link " href="attractions.php">Attractions</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reservation.php">Réserver</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="forum.php">Forum</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link " href="communautes.php">Communautés</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="concours.php">Concours Photo</a>
                        </li>
                    </ul>
                    <?php if (isset($_SESSION['id'])): ?>

                        <div class="d-flex gap-2">

                            <a href="profil.php" class="btn rounded-pill px-4 connex">
                                Mon profil
                            </a>

                            <a href="deconnexion.php"
                                class="btn btn-danger rounded-pill px-4">
                                Déconnexion
                            </a>

                        </div>

                    <?php else: ?>

                        <a href="connexion.php" class="btn rounded-pill px-4 connex">
                            Connexion
                        </a>

                    <?php endif; ?>

                </div>
            </div>
        </nav>
    </header>
    <br>
    <main class="container py-5">

        <div class="text-center mb-5">

            <h1 class="fw-bold">
                📸 Concours WonderLand
            </h1>

            <p class="text-muted fs-5">
                Partagez vos plus beaux souvenirs à WonderLand,
                votez pour vos photos préférées et tentez de devenir
                le grand gagnant du concours.
            </p>

        </div>


        <?php if (empty($concours_en_cours) && empty($concours_termines)): ?>

            <div class="alert alert-info text-center shadow-sm">

                <h4>📸 Aucun concours disponible</h4>

                <p class="mb-0">
                    Il n'y a actuellement aucun concours photo.
                    Revenez bientôt !
                </p>

            </div>


        <?php endif; ?>
        <?php if (!empty($concours_en_cours)): ?>

            <h2 class="fw-bold mb-4">

                🟢 Concours en cours

            </h2>

            <?php foreach ($concours_en_cours as $c): ?>

                <div class="card shadow-sm mb-5">

                    <div class="card-body text-center">

                        <h2 class="fw-bold">

                            🏆 <?= htmlspecialchars($c["titre"]) ?>

                        </h2>
                        <span class="badge bg-success">
                            Concours en cours
                        </span>

                        <p class="text-muted">

                            📅 Du

                            <strong>
                                <?= date("d/m/Y", strtotime($c["date_debut"])) ?>
                            </strong>

                            au

                            <strong>
                                <?= date("d/m/Y", strtotime($c["date_fin"])) ?>
                            </strong>

                        </p>
                        <?php if ($c["statut"] == "en_cours"): ?>

                            <a
                                href="participer_concours.php?id=<?= $c["id"] ?>"
                                class="btn btn-primary">

                                📤 Participer au concours

                            </a>

                        <?php endif; ?>

                    </div>

                </div>

                <h3 class="mb-4">

                    📸 Photos participantes

                </h3>


                <?php

                $sql = "SELECT
                    cp.*,
                    u.nom,
                    u.prenom

                FROM concours_photo cp

                INNER JOIN utilisateur u
                    ON cp.utilisateur_id = u.id

                WHERE cp.concours_id = ?

                ORDER BY cp.nb_votes DESC";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([$c["id"]]);

                $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                ?>


                <?php if (empty($photos)): ?>

                    <div class="alert alert-secondary mb-5">

                        📷 Aucune photo n'a encore été publiée.

                        <br>

                        Soyez le premier à participer !

                    </div>

                <?php else: ?>


                    <div class="row">


                        <?php foreach ($photos as $photo): ?>


                            <div class="col-md-4 mb-4">


                                <div class="card shadow-sm h-100">


                                    <img
                                        src="uploads/concours/<?= htmlspecialchars($photo["url_image"]) ?>"
                                        class="card-img-top"
                                        style="height:250px; object-fit:cover;"
                                        alt="Photo du concours">


                                    <div class="card-body">
                                        <p class="mb-2">

                                            📸

                                            <strong>
                                                <?= htmlspecialchars($photo["prenom"]) ?>
                                                <?= htmlspecialchars($photo["nom"]) ?>
                                            </strong>

                                        </p>


                                        <p class="text-danger fw-bold">

                                            ❤️ <?= $photo["nb_votes"] ?> votes

                                        </p>
                                        <?php if ($c["statut"] == "en_cours"): ?>

                                            <a
                                                href="voter_photo.php?id=<?= $photo["id"] ?>"
                                                class="btn btn-outline-danger">

                                                ❤️ Voter

                                            </a>

                                        <?php endif; ?>


                                    </div>

                                </div>


                            </div>


                        <?php endforeach; ?>



                    </div>


                <?php endif; ?>


            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (!empty($concours_termines)): ?>

            <hr class="my-5">

            <h2 class="fw-bold mb-4">

                🏆 Concours terminés

            </h2>


            <?php foreach ($concours_termines as $c): ?>
                <?php
                $sql = "SELECT
            cp.*,
            u.nom,
            u.prenom

        FROM concours_photo cp

        INNER JOIN utilisateur u
            ON cp.utilisateur_id = u.id

        WHERE cp.concours_id = ?
        AND cp.gagnant = 1
        LIMIT 1";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([$c["id"]]);

                $gagnant = $stmt->fetch(PDO::FETCH_ASSOC);
                ?>
                <div class="card shadow-sm mb-5">

                    <div class="card-body text-center">

                        <h2 class="fw-bold">

                            🏆 <?= htmlspecialchars($c["titre"]) ?>

                        </h2>

                        <span class="badge bg-secondary">

                            Concours terminé

                        </span>

                        <p class="text-muted mt-3">

                            📅 Du

                            <strong>
                                <?= date("d/m/Y", strtotime($c["date_debut"])) ?>
                            </strong>

                            au

                            <strong>
                                <?= date("d/m/Y", strtotime($c["date_fin"])) ?>
                            </strong>

                        </p>

                    </div>

                </div>
                <?php if ($gagnant): ?>

                    <div class="card shadow-sm mb-5 border-warning">

                        <div class="card-body text-center">

                            <h3 class="fw-bold mb-4">

                                🏆 Gagnant du concours 🏆

                            </h3>


                            <img
                                src="uploads/concours/<?= htmlspecialchars($gagnant["url_image"]) ?>"
                                class="img-fluid rounded"
                                style="max-height:400px; object-fit:cover;"
                                alt="Photo gagnante">


                            <h4 class="fw-bold mt-4">

                                <?= htmlspecialchars($gagnant["prenom"]) ?>

                                <?= htmlspecialchars($gagnant["nom"]) ?>

                            </h4>


                            <p class="text-danger fw-bold fs-5">

                                ❤️ <?= $gagnant["nb_votes"] ?> votes

                            </p>

                        </div>

                    </div>

                <?php endif; ?>
            <?php endforeach; ?>

        <?php endif; ?>
    </main>
</body>

</html>