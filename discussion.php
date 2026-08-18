<?php

session_start();
require "db.php";


if (!isset($_GET["id"])) {

    header("Location: connexion.php");
    exit;
}


$id = $_GET["id"];



$sql = "SELECT forum_sujet.*,
               utilisateur.nom,
               utilisateur.prenom

        FROM forum_sujet

        INNER JOIN utilisateur

        ON forum_sujet.utilisateur_id = utilisateur.id

        WHERE forum_sujet.id = ?";


$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);


$sujet = $stmt->fetch(PDO::FETCH_ASSOC);



if (!$sujet) {

    echo "Sujet introuvable";
    exit;
}
$sql = "SELECT forum_message.*,
               utilisateur.nom,
               utilisateur.prenom

        FROM forum_message

        INNER JOIN utilisateur

        ON forum_message.utilisateur_id = utilisateur.id

        WHERE sujet_id = ?

        ORDER BY date_creation ASC";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_SESSION["id"])) {

        header("Location: connexion.php");
        exit;
    }

    $contenu = trim($_POST["contenu"] ?? "");

    if (empty($contenu)) {

        $erreurs[] = "Votre réponse est vide.";
    }

    if (empty($erreurs)) {

        $sql = "INSERT INTO forum_message
                (contenu, utilisateur_id, sujet_id)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $contenu,
            $_SESSION["id"],
            $id
        ]);

        header("Location: discussion.php?id=" . $id);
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
                            <a class="nav-link" href="#">Communautés</a>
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

        <a href="forum.php" class="btn btn-secondary mb-4">
            ← Retour au forum
        </a>

        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <h2 class="mb-3">
                    <?= htmlspecialchars($sujet["titre"]) ?>
                </h2>

                <p class="text-muted">

                    Créé par

                    <strong>
                        <?= htmlspecialchars($sujet["prenom"] . " " . $sujet["nom"]) ?>
                    </strong>

                    le

                    <?= date("d/m/Y à H:i", strtotime($sujet["date_creation"])) ?>

                </p>

                <hr>

                <p class="fs-5">

                    <?= nl2br(htmlspecialchars($sujet["contenu"])) ?>

                </p>

            </div>

        </div>


        <h3 class="mb-3">
            💬 Réponses
        </h3>

        <?php if (empty($messages)): ?>

            <div class="alert alert-info">

                Aucune réponse pour le moment.

            </div>

        <?php else: ?>

            <?php foreach ($messages as $message): ?>

                <div class="card mb-3">

                    <div class="card-body">

                        <h6>

                            <?= htmlspecialchars($message["prenom"] . " " . $message["nom"]) ?>

                        </h6>

                        <small class="text-muted">

                            <?= date("d/m/Y à H:i", strtotime($message["date_creation"])) ?>

                        </small>

                        <hr>

                        <p>

                            <?= nl2br(htmlspecialchars($message["contenu"])) ?>

                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>
        <h3 class="mt-5 mb-3">
            ✍️ Répondre à la discussion
        </h3>

        <form method="POST">

            <div class="mb-3">
                <?php foreach ($erreurs as $erreur): ?>

                    <div class="alert alert-danger">

                        <?= htmlspecialchars($erreur) ?>

                    </div>

                <?php endforeach; ?>
                <textarea
                    name="contenu"
                    class="form-control"
                    rows="5"
                    placeholder="Écrivez votre réponse..."></textarea>

            </div>

            <button type="submit" class="btn btn-primary">
                Envoyer
            </button>

        </form>

    </main>
</body>

</html>