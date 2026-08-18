<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION["id"])) {

    header("Location: connexion.php");
    exit;
}

require "db.php";
$erreurs = [];
$succes = "";

$id = (int)($_GET["id"] ?? 0);
$sql = "SELECT
            communaute.*,
            communaute.nom AS nom_communaute,
            utilisateur.nom AS nom_utilisateur,
            utilisateur.prenom AS prenom_utilisateur

        FROM communaute

        INNER JOIN utilisateur
            ON communaute.createur_id = utilisateur.id

        WHERE communaute.id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$communaute = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$communaute) {

    header("Location: communautes.php");
    exit;
}
$sql = "SELECT id

        FROM communaute_membre

        WHERE communaute_id = ?
        AND utilisateur_id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $id,
    $_SESSION["id"]
]);

if ($stmt->rowCount() == 0) {

    header("Location: communautes.php");
    exit;
}
$sql = "SELECT
            utilisateur.id,
            utilisateur.nom,
            utilisateur.prenom

        FROM communaute_membre

        INNER JOIN utilisateur

        ON communaute_membre.utilisateur_id = utilisateur.id

        WHERE communaute_id = ?

        ORDER BY utilisateur.nom";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$membres = $stmt->fetchAll(PDO::FETCH_ASSOC);
$sql = "SELECT
            communaute_sortie.*,
            attraction.nom AS attraction_nom

        FROM communaute_sortie

        LEFT JOIN attraction

        ON communaute_sortie.attraction_id = attraction.id

        WHERE communaute_id = ?

        ORDER BY date_sortie ASC";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$sorties = $stmt->fetchAll(PDO::FETCH_ASSOC);
$sql = "SELECT id, nom
        FROM attraction
        ORDER BY nom";

$stmt = $pdo->query($sql);

