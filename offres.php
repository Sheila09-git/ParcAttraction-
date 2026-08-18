<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'db.php';
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: connexion.php");
    exit;
}
$sql = "SELECT * FROM offre ORDER BY id DESC";

$offres = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$nbActives = 0;
$nbInactives = 0;

foreach ($offres as $o) {

    if ($o["statut"] == "active") {

        $nbActives++;
    } else {

        $nbInactives++;
    }
}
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Gestion des offres</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAjouter">
                    <i class="fa-solid fa-plus me-1"></i> Ajouter une offre
                </button>
            </div>
            <?php if (isset($_SESSION["success"])): ?>

                <div class="alert alert-success alert-dismissible fade show">

                    <?= $_SESSION["success"]; ?>

                    <button class="btn-close" data-bs-dismiss="alert"></button>

                </div>

                <?php unset($_SESSION["success"]); ?>

            <?php endif; ?>


            <?php if (isset($_SESSION["erreur"])): ?>

                <div class="alert alert-danger alert-dismissible fade show">

                    <?= $_SESSION["erreur"]; ?>

                    <button class="btn-close" data-bs-dismiss="alert"></button>

                </div>

                <?php unset($_SESSION["erreur"]); ?>

            <?php endif; ?>
            <div class="row mb-4">

                <div class="col-md-6">

                    <div class="card shadow border-0">

                        <div class="card-body text-center">

                            <h2 class="text-success">

                                <?= $nbActives ?>

                            </h2>

                            <p class="mb-0">

                                Offres actives

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="card shadow border-0">

                        <div class="card-body text-center">

                            <h2 class="text-danger">

                                <?= $nbInactives ?>

                            </h2>

                            <p class="mb-0">

                                Offres inactives

                            </p>

                        </div>

                    </div>

                </div>

            </div>
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nom</th>
                                    <th>Type</th>
                                    <th>Résumé</th>
                                    <th>Statut</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($offres as $offre): ?>
                                    <tr>
                                        <td>

                                            <?= htmlspecialchars($offre["nom"]); ?>

                                        </td>

                                        <td>

                                            <?php

                                            if ($offre["type"] == "gratuit") {

                                                echo "🎁 Gratuité";
                                            } else {

                                                echo "💸 Réduction";
                                            }

                                            ?>

                                        </td>

                                        <td>

                                            <?php

                                            if ($offre["type"] == "gratuit") {

                                                echo $offre["quantite_achetee"]

                                                    . " achetés → "

                                                    . $offre["quantite_offerte"]

                                                    . " offert(s)";
                                            } else {

                                                echo

                                                $offre["pourcentage_reduction"]

                                                    . " % dès "

                                                    . $offre["quantite_achetee"]

                                                    . " places";
                                            }

                                            ?>

                                        </td>

                                        <td>

                                            <?php

                                            if ($offre["statut"] == "active") {

                                            ?>

                                                <span class="badge bg-success">

                                                    Active

                                                </span>

                                            <?php

                                            } else {

                                            ?>

                                                <span class="badge bg-danger">

                                                    Inactive

                                                </span>

                                            <?php } ?>

                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1"
                                                data-bs-toggle="modal" data-bs-target="#modalModifier<?= $offre['id'] ?>"
                                                title="Modifier">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#modalSupprimer<?= $offre['id'] ?>"
                                                title="Supprimer">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modalAjouter" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="ajouter_offre.php" method="POST" enctype="multipart/form-data">
                            <div class="modal-header">
                                <h5 class="modal-title">Ajouter une offre</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nom de l'offre</label>
                                    <input type="text" name="nom" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Type</label>

                                    <select
                                        class="form-select"
                                        name="type"
                                        id="type"
                                        onchange="changerType()"
                                        required>

                                        <option value="">Choisir...</option>

                                        <option value="gratuit">
                                            Gratuité(X achetés= Y offerts)
                                        </option>

                                        <option value="reduction">
                                            Réduction(%)
                                        </option>

                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nombre de places achetées</label>
                                    <input type="number" name="quantite_achetee" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <div id="blocOffert">

                                        <label class="form-label">

                                            Nombre de places offertes

                                        </label>

                                        <input
                                            type="number"
                                            name="quantite_offerte"
                                            class="form-control">

                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div id="blocReduction" style="display:none;">

                                        <label class="form-label">

                                            Pourcentage de réduction(%)

                                        </label>

                                        <input
                                            type="number"
                                            name="pourcentage_reduction"
                                            class="form-control">

                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="mb-3">

                                        <label class="form-label">

                                            Statut


                                        </label>

                                        <select
                                            name="statut"
                                            class="form-select"
                                            required>

                                            <option value="">Choisir...</option>

                                            <option value="active">
                                                Active
                                            </option>

                                            <option value="inactive">
                                                Inactive
                                            </option>

                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php foreach ($offres as $offre): ?>

                <div class="modal fade"
                    id="modalModifier<?= $offre['id'] ?>">

                    <div class="modal-dialog">

                        <div class="modal-content">

                            <form
                                action="modifier_offre.php"
                                method="POST">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= $offre['id'] ?>">

                                <div class="modal-header">

                                    <h5>

                                        Modifier une offre

                                    </h5>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"></button>

                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">

                                        <label>Nom</label>

                                        <input
                                            type="text"
                                            name="nom"
                                            class="form-control"
                                            value="<?= htmlspecialchars($offre['nom']) ?>"
                                            required>

                                    </div>

                                    <div class="mb-3">

                                        <label>Type</label>

                                        <select
                                            name="type"
                                            class="form-select">

                                            <option
                                                value="gratuit"
                                                <?= $offre['type'] == "gratuit" ? "selected" : "" ?>>

                                                🎁 Gratuité

                                            </option>

                                            <option
                                                value="reduction"
                                                <?= $offre['type'] == "reduction" ? "selected" : "" ?>>

                                                💸 Réduction

                                            </option>

                                        </select>

                                    </div>

                                    <div class="mb-3">

                                        <label>

                                            Nombre acheté

                                        </label>

                                        <input
                                            type="number"
                                            name="quantite_achetee"
                                            class="form-control"
                                            value="<?= $offre['quantite_achetee'] ?>">

                                    </div>

                                    <div class="mb-3">

                                        <label>

                                            Nombre offert

                                        </label>

                                        <input
                                            type="number"
                                            name="quantite_offerte"
                                            class="form-control"
                                            value="<?= $offre['quantite_offerte'] ?>">

                                    </div>

                                    <div class="mb-3">

                                        <label>

                                            Pourcentage

                                        </label>

                                        <input
                                            type="number"
                                            name="pourcentage_reduction"
                                            class="form-control"
                                            value="<?= $offre['pourcentage_reduction'] ?>">

                                    </div>

                                    <div class="mb-3">

                                        <label>

                                            Statut

                                        </label>

                                        <select
                                            name="statut"
                                            class="form-select">

                                            <option
                                                value="active"
                                                <?= $offre['statut'] == "active" ? "selected" : "" ?>>

                                                Active

                                            </option>

                                            <option
                                                value="inactive"
                                                <?= $offre['statut'] == "inactive" ? "selected" : "" ?>>

                                                Inactive

                                            </option>

                                        </select>

                                    </div>

                                </div>

                                <div class="modal-footer">

                                    <button
                                        class="btn btn-primary">

                                        Modifier

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>
            <?php foreach ($offres as $offre): ?>

                <div
                    class="modal fade"
                    id="modalSupprimer<?= $offre['id'] ?>">

                    <div class="modal-dialog">

                        <div class="modal-content">

                            <form
                                action="supprimer_offre.php"
                                method="POST">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= $offre['id'] ?>">

                                <div class="modal-body text-center">

                                    <h4>

                                        Supprimer cette offre ?

                                    </h4>

                                    <p>

                                        <?= htmlspecialchars($offre['nom']) ?>

                                    </p>

                                </div>

                                <div class="modal-footer">

                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">

                                        Annuler

                                    </button>

                                    <button
                                        class="btn btn-danger">

                                        Supprimer

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
            <script>
                function changerType() {

                    let type = document.getElementById("type").value;

                    let blocOffert = document.getElementById("blocOffert");

                    let blocReduction = document.getElementById("blocReduction");

                    if (type == "gratuit") {

                        blocOffert.style.display = "block";

                        blocReduction.style.display = "none";

                    } else if (type == "reduction") {

                        blocOffert.style.display = "none";

                        blocReduction.style.display = "block";

                    } else {

                        blocOffert.style.display = "none";

                        blocReduction.style.display = "none";

                    }

                }
            </script>
</body>

</html>