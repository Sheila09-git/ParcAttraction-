<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require "db.php";


if (!isset($_SESSION["id"]) || $_SESSION["role"] != "admin") {

    header("Location: connexion.php");
    exit;
}

$sql = "SELECT 
    na.email,
    na.date_inscription,
    u.prenom,
    u.nom
FROM newsletter_abonne na
LEFT JOIN utilisateur u
ON na.utilisateur_id = u.id
ORDER BY na.date_inscription DESC
";


$stmt = $pdo->query($sql);

$abonnes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = "";
$type_message = "";


if (isset($_GET["success"])) {

    $type_message = "success";

    if ($_GET["success"] == "envoye") {

        $message = "La newsletter a été envoyée avec succès.";
    }
}


if (isset($_GET["erreur"])) {

    $type_message = "danger";

    if ($_GET["erreur"] == "champs") {

        $message = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Utilisateur </title>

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

                        <a class="nav-link"
                            href="utilisateurs.php">

                            <i class="fa-solid fa-users"></i>

                            Liste des utilisateurs

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link active"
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

            </div>
            <?php if (!empty($message)): ?>

                <div class="alert alert-<?= $type_message ?> alert-dismissible fade show">

                    <?= htmlspecialchars($message) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>


                </div>

            <?php endif; ?>
            <div class="card shadow">


                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

                    <div>

                        <i class="fa-solid fa-envelope"></i>

                        Abonnés Newsletter

                    </div>


                    <button
                        class="btn btn-success btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalNewsletter">

                        <i class="fa-solid fa-paper-plane"></i>

                        Envoyer une newsletter

                    </button>


                </div>


                <div class="card-body">


                    <table class="table table-hover">


                        <thead>

                            <tr>

                                <th>Email</th>

                                <th>Utilisateur</th>

                                <th>Date inscription</th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach ($abonnes as $abonne): ?>


                                <tr>


                                    <td>

                                        <?= htmlspecialchars($abonne["email"]) ?>

                                    </td>



                                    <td>

                                        <?php if ($abonne["prenom"]): ?>

                                            <?= htmlspecialchars($abonne["prenom"]) ?>

                                            <?= htmlspecialchars($abonne["nom"]) ?>


                                        <?php else: ?>

                                            Visiteur

                                        <?php endif; ?>


                                    </td>



                                    <td>

                                        <?= date(
                                            "d/m/Y",
                                            strtotime($abonne["date_inscription"])
                                        ) ?>


                                    </td>


                                </tr>



                            <?php endforeach; ?>


                        </tbody>


                    </table>


                </div>


            </div>
            <div class="modal fade" id="modalNewsletter">

                <div class="modal-dialog modal-lg">

                    <div class="modal-content">


                        <form action="envoyer_newsletter.php" method="POST">


                            <div class="modal-header">

                                <h5 class="modal-title">

                                    Envoyer une newsletter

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

                                        Objet

                                    </label>


                                    <input
                                        type="text"
                                        name="objet"
                                        class="form-control"
                                        required>


                                </div>



                                <div class="mb-3">


                                    <label class="form-label">

                                        Message

                                    </label>


                                    <textarea
                                        name="message"
                                        class="form-control"
                                        rows="8"
                                        required></textarea>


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
                                    class="btn btn-success">

                                    Envoyer

                                </button>


                            </div>



                        </form>


                    </div>

                </div>

            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>