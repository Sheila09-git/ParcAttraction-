<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "db.php";
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: connexion.php");
    exit();
}

$user_id = $_SESSION['id'];

$sql = "SELECT * FROM utilisateur WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);

$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
$sql = "SELECT
            reservation.*,
            attraction.nom AS attraction,
            plage_horaire.heure_debut,
            plage_horaire.heure_fin
        FROM reservation
        LEFT  JOIN attraction
            ON reservation.attraction_id = attraction.id
    LEFT JOIN plage_horaire
            ON reservation.plage_id = plage_horaire.id
        WHERE reservation.utilisateur_id = ?
        ORDER BY reservation.date_reservation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);

$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
$sql = "SELECT

            avis.*,

            utilisateur.nom,

            utilisateur.prenom,

            attraction.nom AS attraction

        FROM avis

        INNER JOIN utilisateur
            ON utilisateur.id = avis.utilisateur_id

        INNER JOIN attraction
            ON attraction.id = avis.attraction_id

        WHERE avis.utilisateur_id = ?

        ORDER BY avis.date_creation DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([$_SESSION["id"]]);

$aviss = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="stylepro.css">
</head>

<body class="bg-light">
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
                            <a class="nav-link " href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="attractions.php">Attractions</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reservation.php">Réserver</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="forum.php">Forum</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="communautes.php">Communautés</a>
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

    <main>

        <section class="hero-profil">
            <div class="container text-center">
                <h1>👤 Mon profil</h1>
                <p>Retrouvez vos informations, vos jetons et vos réservations.</p>
            </div>
        </section>

        <div class="card shadow-lg border-0 mb-5">

            <div class="card-body p-5">

                <h2>
                    Bonjour <?= htmlspecialchars($utilisateur['prenom']); ?> 👋
                </h2>

                <p class="text-muted">
                    Bienvenue dans votre espace personnel WonderLand.
                </p>

            </div>

        </div>
        <div class="container py-5">
            <div class="card shadow border-0 mb-4" style="background:linear-gradient(135deg,#FFD54F,#FFB300); border-radius:20px;">
                <div class="card-body text-center">

                    <h5 class="text-dark mb-2">
                        Solde de jetons
                    </h5>

                    <h1 class="display-4 fw-bold text-dark">
                        <?= $utilisateur['jetons']; ?>
                    </h1>

                    <p class="text-dark mb-0">
                        Utilisez vos jetons pour confirmer vos réservations.
                    </p>

                </div>
            </div>
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    Mes informations
                </div>

                <div class="card-body">

                    <div class="card p-3 mb-4">

                        <h3>Mes informations</h3>

                        <p><strong>Nom :</strong>
                            <?= htmlspecialchars($utilisateur['nom']); ?>
                        </p>

                        <p><strong>Prénom :</strong>
                            <?= htmlspecialchars($utilisateur['prenom']); ?>
                        </p>

                        <p><strong>Email :</strong>
                            <?= htmlspecialchars($utilisateur['email']); ?>
                        </p>

                    </div>

                </div>

            </div>

            <div class="card shadow">

                <div class="card-header bg-success text-white">
                    Mes réservations
                </div>

                <div class="card-body">

                    <div class="card p-3">

                        <h3>Mes réservations</h3>

                        <?php if (count($reservations) == 0): ?>

                            <p>Aucune réservation.</p>

                        <?php else: ?>

                            <?php foreach ($reservations as $reservation): ?>

                                <div class="card shadow-sm mb-3">
                                    <div class="card-body">

                                        <h5>
                                            <?= htmlspecialchars($reservation['attraction']); ?>
                                        </h5>

                                        <p>

                                            <strong>Date :</strong>

                                            <?= $reservation['date_reservation']; ?>

                                        </p>

                                        <p>

                                            <strong>Créneau :</strong>

                                            <?= $reservation['heure_debut']; ?>

                                            -

                                            <?= $reservation['heure_fin']; ?>

                                        </p>

                                        <p>

                                            <strong>Nombre de personnes :</strong>

                                            <?= $reservation['nombre_personnes']; ?>

                                        </p>
                                        <?php if ($reservation['statut'] == 'confirmee'): ?>

                                            <span class="badge bg-success">
                                                Confirmé
                                            </span>
                                            <a href="avis.php?id=<?= $reservation['id']; ?>"
                                                class="btn btn-warning">
                                                ⭐ Laisser un avis
                                            </a>

                                        <?php else: ?>

                                            <?php

                                            if ($reservation['statut'] == "non_confirmee") {

                                            ?>

                                                <a

                                                    href="payer_reservation.php?id=<?= $reservation['id']; ?>"

                                                    class="btn btn-success">

                                                    Payer maintenant

                                                </a>

                                            <?php

                                            }

                                            ?>

                                        <?php endif; ?>
                                    </div>
                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

                </div>
            </div><br>
            <div class="card shadow">

                <div class="card-header bg-warning text-white">
                    Mes avis
                </div>

                <div class="card-body">

                    <div class="card p-3">

                        <h3>Mes avis</h3>

                        <?php if (count($aviss) == 0): ?>

                            <p>Vous n'avez fais aucun avis pour le moment.</p>

                        <?php else: ?>

                            <?php foreach ($aviss as $a): ?>

                                <div class="card shadow-sm mb-3">
                                    <div class="card-body">

                                        <h5>
                                            <?= htmlspecialchars($a['attraction']); ?>
                                        </h5>

                                        <p>

                                            <strong>Date :</strong>

                                            <?= date('d/m/Y', strtotime($a['date_creation'])); ?>

                                        </p>

                                        <p>

                                            <strong>Note:</strong>

                                            <?php

                                            for ($i = 1; $i <= 5; $i++) {

                                                if ($i <= $a['note']) {

                                                    echo "<span style='color:gold;font-size:20px;'>★</span>";
                                                } else {

                                                    echo "<span style='color:#ccc;font-size:20px;'>★</span>";
                                                }
                                            }

                                            ?>

                                        </p>

                                        <p>

                                            <strong>Message:</strong>

                                            <?= nl2br(htmlspecialchars($a['message'])); ?>

                                        </p>
                                        <p>
                                            <strong>Statut:</strong>
                                            <?php
                                            if ($a['statut_moderation'] == "en_attente") {
                                                echo '<span class="badge bg-warning">En attente</span>';
                                            } elseif ($a['statut_moderation'] == "valide") {
                                                echo '<span class="badge bg-success">Validé</span>';
                                            } else {
                                                echo '<span class="badge bg-danger">Refusé</span>';
                                            }
                                            ?>
                                        </p>
                                    </div>
                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

                </div>

            </div>
            <?php if (isset($_SESSION["success"])): ?>

                <div class="alert alert-success alert-dismissible fade show" role="alert">

                    <i class="fa-solid fa-circle-check"></i>

                    <?= $_SESSION["success"] ?>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

                <?php unset($_SESSION["success"]); ?>

            <?php endif; ?>

            <?php if (isset($_SESSION["erreur"])): ?>

                <div class="alert alert-danger alert-dismissible fade show" role="alert">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <?= $_SESSION["erreur"] ?>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

                <?php unset($_SESSION["erreur"]); ?>

            <?php endif; ?>
            <div class="card shadow mt-5">

                <div class="card-header bg-dark text-white">

                    <i class="fa-solid fa-gear"></i>

                    Paramètres du compte

                </div>

                <div class="card-body">

                    <p class="text-muted">
                        Gérez les paramètres de votre compte.
                    </p>
                    <?php if (isset($_SESSION["success"])): ?>

                        <div class="alert alert-success alert-dismissible fade show" role="alert">

                            <i class="fa-solid fa-circle-check"></i>

                            <?= $_SESSION["success"] ?>

                            <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                            </button>

                        </div>

                        <?php unset($_SESSION["success"]); ?>

                    <?php endif; ?>

                    <?php if (isset($_SESSION["erreur"])): ?>

                        <div class="alert alert-danger alert-dismissible fade show" role="alert">

                            <i class="fa-solid fa-circle-exclamation"></i>

                            <?= $_SESSION["erreur"] ?>

                            <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                            </button>

                        </div>

                        <?php unset($_SESSION["erreur"]); ?>

                    <?php endif; ?>

                    <button
                        class="btn btn-outline-primary mb-3 w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#modalModifierProfil">

                        <i class="fa-solid fa-user-pen"></i>

                        Modifier mes informations

                    </button>

                    <button
                        class="btn btn-outline-warning mb-3 w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#modalChangerMdp">

                        <i class="fa-solid fa-key"></i>

                        Changer mon mot de passe

                    </button>

                    <button
                        class="btn btn-outline-danger w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#modalSupprimerCompte">

                        <i class="fa-solid fa-trash"></i>

                        Supprimer mon compte

                    </button>

                </div>

            </div>

        </div>

        </div>


        </div>
    </main>
    <div class="modal fade" id="modalModifierProfil" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <form action="modifier_profil.php" method="POST">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            Modifier mes informations

                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">

                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="mb-3">

                            <label>Nom</label>

                            <input
                                type="text"
                                name="nom"
                                class="form-control"
                                value="<?= htmlspecialchars($utilisateur['nom']) ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>Prénom</label>

                            <input
                                type="text"
                                name="prenom"
                                class="form-control"
                                value="<?= htmlspecialchars($utilisateur['prenom']) ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>Email</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="<?= htmlspecialchars($utilisateur['email']) ?>"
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
                            type="submit"
                            class="btn btn-primary">

                            Enregistrer

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
    <div class="modal fade" id="modalChangerMdp" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <form action="changer_mdp.php" method="POST">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i class="fa-solid fa-key"></i>

                            Changer mon mot de passe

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

                                Mot de passe actuel

                            </label>

                            <input
                                type="password"
                                name="ancien_mdp"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Nouveau mot de passe

                            </label>

                            <input
                                type="password"
                                name="nouveau_mdp"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Confirmer le nouveau mot de passe

                            </label>

                            <input
                                type="password"
                                name="confirmation_mdp"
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
                            type="submit"
                            class="btn btn-warning">

                            Modifier

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>