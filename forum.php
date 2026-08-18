<?php

session_start();
if (!isset($_SESSION["id"])) {

    header("Location: connexion.php");
    exit;
}
require "db.php";

$sql = "SELECT forum_sujet.*,
               utilisateur.nom,
               utilisateur.prenom,
               COUNT(forum_message.id) AS nb_reponses

        FROM forum_sujet

        INNER JOIN utilisateur
        ON forum_sujet.utilisateur_id = utilisateur.id

        LEFT JOIN forum_message
        ON forum_sujet.id = forum_message.sujet_id

        GROUP BY forum_sujet.id

        ORDER BY forum_sujet.date_creation DESC";

$stmt = $pdo->query($sql);

$sujets = $stmt->fetchAll(PDO::FETCH_ASSOC);
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    if (!isset($_SESSION['id'])) {

        header("Location: connexion.php");
        exit;
    }


    $titre = trim($_POST["titre"] ?? "");
    $contenu = trim($_POST["contenu"] ?? "");


    if (empty($titre)) {
        $erreurs[] = "Le titre est obligatoire.";
    }


    if (empty($contenu)) {
        $erreurs[] = "Le message est obligatoire.";
    }



    if (empty($erreurs)) {


        $sql = "INSERT INTO forum_sujet 
                (titre, contenu, utilisateur_id)
                VALUES (?, ?, ?)";


        $stmt = $pdo->prepare($sql);


        $stmt->execute([
            $titre,
            $contenu,
            $_SESSION['id']
        ]);


        header("Location: forum.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>forum</title>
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
                            <a class="nav-link" href="attractions.php">Attractions</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reservation.php">Réserver</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="forum.php">Forum</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="communautes.php">Communautés</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="concours.php">Concours Photo</a>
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

            <div class="text-center mb-5">

                <h1 class="fw-bold">
                    💬 Le forum WonderLand
                </h1>

                <p class="text-muted fs-5">
                    Posez vos questions, partagez vos expériences et
                    échangez vos conseils avec les autres visiteurs.
                </p>

            </div>

            <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalSujet">

                <i class="fa-solid fa-plus"></i>
                Nouveau sujet

            </button>
        </div>
        <?php foreach ($sujets as $sujet): ?>

            <div class="card mb-3 shadow-sm">

                <div class="card-body">

                    <h4>

                        <?= htmlspecialchars($sujet["titre"]) ?>

                    </h4>

                    <p class="text-muted mb-2">

                        Créé par

                        <strong>

                            <?= htmlspecialchars($sujet["prenom"] . " " . $sujet["nom"]) ?>

                        </strong>

                        le

                        <?= date("d/m/Y H:i", strtotime($sujet["date_creation"])) ?>

                    </p>
                    <p class="text-primary">

                        💬

                        <?= $sujet["nb_reponses"] ?>

                        réponse<?= $sujet["nb_reponses"] > 1 ? "s" : "" ?>

                    </p>

                    <a
                        href="discussion.php?id=<?= $sujet["id"] ?>"
                        class="btn btn-outline-primary">

                        Voir la discussion

                    </a>

                </div>

            </div>

        <?php endforeach; ?>
        <div class="modal fade" id="modalSujet">

            <div class="modal-dialog">

                <div class="modal-content">


                    <div class="modal-header">

                        <h5 class="modal-title">
                            ✏️ Nouveau sujet
                        </h5>

                        <button class="btn-close"
                            data-bs-dismiss="modal">
                        </button>

                    </div>



                    <form method="POST">

                        <?php foreach ($erreurs as $erreur): ?>

                            <div class="alert alert-danger">
                                <?= htmlspecialchars($erreur) ?>
                            </div>

                        <?php endforeach; ?>
                        <div class="modal-body">


                            <div class="mb-3">

                                <label class="form-label">
                                    Titre
                                </label>

                                <input
                                    type="text"
                                    name="titre"
                                    class="form-control"
                                    placeholder="Ex : Quelle attraction préférez-vous ?">

                            </div>



                            <div class="mb-3">

                                <label class="form-label">
                                    Message
                                </label>


                                <textarea
                                    name="contenu"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Votre message..."></textarea>


                            </div>


                        </div>



                        <div class="modal-footer">


                            <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">

                                Annuler

                            </button>


                            <button class="btn btn-primary">

                                Publier

                            </button>


                        </div>


                    </form>


                </div>

            </div>

        </div>

    </main>
    <?php if (!empty($erreurs)): ?>

        <script>
            document.addEventListener("DOMContentLoaded", function() {

                let modal = new bootstrap.Modal(
                    document.getElementById("modalSujet")
                );

                modal.show();

            });
        </script>

    <?php endif; ?>

</body>

</html>