<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'db.php';
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: connexion.php");
    exit;
}
if (isset($_GET['action']) && isset($_GET['id'])) {

    $id = (int)$_GET['id'];

    if ($_GET['action'] == "valider") {

        $sql = "UPDATE avis
              SET statut_moderation='valide'
              WHERE id=?";
    } else {

        $sql = "UPDATE avis
              SET statut_moderation='refuse'
              WHERE id=?";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: gestion_avis.php");
    exit();
}
$sql = "SELECT

avis.*,

utilisateur.nom,

utilisateur.prenom,

attraction.nom AS attraction

FROM avis

INNER JOIN utilisateur
ON utilisateur.id=avis.utilisateur_id

INNER JOIN attraction
ON attraction.id=avis.attraction_id

WHERE avis.statut_moderation='en_attente'

ORDER BY avis.date_creation DESC";

$stmt = $pdo->query($sql);

$avis = $stmt->fetchAll(PDO::FETCH_ASSOC);
$sqli = "SELECT

avis.*,

utilisateur.nom,

utilisateur.prenom,

attraction.nom AS attraction

FROM avis

INNER JOIN utilisateur
ON utilisateur.id=avis.utilisateur_id

INNER JOIN attraction
ON attraction.id=avis.attraction_id

ORDER BY avis.date_creation DESC";

$req = $pdo->query($sqli);

$aviss = $req->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des avis </title>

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
            <h1 class="mb-4">

                Gestion des avis

            </h1>

            <?php if (count($avis) == 0): ?>

                <div class="alert alert-success">

                    Aucun avis en attente de validation.

                </div>

            <?php else: ?>

                <table class="table table-hover table-bordered align-middle shadow">

                    <thead class="table-dark">

                        <tr>

                            <th>Utilisateur</th>

                            <th>Attraction</th>

                            <th>Note</th>

                            <th>Avis</th>

                            <th>Date</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($avis as $a): ?>

                            <tr>

                                <td>

                                    <?= htmlspecialchars($a['prenom'] . " " . $a['nom']); ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars($a['attraction']); ?>

                                </td>

                                <td>

                                    <?php

                                    for ($i = 1; $i <= 5; $i++) {

                                        if ($i <= $a['note']) {

                                            echo "<span style='color:gold;font-size:20px;'>★</span>";
                                        } else {

                                            echo "<span style='color:#ccc;font-size:20px;'>★</span>";
                                        }
                                    }

                                    ?>

                                </td>

                                <td style="max-width:300px;">

                                    <?= nl2br(htmlspecialchars($a['message'])); ?>

                                </td>

                                <td>

                                    <?= date('d/m/Y', strtotime($a['date_creation'])); ?>

                                </td>

                                <td>

                                    <a
                                        class="btn btn-success btn-sm"

                                        href="gestion_avis.php?action=valider&id=<?= $a['id']; ?>">

                                        <i class="fa-solid fa-check"></i>

                                        Valider

                                    </a>

                                    <br><br>

                                    <a
                                        class="btn btn-danger btn-sm"

                                        href="gestion_avis.php?action=refuser&id=<?= $a['id']; ?>">

                                        <i class="fa-solid fa-xmark"></i>

                                        Refuser

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>
            <br><br>
            <h1 class="mb-4">

                Historique des avis

            </h1>
            <table class="table table-hover table-bordered align-middle shadow">

                <thead class="table-dark">

                    <tr>

                        <th>Utilisateur</th>

                        <th>Attraction</th>

                        <th>Note</th>

                        <th>Avis</th>

                        <th>Date</th>

                        <th>Statut</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($aviss as $a): ?>

                        <tr>

                            <td>

                                <?= htmlspecialchars($a['prenom'] . " " . $a['nom']); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars($a['attraction']); ?>

                            </td>

                            <td>

                                <?php

                                for ($i = 1; $i <= 5; $i++) {

                                    if ($i <= $a['note']) {

                                        echo "<span style='color:gold;font-size:20px;'>★</span>";
                                    } else {

                                        echo "<span style='color:#ccc;font-size:20px;'>★</span>";
                                    }
                                }

                                ?>

                            </td>

                            <td style="max-width:300px;">

                                <?= nl2br(htmlspecialchars($a['message'])); ?>

                            </td>

                            <td>

                                <?= date('d/m/Y', strtotime($a['date_creation'])); ?>

                            </td>
                            <td>
                                <?php
                                if ($a['statut_moderation'] == "en_attente") {
                                    echo '<span class="badge bg-warning">En attente</span>';
                                } elseif ($a['statut_moderation'] == "valide") {
                                    echo '<span class="badge bg-success">Validé</span>';
                                } else {
                                    echo '<span class="badge bg-danger">Refusé</span>';
                                }
                                ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </main>
    </div>
</body>

</html>