<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require "db.php";

if (!isset($_SESSION["id"]) || $_SESSION["role"] != "admin") {

    header("Location: connexion.php");
    exit;
}
$sql = "SELECT *
        FROM utilisateur
        ORDER BY date_creation DESC";

$stmt = $pdo->query($sql);

$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<?php

$message = "";
$type_message = "";


if (isset($_GET["success"])) {

    $type_message = "success";

    switch ($_GET["success"]) {

        case "bloque":
            $message = "L'utilisateur a été bloqué avec succès.";
            break;

        case "debloque":
            $message = "L'utilisateur a été débloqué avec succès.";
            break;

        case "supprime":
            $message = "L'utilisateur a été supprimé avec succès.";
            break;
    }
}



if (isset($_GET["erreur"])) {

    $type_message = "danger";

    switch ($_GET["erreur"]) {

        case "id_manquant":
            $message = "Une erreur est survenue : identifiant manquant.";
            break;

        case "introuvable":
            $message = "Utilisateur introuvable.";
            break;

        case "donnees_manquantes":
            $message = "Veuillez remplir tous les champs.";
            break;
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

            </div>
            <div class="card shadow">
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

                <div class="card-header bg-dark text-white">

                    <i class="fa-solid fa-users"></i>

                    Liste des utilisateurs

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>

                                <tr>

                                    <th>Nom</th>

                                    <th>Prénom</th>

                                    <th>Email</th>

                                    <th>Rôle</th>

                                    <th>Jetons</th>

                                    <th>Date d'inscription</th>
                                    <th>Rôle</th>
                                    <th>Statut</th>

                                    <th class="text-end">Actions</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($utilisateurs as $utilisateur): ?>

                                    <tr>

                                        <td><?= htmlspecialchars($utilisateur["nom"]) ?></td>

                                        <td><?= htmlspecialchars($utilisateur["prenom"]) ?></td>

                                        <td><?= htmlspecialchars($utilisateur["email"]) ?></td>

                                        <td><?= htmlspecialchars($utilisateur["role"]) ?></td>

                                        <td><?= $utilisateur["jetons"] ?></td>

                                        <td><?= date("d/m/Y", strtotime($utilisateur["date_creation"])) ?></td>

                                        <td><?= htmlspecialchars($utilisateur["role"]) ?></td>
                                        <td>

                                            <?php if ($utilisateur["statut"] === "bloque"): ?>

                                                <span class="badge bg-danger">
                                                    Bloqué
                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-success">
                                                    Actif
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <td class="text-end">

                                            <?php if ($utilisateur["statut"] === "bloque"): ?>

                                                <button
                                                    class="btn btn-success btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalDebloquer<?= $utilisateur["id"] ?>">

                                                    <i class="fa-solid fa-unlock"></i>

                                                </button>

                                            <?php else: ?>

                                                <button
                                                    class="btn btn-warning btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalBloquer<?= $utilisateur["id"] ?>">

                                                    <i class="fa-solid fa-ban"></i>

                                                </button>

                                            <?php endif; ?>

                                            <button
                                                class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalSupprimer<?= $utilisateur["id"] ?>">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </td>

                                    </tr>
                                <?php endforeach; ?>

                            </tbody>

                        </table>
                        <?php foreach ($utilisateurs as $utilisateur): ?>
                            <div class="modal fade"
                                id="modalBloquer<?= $utilisateur['id'] ?>">

                                <div class="modal-dialog">

                                    <div class="modal-content">

                                        <form action="bloquer_utilisateur.php"
                                            method="POST">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= $utilisateur['id'] ?>">

                                            <div class="modal-header">

                                                <h5 class="modal-title">

                                                    Bloquer cet utilisateur

                                                </h5>

                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"></button>

                                            </div>

                                            <div class="modal-body">

                                                <p>

                                                    Êtes-vous sûr de vouloir bloquer

                                                    <strong>

                                                        <?= htmlspecialchars($utilisateur["prenom"]) ?>

                                                        <?= htmlspecialchars($utilisateur["nom"]) ?>

                                                    </strong> ?

                                                </p>

                                                <label class="form-label">

                                                    Raison

                                                </label>

                                                <textarea
                                                    name="raison"
                                                    class="form-control"
                                                    rows="4"
                                                    required></textarea>

                                            </div>

                                            <div class="modal-footer">

                                                <button
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal"
                                                    type="button">

                                                    Annuler

                                                </button>

                                                <button
                                                    class="btn btn-warning"
                                                    type="submit">

                                                    Bloquer

                                                </button>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>
                            <div class="modal fade"
                                id="modalDebloquer<?= $utilisateur['id'] ?>">

                                <div class="modal-dialog">

                                    <div class="modal-content">

                                        <form action="debloquer_utilisateur.php" method="POST">


                                            <input type="hidden"
                                                name="id"
                                                value="<?= $utilisateur['id'] ?>">


                                            <div class="modal-header">

                                                <h5 class="modal-title">
                                                    Débloquer cet utilisateur
                                                </h5>


                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal">
                                                </button>


                                            </div>


                                            <div class="modal-body">

                                                <p>

                                                    Voulez-vous débloquer :

                                                    <strong>
                                                        <?= htmlspecialchars($utilisateur["prenom"]) ?>
                                                        <?= htmlspecialchars($utilisateur["nom"]) ?>
                                                    </strong>

                                                    ?

                                                </p>


                                            </div>


                                            <div class="modal-footer">


                                                <button
                                                    class="btn btn-secondary"
                                                    type="button"
                                                    data-bs-dismiss="modal">

                                                    Annuler

                                                </button>


                                                <button
                                                    class="btn btn-success"
                                                    type="submit">

                                                    Débloquer

                                                </button>


                                            </div>


                                        </form>


                                    </div>

                                </div>

                            </div>
                            <div class="modal fade"
                                id="modalSupprimer<?= $utilisateur['id'] ?>">

                                <div class="modal-dialog">

                                    <div class="modal-content">

                                        <form
                                            action="supprimer_utilisateur.php"
                                            method="POST">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= $utilisateur['id'] ?>">

                                            <div class="modal-header">

                                                <h5 class="modal-title">

                                                    Supprimer cet utilisateur

                                                </h5>

                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"></button>

                                            </div>

                                            <div class="modal-body">

                                                <p>

                                                    Cette action est irréversible.

                                                </p>

                                                <label class="form-label">

                                                    Raison

                                                </label>

                                                <textarea
                                                    name="raison"
                                                    class="form-control"
                                                    rows="4"
                                                    required></textarea>

                                            </div>

                                            <div class="modal-footer">

                                                <button
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal"
                                                    type="button">

                                                    Annuler

                                                </button>

                                                <button
                                                    class="btn btn-danger"
                                                    type="submit">

                                                    Supprimer

                                                </button>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>
                        <?php endforeach; ?>

                    </div>

                </div>

            </div>
        </main>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>