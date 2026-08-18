<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION["id"])) {

    header("Location: connexion.php");
    exit;
}
require "db.php";
$sql = "SELECT
    communaute.*,
    communaute.id,
    communaute.nom AS nom_communaute,
    communaute.description,
    communaute.date_creation,
    utilisateur.nom,
    utilisateur.prenom,
    COUNT(communaute_membre.id) AS nb_membres

FROM communaute

INNER JOIN utilisateur
ON communaute.createur_id = utilisateur.id

LEFT JOIN communaute_membre
ON communaute.id = communaute_membre.communaute_id

GROUP BY communaute.id

ORDER BY communaute.date_creation DESC";
$stmt = $pdo->query($sql);

$communautes = $stmt->fetchAll(PDO::FETCH_ASSOC);
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["creer_communaute"])) {

    $nom = trim($_POST["nom"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if (empty($nom)) {
        $erreurs[] = "Le nom de la communauté est obligatoire.";
    }

    if (empty($description)) {
        $erreurs[] = "La description est obligatoire.";
    }

    if (empty($erreurs)) {

        $sql = "INSERT INTO communaute
                (nom, description, createur_id)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $nom,
            $description,
            $_SESSION["id"]
        ]);

        $communaute_id = $pdo->lastInsertId();

        $sql = "INSERT INTO communaute_membre
                (communaute_id, utilisateur_id)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $communaute_id,
            $_SESSION["id"]
        ]);

        header("Location: communautes.php");
        exit;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["rejoindre"])) {

    $communaute_id = (int) $_POST["communaute_id"];

    $sql = "SELECT id
            FROM communaute_membre
            WHERE communaute_id = ?
            AND utilisateur_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $communaute_id,
        $_SESSION["id"]
    ]);

    if ($stmt->rowCount() == 0) {

        $sql = "INSERT INTO communaute_membre
                (communaute_id, utilisateur_id)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $communaute_id,
            $_SESSION["id"]
        ]);
    }

    header("Location: communautes.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Communautés</title>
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
                            <a class="nav-link active" aria-current="page" href="communautes.php">Communautés</a>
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

            <div>

                <h1>🌍 Communautés WonderLand</h1>

                <p class="text-muted mb-0">
                    Rejoignez une communauté et organisez des sorties avec d'autres visiteurs.
                </p>

            </div>

            <button
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalCommunaute">

                <i class="fa-solid fa-plus"></i>

                Nouvelle communauté

            </button>

        </div>
        <?php if (!empty($erreurs)): ?>

            <div class="alert alert-danger">

                <ul class="mb-0">

                    <?php foreach ($erreurs as $erreur): ?>

                        <li><?= htmlspecialchars($erreur) ?></li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>
        <?php if (empty($communautes)): ?>

            <div class="alert alert-info">

                Aucune communauté n'a encore été créée.

            </div>

        <?php endif; ?>

        <?php foreach ($communautes as $communaute): ?>

            <div class="card shadow-sm mb-4">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>

                            <h3 class="mb-2">
                                🌍 <?= htmlspecialchars($communaute["nom_communaute"]) ?>
                            </h3>

                            <p class="text-muted mb-2">

                                Créée par

                                <strong>
                                    <?= htmlspecialchars($communaute["prenom"] . " " . $communaute["nom"]) ?>
                                </strong>

                            </p>

                            <p>

                                <?= nl2br(htmlspecialchars($communaute["description"])) ?>

                            </p>

                        </div>

                        <span class="badge bg-primary fs-6">

                            👥 <?= $communaute["nb_membres"] ?> membre<?= $communaute["nb_membres"] > 1 ? "s" : "" ?>

                        </span>

                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <?php

                        $sql = "SELECT id
                        FROM communaute_membre
                        WHERE communaute_id = ?
                        AND utilisateur_id = ?";


                        $stmt = $pdo->prepare($sql);

                        $stmt->execute([
                            $communaute["id"],
                            $_SESSION["id"]
                        ]);

                        $estMembre = $stmt->rowCount() > 0;

                        ?>

                        <?php if ($estMembre): ?>

                            <button
                                class="btn btn-secondary"
                                disabled>

                                ✅ Déjà membre

                            </button>

                        <?php else: ?>

                            <form method="POST">

                                <input
                                    type="hidden"
                                    name="communaute_id"
                                    value="<?= $communaute["id"] ?>">

                                <button
                                    class="btn btn-success"
                                    name="rejoindre">

                                    Rejoindre

                                </button>

                            </form>

                        <?php endif; ?>

                        <a
                            href="communaute.php ?id=<?= $communaute["id"] ?>"
                            class="btn btn-outline-primary">

                            Voir la communauté

                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>
        <div class="modal fade" id="modalCommunaute">

            <div class="modal-dialog">

                <div class="modal-content">

                    <form method="POST">

                        <div class="modal-header">

                            <h5 class="modal-title">

                                🌍 Nouvelle communauté

                            </h5>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal">
                            </button>

                        </div>

                        <div class="modal-body">

                            <div class="mb-3">

                                <label class="form-label">

                                    Nom

                                </label>

                                <input
                                    type="text"
                                    name="nom"
                                    class="form-control"
                                    value="<?= htmlspecialchars($_POST["nom"] ?? "") ?>">

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Description

                                </label>

                                <textarea
                                    name="description"
                                    rows="4"
                                    class="form-control"><?= htmlspecialchars($_POST["description"] ?? "") ?></textarea>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">

                                Annuler

                            </button>

                            <button
                                type="submit"
                                name="creer_communaute"
                                class="btn btn-primary">

                                Créer

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </main>
    <?php if (!empty($erreurs)): ?>

        <script>
            const modal = new bootstrap.Modal(document.getElementById('modalCommunaute'));
            modal.show();
        </script>

    <?php endif; ?>
</body>

</html>