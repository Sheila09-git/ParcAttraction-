<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require "db.php";

if (!isset($_SESSION["id"]) || $_SESSION["role"] != "admin") {

    header("Location: connexion.php");
    exit;
}
$sql = "SELECT reservation.*,
               utilisateur.nom,
               utilisateur.prenom,
               attraction.nom AS attraction
        FROM reservation
        INNER JOIN utilisateur
            ON reservation.utilisateur_id = utilisateur.id
        INNER JOIN attraction
            ON reservation.attraction_id = attraction.id
        ORDER BY reservation.date_reservation DESC";

$stmt = $pdo->query($sql);

$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">Gestion des réservations</h1>
            </div>
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th>Client</th>
                                    <th>Attraction</th>
                                    <th>Date</th>
                                    <th>Personnes</th>
                                    <th>Statut</th>
                                    <th>Validation visiteur</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($reservations as $reservation): ?>

                                    <tr>

                                        <td>
                                            <?= htmlspecialchars($reservation["prenom"] . " " . $reservation["nom"]) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($reservation["attraction"]) ?>
                                        </td>

                                        <td>
                                            <?= date("d/m/Y", strtotime($reservation["date_reservation"])) ?>
                                        </td>

                                        <td>
                                            <?= $reservation["nombre_personnes"] ?>
                                        </td>

                                        <td>

                                            <?php if ($reservation["statut"] == "confirmee"): ?>

                                                <span class="badge bg-success">

                                                    Confirmée

                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-warning text-dark">

                                                    En attente

                                                </span>

                                            <?php endif; ?>

                                        </td>
                                        <td>

                                            <?php if ($reservation["signature_confirmee"] == 1): ?>

                                                <span class="badge bg-success">
                                                    Signée
                                                </span>

                                                <br>

                                                <a
                                                    href="uploads/signatures/<?= $reservation['signature']; ?>"
                                                    target="_blank"
                                                    class="btn btn-sm btn-primary mt-2">

                                                    Voir

                                                </a>


                                            <?php else: ?>

                                                <span class="badge bg-danger">
                                                    Non signée
                                                </span>

                                            <?php endif; ?>


                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>
        </main>
    </div>
</body>

</html>