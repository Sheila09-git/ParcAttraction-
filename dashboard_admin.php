<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require "fonctions.php";

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: connexion.php");
    exit;
}

include "db.php";
$meilleure_attraction = getMeilleureAttractionMois($pdo);
$affluences = getAffluenceAttractions($pdo);
$attractionQuery = $pdo->query("SELECT COUNT(*) AS total_attraction FROM attraction ");
$totalattraction = $attractionQuery->fetch()['total_attraction'];
$utilisateurQuery = $pdo->query("SELECT COUNT(*) AS total_utilisateur FROM utilisateur ");
$totalutilisateur = $utilisateurQuery->fetch()['total_utilisateur'];
$reservationQuery = $pdo->query("SELECT COUNT(*) AS total_reservation FROM  reservation");
$totalreservation = $reservationQuery->fetch()['total_reservation'];
$avisQuery = $pdo->query("SELECT COUNT(*) AS total_avis FROM avis ");
$totalavis = $avisQuery->fetch()['total_avis'];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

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
                    <a class="nav-link active" aria-current="page" href="dashboard_admin.php">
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

            <h1>Bienvenue <?= $_SESSION['nom']; ?> </h1>

            <p>Voici votre tableau de bord.</p>
            <div class="card shadow mb-4">

                <div class="card-header bg-dark text-white">

                    <i class="fa-solid fa-trophy"></i>

                    Meilleure attraction du mois

                </div>


                <div class="card-body">


                    <?php if ($meilleure_attraction): ?>


                        <h3>

                            🏆 <?= htmlspecialchars($meilleure_attraction["nom"]) ?>

                        </h3>


                        <p>

                            <?= htmlspecialchars($meilleure_attraction["description"]) ?>

                        </p>


                        <p>

                            <strong>

                                Réservations ce mois :

                            </strong>

                            <?= $meilleure_attraction["total_reservations"] ?>

                        </p>


                    <?php else: ?>


                        <p>

                            Aucune réservation ce mois.

                        </p>


                    <?php endif; ?>


                </div>

            </div>
            <div class="card shadow mb-4">


                <div class="card-header bg-dark text-white">

                    <i class="fa-solid fa-chart-column"></i>

                    Pics d'affluence par attraction

                </div>



                <div class="card-body">


                    <?php foreach ($affluences as $affluence): ?>


                        <div class="mb-3">


                            <strong>

                                <?= htmlspecialchars($affluence["nom"]) ?>

                                -

                                <?= htmlspecialchars($affluence["jour"]) ?>

                            </strong>



                            <div class="progress">


                                <div
                                    class="progress-bar bg-success"
                                    style="width: <?= $affluence["total"] * 5 ?>%">

                                    <?= $affluence["total"] ?>

                                    réservations

                                </div>


                            </div>


                        </div>


                    <?php endforeach; ?>


                </div>


            </div>
            <div class="row mt-5">

                <div class="col-md-3">

                    <div class="stat-card">

                        <i class="fa-solid fa-ticket fa-2x"></i>

                        <h2><?= $totalattraction ?></h2>

                        <p>Attractions</p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="stat-card">

                        <i class="fa-solid fa-calendar fa-2x"></i>

                        <h2><?= $totalreservation ?></h2>

                        <p>Réservations</p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="stat-card">

                        <i class="fa-solid fa-users fa-2x"></i>

                        <h2><?= $totalutilisateur ?></h2>

                        <p>Utilisateurs</p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="stat-card">

                        <i class="fa-solid fa-star fa-2x"></i>

                        <h2><?= $totalavis ?></h2>

                        <p>Avis</p>

                    </div>

                </div>

            </div>


    </div>
    </main>
    </div>
</body>

</html>