$attractions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["creer_sortie"])) {

    $titre = trim($_POST["titre"] ?? "");
    $date_sortie = $_POST["date_sortie"] ?? "";
    $nb_places = (int) ($_POST["nb_places"] ?? 0);

    $attraction_id = !empty($_POST["attraction_id"])
        ? (int) $_POST["attraction_id"]
        : null;

    if ($titre == "") {
        $erreurs[] = "Le titre est obligatoire.";
    }

    if ($date_sortie == "") {
        $erreurs[] = "La date est obligatoire.";
    }

    if ($nb_places <= 0) {
        $erreurs[] = "Le nombre de places doit être supérieur à 0.";
    }

    if (empty($erreurs)) {

        $sql = "INSERT INTO communaute_sortie
                (titre,date_sortie,nb_places_max,communaute_id,attraction_id)
                VALUES (?,?,?,?,?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $titre,
            $date_sortie,
            $nb_places,
            $id,
            $attraction_id
        ]);
        $_SESSION["succes"] = "La sortie a été créée avec succès.";
        header("Location: communaute.php?id=" . $id);
        exit;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["inscription_sortie"])) {

    $sortie_id = (int) $_POST["sortie_id"];

    $sql = "SELECT id
            FROM communaute_sortie_inscrit
            WHERE sortie_id = ?
            AND utilisateur_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $sortie_id,
        $_SESSION["id"]
    ]);

    if ($stmt->rowCount() > 0) {

        $erreurs[] = "Vous êtes déjà inscrit à cette sortie.";
    } else {

        $sql = "SELECT COUNT(*) AS nb
                FROM communaute_sortie_inscrit
                WHERE sortie_id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$sortie_id]);

        $nb = $stmt->fetch(PDO::FETCH_ASSOC);

        $sql = "SELECT nb_places_max
                FROM communaute_sortie
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$sortie_id]);

        $sortie = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($nb["nb"] >= $sortie["nb_places_max"]) {

            $erreurs[] = "Cette sortie est complète.";
        } else {

            $sql = "INSERT INTO communaute_sortie_inscrit
                    (sortie_id, utilisateur_id)
                    VALUES (?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $sortie_id,
                $_SESSION["id"]
            ]);

            $_SESSION["succes"] = "Vous êtes inscrit à cette sortie.";

            header("Location: communaute.php?id=" . $id);
            exit;
        }
    }
}
$sql = "SELECT
            communaute_vote.*,

            (
                SELECT COUNT(*)

                FROM communaute_vote_choix

                WHERE vote_id = communaute_vote.id

            ) AS nb_votes

        FROM communaute_vote

        WHERE communaute_id = ?

        ORDER BY date_creation DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$votes = $stmt->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["creer_vote"])) {

    $titre = trim($_POST["titre_vote"] ?? "");
    $activite = trim($_POST["activite"] ?? "");

    if (empty($titre)) {
        $erreurs[] = "Le titre du vote est obligatoire.";
    }

    if (empty($activite)) {
        $erreurs[] = "L'activité est obligatoire.";
    }

    if (empty($erreurs)) {

        $sql = "INSERT INTO communaute_vote
                (titre, activite_proposee, communaute_id, utilisateur_id)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $titre,
            $activite,
            $id,
            $_SESSION["id"]
        ]);

        $_SESSION["succes"] = "Le vote a été créé avec succès.";

        header("Location: communaute.php?id=" . $id);
        exit;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["voter"])) {

    $vote_id = (int) $_POST["vote_id"];

    $sql = "SELECT id

            FROM communaute_vote_choix

            WHERE vote_id = ?

            AND utilisateur_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $vote_id,
        $_SESSION["id"]
    ]);

    if ($stmt->rowCount() > 0) {

        $erreurs[] = "Vous avez déjà voté pour cette activité.";
    } else {

        $sql = "INSERT INTO communaute_vote_choix
                (vote_id, utilisateur_id)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $vote_id,
            $_SESSION["id"]
        ]);

        $_SESSION["succes"] = "Votre vote a été enregistré.";

        header("Location: communaute.php?id=" . $id);
        exit;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["envoyer_message"])) {


    $message = trim($_POST["message"] ?? "");


    if ($message == "") {

        $erreurs[] = "Le message ne peut pas être vide.";
    } else {


        $sql = "INSERT INTO communaute_message
                (communaute_id, utilisateur_id, message)
                VALUES (?, ?, ?)";


        $stmt = $pdo->prepare($sql);


        $stmt->execute([

            $id,
            $_SESSION["id"],
            $message

        ]);


        header("Location: communaute.php?id=" . $id);
        exit;
    }
}
$sql = "SELECT

            communaute_message.*,

            utilisateur.nom,

            utilisateur.prenom


        FROM communaute_message


        INNER JOIN utilisateur

        ON communaute_message.utilisateur_id = utilisateur.id


        WHERE communaute_id = ?


        ORDER BY date_creation ASC";


$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);


