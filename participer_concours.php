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


$concours_id = $_GET["id"];


$sql = "SELECT *
        FROM concours
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$concours_id]);

$concours = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$concours) {

    header("Location: concours.php");
    exit;
}

$sql = "SELECT id
        FROM concours_photo
        WHERE concours_id = ?
        AND utilisateur_id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $concours_id,
    $_SESSION["id"]
]);

if ($stmt->fetch()) {

    $_SESSION["erreur"] = "Vous avez déjà participé à ce concours.";

    header("Location: concours.php");
    exit;
}
if (
    $concours["statut"] != "en_cours" ||
    $concours["date_debut"] > date("Y-m-d") ||
    $concours["date_fin"] < date("Y-m-d")
) {

    $_SESSION["erreur"] = "Ce concours n'est pas actuellement ouvert aux participations.";

    header("Location: concours.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {


        $photo = $_FILES["photo"];


        $extension = strtolower(
            pathinfo(
                $photo["name"],
                PATHINFO_EXTENSION
            )
        );


        $extensions = [
            "jpg",
            "jpeg",
            "png"
        ];


        if (in_array($extension, $extensions)) {


            $nom_image = uniqid() . "." . $extension;


            move_uploaded_file(
                $photo["tmp_name"],
                "uploads/concours/" . $nom_image
            );


            $sql = "INSERT INTO concours_photo
            (
                url_image,
                concours_id,
                utilisateur_id
            )

            VALUES
            (?, ?, ?)
            ";


            $stmt = $pdo->prepare($sql);


            $stmt->execute([
                $nom_image,
                $concours_id,
                $_SESSION["id"]
            ]);


            header("Location: concours.php");

            exit;
        }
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

        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="concours.php" class="btn btn-secondary mb-4">
                ← Retour aux Concours
            </a>
            <div class="container mt-5">


                <div class="card shadow">


                    <div class="card-header bg-dark text-white">

                        <h3>

                            🏆 <?= htmlspecialchars($concours["titre"]) ?>

                        </h3>

                    </div>



                    <div class="card-body">


                        <form method="POST"
                            enctype="multipart/form-data">


                            <div class="mb-3">


                                <label class="form-label">

                                    Choisir votre photo

                                </label>


                                <input
                                    type="file"
                                    name="photo"
                                    class="form-control"
                                    accept="image/*"
                                    required>


                            </div>



                            <button class="btn btn-primary">

                                Envoyer ma participation

                            </button>


                        </form>


                    </div>


                </div>


            </div>
        </div>
    </main>
</body>

</html>