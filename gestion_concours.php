<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require "db.php";


if (!isset($_SESSION["id"]) || $_SESSION["role"] != "admin") {

    header("Location: connexion.php");
    exit;
}

$sql = "UPDATE concours
        SET statut = CASE

            WHEN CURDATE() < date_debut
                THEN 'a_venir'

            WHEN CURDATE() BETWEEN date_debut AND date_fin
                THEN 'en_cours'

            WHEN CURDATE() > date_fin
                THEN 'termine'

        END";

$pdo->query($sql);
$sql = "SELECT *
FROM concours
ORDER BY date_debut DESC
";


$stmt = $pdo->query($sql);

$concours = $stmt->fetchAll(PDO::FETCH_ASSOC);
$concours_selectionne = null;
$photos = [];


if (isset($_GET["concours"])) {

    $id_concours = $_GET["concours"];


    $sql = "
    SELECT *
    FROM concours
    WHERE id = ?
    ";


    $stmt = $pdo->prepare($sql);

    $stmt->execute([$id_concours]);

    $concours_selectionne = $stmt->fetch(PDO::FETCH_ASSOC);



    $sql = "SELECT 
        cp.*,
        u.nom,
        u.prenom

    FROM concours_photo cp

    JOIN utilisateur u
    ON cp.utilisateur_id = u.id

    WHERE cp.concours_id = ?

    ORDER BY cp.nb_votes DESC
    ";


    $stmt = $pdo->prepare($sql);

    $stmt->execute([$id_concours]);

    $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Concours Photo </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style_admin.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <div class="dashboard">

        <aside class="sidebar">

            <h2><i class="fa-solid fa-wand-magic-sparkles"></i> WonderLand</h2>

            <ul>

                <li>
                    <a class="nav-link active" href="dashboard_admin.php">
                        <i class="fa-solid fa-chart-line"></i>
                        Tableau de bord
                    </a>
                </li>

                <li class="menu-title">
                    GESTION DU PARC
                </li>

                <li>
                    <a href="crudattractions.php">
                        <i class="fa-solid fa-ticket"></i>
                        Attractions
                    </a>
                </li>

                <li>
                    <a href="reservations_admin.php">
                        <i class="fa-solid fa-calendar-check"></i>
                        Réservations
                    </a>
                </li>
                <li>
                    <a href="offres.php">
                        <i class="fa-solid fa-ticket"></i>
                        Offres
                    </a>
                </li>
                <li>
                    <a href="gestion_avis.php">
                        <i class="fa-solid fa-star"></i>
                        Avis
                    </a>
                </li>

                <li class="menu-title">
                    UTILISATEURS
                </li>

                <li>
                    <a href="utilisateurs.php">
                        <i class="fa-solid fa-users"></i>
                        Tous les utilisateurs
                    </a>
                </li>
                <li>
                    <a href="gestion_forum.php">
                        <i class="fa-solid fa-users"></i>
                        Forums
                    </a>
                </li>
                <li>
                    <a href="gestion_communautes.php">
                        <i class="fa-solid fa-users"></i>
                        Communautés
                    </a>
                </li>

                <li class="menu-title">
                    COMPTE
                </li>

                <li>
                    <a href="deconnexion.php">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Déconnexion
                    </a>
                </li>

            </ul>

        </aside>
        <main class="content">
            <div class="mb-4">

                <ul class="nav nav-tabs">

                    <li class="nav-item">

                        <a class="nav-link active"
                            href="utilisateurs.php">

                            <i class="fa-solid fa-users"></i>

                            Liste des utilisateurs

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                            href="newsletter_admin.php">

                            <i class="fa-solid fa-envelope"></i>

                            Newsletter

                        </a>

                    </li>
                    <li class="nav-item">

                        <a class="nav-link"
                            href="gestion_concours.php">

                            <i class="fa-solid fa-camera"></i>

                            Concours

                        </a>

                    </li>

                </ul>
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <?php if (isset($_SESSION["succes"])): ?>

                        <div class="alert alert-success">

                            <?= $_SESSION["succes"] ?>

                        </div>

                        <?php unset($_SESSION["succes"]); ?>

                    <?php endif; ?>


                    <?php if (isset($_SESSION["erreur"])): ?>

                        <div class="alert alert-danger">

                            <?= $_SESSION["erreur"] ?>

                        </div>

                        <?php unset($_SESSION["erreur"]); ?>

                    <?php endif; ?>
                    <h2>

                        📸 Gestion des concours photos

                    </h2>


                    <button
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalConcours">

                        <i class="fa-solid fa-plus"></i>

                        Nouveau concours

                    </button>
                </div>
                <div class="card shadow">


                    <div class="card-header bg-dark text-white">

                        Liste des concours

                    </div>


                    <div class="card-body">


                        <table class="table table-hover">


                            <thead>

                                <tr>

                                    <th>Titre</th>

                                    <th>Date début</th>

                                    <th>Date fin</th>

                                    <th>Statut</th>

                                    <th>Actions</th>

                                </tr>

                            </thead>



                            <tbody>


                                <?php foreach ($concours as $c): ?>


                                    <tr>


                                        <td>

                                            <?= htmlspecialchars($c["titre"]) ?>

                                        </td>


                                        <td>

                                            <?= date("d/m/Y", strtotime($c["date_debut"])) ?>

                                        </td>


                                        <td>

                                            <?= date("d/m/Y", strtotime($c["date_fin"])) ?>

                                        </td>


                                        <td>

                                            <?= htmlspecialchars($c["statut"]) ?>

                                        </td>


                                        <td>


                                            <a href="gestion_concours.php?concours=<?= $c["id"] ?>"
                                                class="btn btn-info btn-sm">

                                                <i class="fa-solid fa-images"></i>

                                                Voir les photos

                                            </a>

                                        </td>


                                    </tr>


                                <?php endforeach; ?>


                            </tbody>


                        </table>


                    </div>


                </div>
                <?php if ($concours_selectionne): ?>


                    <div class="card shadow mt-4">


                        <div class="card-header bg-primary text-white">


                            Photos du concours :

                            <?= htmlspecialchars($concours_selectionne["titre"]) ?>


                        </div>



                        <div class="card-body">


                            <div class="row">


                                <?php foreach ($photos as $photo): ?>


                                    <div class="col-md-4 mb-4">


                                        <div class="card">


                                            <img
                                                src="uploads/concours/<?= htmlspecialchars($photo["url_image"]) ?>"
                                                class="card-img-top"
                                                style="height:250px;object-fit:cover;">



                                            <div class="card-body">


                                                <h5>

                                                    <?= htmlspecialchars($photo["prenom"]) ?>

                                                    <?= htmlspecialchars($photo["nom"]) ?>

                                                </h5>



                                                <p>

                                                    ❤️ <?= $photo["nb_votes"] ?> votes

                                                </p>



                                                <?php if ($photo["gagnant"] == 1): ?>


                                                    <span class="badge bg-success">

                                                        🏆 Gagnant

                                                    </span>


                                                <?php else: ?>


                                                    <a href="choisir_gagnant.php?id=<?= $photo["id"] ?>"
                                                        class="btn btn-warning btn-sm">


                                                        🏆 Choisir gagnant


                                                    </a>


                                                <?php endif; ?>


                                            </div>


                                        </div>


                                    </div>


                                <?php endforeach; ?>


                            </div>


                        </div>


                    </div>


                <?php endif; ?>

            </div>

    </div>
    </main>
    </div>
    <div class="modal fade" id="modalConcours">

        <div class="modal-dialog">

            <div class="modal-content">


                <form action="ajouter_concours.php" method="POST">


                    <div class="modal-header">

                        <h5 class="modal-title">

                            Créer un concours photo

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

                                Titre

                            </label>

                            <input
                                type="text"
                                name="titre"
                                class="form-control"
                                required>

                        </div>



                        <div class="mb-3">

                            <label class="form-label">

                                Date début

                            </label>


                            <input
                                type="date"
                                name="date_debut"
                                class="form-control"
                                required>


                        </div>



                        <div class="mb-3">

                            <label class="form-label">

                                Date fin

                            </label>


                            <input
                                type="date"
                                name="date_fin"
                                class="form-control"
                                required>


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
                            class="btn btn-success">

                            Créer

                        </button>


                    </div>


                </form>


            </div>

        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>