$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["supprimer_message"])) {

    $message_id = (int) $_POST["message_id"];

    $sql = "DELETE FROM communaute_message
            WHERE id = ?
            AND communaute_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $message_id,
        $id
    ]);

    $_SESSION["succes"] = "Le message a été supprimé.";

    header("Location: communaute.php?id=" . $id);
    exit;
}
if (
    $_SERVER["REQUEST_METHOD"] == "POST"
    && isset($_POST["retirer_membre"])
) {

    $utilisateur = (int)$_POST["utilisateur_id"];

    $sql = "DELETE FROM communaute_membre

          WHERE communaute_id=?

          AND utilisateur_id=?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $id,
        $utilisateur
    ]);

    $_SESSION["succes"] = "Le membre a été retiré.";

    header("Location: communaute.php?id=" . $id);

    exit;
}
if (
    $_SERVER["REQUEST_METHOD"] == "POST"
    && isset($_POST["quitter_communaute"])
) {

    $sql = "DELETE FROM communaute_membre

WHERE communaute_id=?

AND utilisateur_id=?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $id,
        $_SESSION["id"]
    ]);

    header("Location: communautes.php");

    exit;
}
if (
    $_SERVER["REQUEST_METHOD"] == "POST"
    && isset($_POST["supprimer_communaute"])
) {

    $sql = "DELETE FROM communaute

WHERE id=?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$id]);

    $_SESSION["succes"] = "La communauté a été supprimée.";

    header("Location: communautes.php");

    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Attractionns</title>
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
        <a href="communautes.php" class="btn btn-secondary mb-4">
            ← Retour aux Communautés
        </a>
        <div class="text-center mb-5">

            <h1 class="fw-bold">
                🌍 Nos communautés
            </h1>

            <p class="text-muted fs-5">
                Rejoignez des visiteurs qui partagent vos passions,
                organisez des sorties, participez à des votes
                et partagez vos aventures à WonderLand.
            </p>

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

        <?php if (isset($_SESSION["succes"])): ?>

            <div class="alert alert-success">

                <?= htmlspecialchars($_SESSION["succes"]) ?>

            </div>

            <?php unset($_SESSION["succes"]); ?>

        <?php endif; ?>
        <?php if ($_SESSION["id"] != $communaute["createur_id"]): ?>

            <form method="POST">

                <button
                    class="btn btn-warning"
                    name="quitter_communaute">

                    Quitter la communauté

                </button>

            </form>

        <?php endif; ?>
        <br>
        <?php if ($_SESSION["id"] == $communaute["createur_id"]): ?>

            <form method="POST"
                onsubmit="return confirm('Supprimer définitivement cette communauté ?');">

                <button
                    class="btn btn-danger"
                    name="supprimer_communaute">

                    Supprimer la communauté

                </button>

            </form>

        <?php endif; ?>
        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <h1>

                    🌍 <?= htmlspecialchars($communaute["nom_communaute"]) ?>

                </h1>

                <p class="text-muted">

                    Créée par

                    <strong>

                        <?= htmlspecialchars($communaute["prenom_utilisateur"] . " " . $communaute["nom_utilisateur"]) ?>

                    </strong>

                </p>

                <p>

                    <?= nl2br(htmlspecialchars($communaute["description"])) ?>

                </p>

            </div>

        </div>
        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <h3>

                    👥 Membres

                </h3>

                <ul class="list-group">

                    <?php foreach ($membres as $membre): ?>

                        <li class="list-group-item d-flex justify-content-between align-items-center">

                            <div>

                                👤 <?= htmlspecialchars($membre["prenom"] . " " . $membre["nom"]) ?>

                            </div>

                            <?php

                            if (
                                $_SESSION["id"] == $communaute["createur_id"]
                                &&
                                $membre["id"] != $communaute["createur_id"]
                            ):

                            ?>

                                <form method="POST">

                                    <input
                                        type="hidden"
                                        name="utilisateur_id"
                                        value="<?= $membre["id"] ?>">

                                    <button
                                        class="btn btn-danger btn-sm"
                                        name="retirer_membre">

                                        Retirer

                                    </button>

                                </form>

                            <?php endif; ?>

                        </li>
                    <?php endforeach; ?>

                </ul>

            </div>

        </div>
        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <h3>

                        🎢 Sorties

                    </h3>

                    <button
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalSortie">

                        Nouvelle sortie

                    </button>

                </div>

                <hr>
                <?php if (empty($sorties)): ?>

                    <div class="alert alert-info">

                        Aucune sortie prévue.

                    </div>

                <?php endif; ?>
                <?php foreach ($sorties as $sortie): ?>
                    <?php
                    $sql = "SELECT COUNT(*) AS nb

        FROM communaute_sortie_inscrit

        WHERE sortie_id = ?";

                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([$sortie["id"]]);

                    $nb = $stmt->fetch(PDO::FETCH_ASSOC);
                    $sql = "SELECT id
            FROM communaute_sortie_inscrit
            WHERE sortie_id = ?
            AND utilisateur_id = ?";

                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        $sortie["id"],
                        $_SESSION["id"]
                    ]);

                    $estInscrit = $stmt->rowCount() > 0;
                    $sql = "SELECT
            utilisateur.nom,
            utilisateur.prenom

        FROM communaute_sortie_inscrit

        INNER JOIN utilisateur
            ON communaute_sortie_inscrit.utilisateur_id = utilisateur.id

        WHERE sortie_id = ?

        ORDER BY utilisateur.prenom";

                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([$sortie["id"]]);

                    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC); ?>

                    <div class="border rounded p-3 mb-3">

                        <h5>

                            <?= htmlspecialchars($sortie["titre"]) ?>

                        </h5>

                        <p>📅<?= date("d/m/Y", strtotime($sortie["date_sortie"])) ?></p>

                        <?php if (!empty($sortie["attraction_nom"])): ?>

                            <p>🎠<?= htmlspecialchars($sortie["attraction_nom"]) ?></p>

                        <?php endif; ?>
                        <p>

                            👥

                            <?= $nb["nb"] ?>

                            /

                            <?= $sortie["nb_places_max"] ?>

                            participants

                        </p>
                        <h6 class="mt-3">

                            👥 Participants

                        </h6>

                        <?php if (empty($participants)): ?>

                            <p class="text-muted">

                                Aucun participant pour le moment.

                            </p>

                        <?php else: ?>

                            <ul class="list-group mb-3">

                                <?php foreach ($participants as $participant): ?>

                                    <li class="list-group-item">

                                        👤
                                        <?= htmlspecialchars($participant["prenom"] . " " . $participant["nom"]) ?>

                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        <?php endif; ?>

                        <?php if ($estInscrit): ?>

                            <button
                                class="btn btn-secondary"
                                disabled>

                                ✅ Inscrit

                            </button>

                        <?php elseif ($nb["nb"] >= $sortie["nb_places_max"]): ?>

                            <button
                                class="btn btn-danger"
                                disabled>

                                🔒 Complet

                            </button>

                        <?php else: ?>

                            <form method="POST">

                                <input
                                    type="hidden"
                                    name="sortie_id"
                                    value="<?= $sortie["id"] ?>">

                                <button
                                    class="btn btn-success"
                                    name="inscription_sortie">

                                    S'inscrire

                                </button>

                            </form>

                        <?php endif; ?>
                    </div>

                <?php endforeach; ?>

            </div>

        </div>
        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <h3>

                        🗳️ Votes

                    </h3>

                    <button
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalVote">

                        Nouveau vote

                    </button>

                </div>

                <hr>

                <?php if (empty($votes)): ?>

                    <div class="alert alert-info">

                        Aucun vote pour le moment.

                    </div>

                <?php endif; ?>

                <?php foreach ($votes as $vote):
                    $sql = "SELECT id
        FROM communaute_vote_choix
        WHERE vote_id = ?
        AND utilisateur_id = ?";

                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        $vote["id"],
                        $_SESSION["id"]
                    ]);

                    $aVote = $stmt->rowCount() > 0;
                ?>


                    <div class="border rounded p-3 mb-3">

                        <h5>

                            <?= htmlspecialchars($vote["titre"]) ?>

                        </h5>

                        <p>

                            🎯
                            <?= htmlspecialchars($vote["activite_proposee"]) ?>

                        </p>

                        <p>

                            👍
                            <?= $vote["nb_votes"] ?>

                            vote(s)

                        </p>

                        <?php if ($aVote): ?>

                            <button
                                class="btn btn-secondary"
                                disabled>

                                ✅ Vous avez voté

                            </button>

                        <?php else: ?>

                            <form method="POST">

                                <input
                                    type="hidden"
                                    name="vote_id"
                                    value="<?= $vote["id"] ?>">

                                <button
                                    class="btn btn-success"
                                    name="voter">

                                    👍 Voter

                                </button>

                            </form>

                        <?php endif; ?>
                    </div>

                <?php endforeach; ?>

            </div>

        </div>
        <div class="card shadow-sm mb-4">

            <div class="card-body">


                <h3>
                    💬 Discussion
                </h3>


                <hr>


                <div style="max-height:400px; overflow-y:auto;">


                    <?php if (empty($messages)): ?>


                        <p class="text-muted">

                            Aucun message pour le moment.

                        </p>


                    <?php endif; ?>


                    <?php foreach ($messages as $msg): ?>


                        <div class="border rounded p-2 mb-2">


                            <strong>

                                <?= htmlspecialchars($msg["prenom"] . " " . $msg["nom"]) ?>

                            </strong>


                            <br>


                            <?= nl2br(htmlspecialchars($msg["message"])) ?>


                            <div class="text-muted small">

                                <?= date("d/m/Y H:i", strtotime($msg["date_envoi"])) ?>

                            </div>
                            <?php if ($_SESSION["id"] == $communaute["createur_id"]): ?>

                                <form method="POST"
                                    onsubmit="return confirm('Supprimer ce message ?');">

                                    <input
                                        type="hidden"
                                        name="message_id"
                                        value="<?= $msg["id"] ?>">

                                    <button
                                        class="btn btn-sm btn-danger mt-2"
                                        name="supprimer_message">

                                        🗑️ Supprimer

                                    </button>

                                </form>

                            <?php endif; ?>


                        </div>


                    <?php endforeach; ?>


                </div>



                <form method="POST" class="mt-3">


                    <textarea
                        class="form-control"
                        name="message"
                        placeholder="Écrire un message..."
                        required></textarea>


                    <button
                        class="btn btn-primary mt-2"
                        name="envoyer_message">

                        Envoyer

                    </button>


                </form>


            </div>

        </div>

        <div class="modal fade" id="modalSortie">

            <div class="modal-dialog">

                <div class="modal-content">

                    <form method="POST">

                        <div class="modal-header">

                            <h5 class="modal-title">

                                🎢 Nouvelle sortie

                            </h5>

                            <button
                                class="btn-close"
                                data-bs-dismiss="modal"
                                type="button">
                            </button>

                        </div>

                        <div class="modal-body">

                            <div class="mb-3">

                                <label class="form-label">

                                    Titre

                                </label>

                                <input
                                    class="form-control"
                                    name="titre"
                                    value="<?= htmlspecialchars($_POST["titre"] ?? "") ?>">

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Date

                                </label>

                                <input
                                    type="date"
                                    class="form-control"
                                    name="date_sortie"
                                    value="<?= htmlspecialchars($_POST["date_sortie"] ?? "") ?>">

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Attraction

                                </label>

                                <select
                                    class="form-select"
                                    name="attraction_id">

                                    <option value="">

                                        Aucune

                                    </option>

                                    <?php foreach ($attractions as $attraction): ?>

                                        <option
                                            value="<?= $attraction["id"] ?>">

                                            <?= htmlspecialchars($attraction["nom"]) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Nombre de places

                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    name="nb_places"
                                    min="1"
                                    value="5">

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button
                                class="btn btn-secondary"
                                type="button"
                                data-bs-dismiss="modal">

                                Annuler

                            </button>

                            <button
                                class="btn btn-primary"
                                name="creer_sortie">

                                Créer

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
        <div class="modal fade" id="modalVote">

            <div class="modal-dialog">

                <div class="modal-content">

                    <form method="POST">

                        <div class="modal-header">

                            <h5 class="modal-title">

                                🗳️ Nouveau vote

                            </h5>

                            <button
                                class="btn-close"
                                data-bs-dismiss="modal">

                            </button>

                        </div>

                        <div class="modal-body">

                            <div class="mb-3">

                                <label class="form-label">

                                    Titre

                                </label>

                                <input
                                    type="text"
                                    name="titre_vote"
                                    class="form-control">

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Activité proposée

                                </label>

                                <input
                                    type="text"
                                    name="activite"
                                    class="form-control">

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">

                                Annuler

                            </button>

                            <button
                                class="btn btn-primary"
                                name="creer_vote">

                                Publier

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </main>
</body>

</html>