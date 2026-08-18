<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require "db.php";

if (!isset($_SESSION["id"]) || $_SESSION["role"] != "admin") {

    header("Location: connexion.php");
    exit;
}
$communautes = $pdo->query(
    "SELECT 
        c.id,
        c.nom,
        c.description,
        c.date_creation,
        u.nom AS nom_createur,
        u.prenom AS prenom_createur
    FROM communaute c
    JOIN utilisateur u 
    ON c.createur_id = u.id
    ORDER BY c.date_creation DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Communautés </title>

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

            <div class="card shadow">

                <div class="card-header bg-dark text-white">

                    <i class="fa-solid fa-users"></i>

                    Gestion des communautés

                </div>


                <div class="card-body">


                    <?php foreach ($communautes as $communaute): ?>


                        <div class="card mb-4 shadow-sm">


                            <div class="card-header">


                                <h5 class="mb-0">

                                    <i class="fa-solid fa-people-group"></i>

                                    <?= htmlspecialchars($communaute["nom"]) ?>

                                </h5>


                            </div>


                            <div class="card-body">


                                <p>

                                    <?= htmlspecialchars($communaute["description"]) ?>

                                </p>


                                <p>

                                    <strong>Créateur :</strong>

                                    <?= htmlspecialchars($communaute["prenom_createur"]) ?>

                                    <?= htmlspecialchars($communaute["nom_createur"]) ?>

                                </p>


                                <p>

                                    <strong>Date de création :</strong>

                                    <?= date(
                                        "d/m/Y",
                                        strtotime($communaute["date_creation"])
                                    ) ?>

                                </p>



                                <hr>


                                <h6>

                                    <i class="fa-solid fa-users"></i>

                                    Membres

                                </h6>


                                <?php

                                $stmt = $pdo->prepare(
                                    "SELECT u.prenom, u.nom
                     FROM communaute_membre cm
                     JOIN utilisateur u
                     ON cm.utilisateur_id = u.id
                     WHERE cm.communaute_id = ?"
                                );


                                $stmt->execute([$communaute["id"]]);


                                $membres = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                ?>


                                <?php if (!empty($membres)): ?>


                                    <ul>

                                        <?php foreach ($membres as $membre): ?>

                                            <li>

                                                <?= htmlspecialchars($membre["prenom"]) ?>

                                                <?= htmlspecialchars($membre["nom"]) ?>

                                            </li>


                                        <?php endforeach; ?>

                                    </ul>


                                <?php else: ?>


                                    <p>

                                        Aucun membre.

                                    </p>


                                <?php endif; ?>



                                <hr>


                                <h6>

                                    <i class="fa-solid fa-calendar-days"></i>

                                    Sorties

                                </h6>



                                <?php

                                $stmt = $pdo->prepare(
                                    "SELECT 
                        titre,
                        date_sortie,
                        nb_places_max
                     FROM communaute_sortie
                     WHERE communaute_id = ?"
                                );


                                $stmt->execute([$communaute["id"]]);


                                $sorties = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                ?>



                                <?php if (!empty($sorties)): ?>


                                    <ul>


                                        <?php foreach ($sorties as $sortie): ?>


                                            <li>

                                                <?= htmlspecialchars($sortie["titre"]) ?>

                                                -

                                                <?= date(
                                                    "d/m/Y",
                                                    strtotime($sortie["date_sortie"])
                                                ) ?>

                                                |

                                                Places :
                                                <?= $sortie["nb_places_max"] ?>


                                            </li>


                                        <?php endforeach; ?>


                                    </ul>


                                <?php else: ?>


                                    <p>

                                        Aucune sortie organisée.

                                    </p>


                                <?php endif; ?>



                                <hr>


                                <h6>

                                    <i class="fa-solid fa-square-poll-vertical"></i>

                                    Votes

                                </h6>


                                <?php

                                $stmt = $pdo->prepare(
                                    "SELECT activite_proposee
                     FROM communaute_vote
                     WHERE communaute_id = ?"
                                );


                                $stmt->execute([$communaute["id"]]);


                                $votes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                ?>


                                <?php if (!empty($votes)): ?>


                                    <ul>

                                        <?php foreach ($votes as $vote): ?>

                                            <li>

                                                <?= htmlspecialchars($vote["activite_proposee"]) ?>

                                            </li>


                                        <?php endforeach; ?>


                                    </ul>


                                <?php else: ?>


                                    <p>

                                        Aucun vote.

                                    </p>


                                <?php endif; ?>


                            </div>


                        </div>


                    <?php endforeach; ?>


                </div>

            </div>


        </main>
    </div>
</body>

</html>