<?php

require 'db.php';
session_start();
require "fonctions.php";


$meilleure_attraction = getMeilleureAttractionMois($pdo);
$sql = "SELECT * FROM attraction ORDER BY date_creation DESC
        LIMIT 3";
$resultat = $pdo->query($sql);

$attractions = $resultat->fetchAll(PDO::FETCH_ASSOC);
$sql = "SELECT
            avis.note,
            avis.message,
            utilisateur.prenom,
            attraction.nom AS attraction

        FROM avis

        INNER JOIN utilisateur
            ON utilisateur.id = avis.utilisateur_id

        INNER JOIN attraction
            ON attraction.id = avis.attraction_id

        WHERE avis.statut_moderation='valide'

        ORDER BY avis.date_creation DESC

        LIMIT 3";

$resultat = $pdo->query($sql);

$avis = $resultat->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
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
                            <a class="nav-link active" aria-current="page" href="#">Accueil</a>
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
        <section class="hero text-white text-center py-5">

            <div class="container py-5">

                <h1 class="display-3 fw-bold mb-3">
                    Bienvenue à WonderLand
                </h1>

                <p class="lead fs-3 mb-4">
                    Des sensations fortes, des aventures en famille
                    et des souvenirs inoubliables.
                </p>

                <p class="fs-5 mb-4">
                    Découvrez nos attractions et préparez votre
                    prochaine journée au parc.
                </p>

                <div class="d-flex justify-content-center gap-3 flex-wrap">

                    <a href="attractions.php"
                        class="btn btn-warning btn-lg rounded-pill px-4">

                        Découvrir les attractions

                    </a>

                    <a href="reservation.php"
                        class="btn btn-light btn-lg rounded-pill px-4">

                        Réserver maintenant

                    </a>

                </div>

            </div>

        </section>
        <section class="container py-5">

            <div class="text-center mb-5">

                <h2 class="fw-bold">
                    ✨ Pourquoi choisir WonderLand ?
                </h2>

                <p class="text-muted">
                    Une expérience pensée pour petits et grands.
                </p>

            </div>


            <div class="row g-4">
                <div class="col-md-4">

                    <div class="card h-100 shadow-sm border-0 text-center">

                        <div class="card-body p-4">

                            <div class="fs-1 mb-3">
                                🎢
                            </div>

                            <h4 class="fw-bold">
                                Des attractions pour tous
                            </h4>

                            <p class="text-muted">

                                Sensations fortes, aventures familiales
                                et découvertes : chacun trouvera
                                son attraction préférée.

                            </p>

                        </div>

                    </div>

                </div>
                <div class="col-md-4">

                    <div class="card h-100 shadow-sm border-0 text-center">

                        <div class="card-body p-4">

                            <div class="fs-1 mb-3">
                                👨‍👩‍👧
                            </div>

                            <h4 class="fw-bold">
                                Des moments à partager
                            </h4>

                            <p class="text-muted">

                                Venez vivre une journée inoubliable
                                avec votre famille, vos amis
                                et vos proches.

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card h-100 shadow-sm border-0 text-center">

                        <div class="card-body p-4">

                            <div class="fs-1 mb-3">
                                💬
                            </div>

                            <h4 class="fw-bold">
                                Une communauté active
                            </h4>

                            <p class="text-muted">

                                Échangez avec les visiteurs,
                                organisez des sorties et partagez
                                vos expériences.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>
        <section class="container py-5">

            <div class="text-center mb-5">

                <h2 class="fw-bold">
                    🎢 Nos attractions phares
                </h2>

                <p class="text-muted">
                    Découvrez les attractions préférées de nos visiteurs
                    et trouvez celle qui vous fera vibrer.
                </p>

            </div>
            <div class="row g-4">

                <?php foreach ($attractions as $attraction): ?>

                    <div class="col-md-4">

                        <div class="card h-100 shadow-sm border-0 overflow-hidden">
                            <img
                                src="<?= htmlspecialchars($attraction["image"]) ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($attraction["nom"]) ?>"
                                style="height: 230px; object-fit: cover;">

                            <div class="card-body p-4">

                                <h3 class="fw-bold mb-3">

                                    <?= htmlspecialchars($attraction["nom"]) ?>

                                </h3>
                                <p class="text-muted">

                                    <?= htmlspecialchars($attraction["description"]) ?>

                                </p>
                                <div class="d-flex flex-wrap gap-2 mb-3">

                                    <?php if ($attraction["age_min"] == 0): ?>

                                        <span class="badge bg-light text-dark border">
                                            👤 Tout public
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-light text-dark border">
                                            👤 Dès
                                            <?= $attraction["age_min"] ?>
                                            an<?= $attraction["age_min"] > 1 ? "s" : "" ?>
                                        </span>

                                    <?php endif; ?>


                                    <span class="badge bg-light text-dark border">

                                        🪙
                                        <?= htmlspecialchars($attraction["jetons_requis"]) ?>
                                        jeton<?= $attraction["jetons_requis"] > 1 ? "s" : "" ?>

                                    </span>

                                </div>
                                <?php if (strtolower($attraction['statut']) === 'actif'): ?>
                                    <span class="badge bg-success">Actif</span>
                                <?php elseif (strtolower($attraction['statut']) === 'maintenance'): ?>
                                    <span class="badge bg-warning text-dark">Maintenance</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Fermé</span>
                                <?php endif; ?>
                                <div class="mt-2">

                                    <a
                                        href="attractions.php?id=<?= $attraction["id"] ?>"
                                        class="btn btn-outline-primary rounded-pill">

                                        Voir l'attraction →

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>
        <section class="container py-5">

            <div class="text-center mb-5">

                <h2 class="fw-bold">
                    🏆 L'attraction du mois
                </h2>

                <p class="text-muted">
                    Découvrez l'attraction qui fait le plus parler d'elle ce mois-ci !
                </p>

            </div>


            <?php if ($meilleure_attraction): ?>

                <div class="card border-0 shadow-lg overflow-hidden">

                    <div class="row g-0 align-items-center">

                        <!-- IMAGE -->
                        <div class="col-md-6">

                            <img
                                src="<?= htmlspecialchars($meilleure_attraction["image"]) ?>"
                                alt="<?= htmlspecialchars($meilleure_attraction["nom"]) ?>"
                                class="img-fluid w-100"
                                style="height: 380px; object-fit: cover;">

                        </div>
                        <div class="col-md-6">

                            <div class="card-body p-5">

                                <span class="badge bg-warning text-dark mb-3 px-3 py-2">

                                    ⭐ Attraction préférée des visiteurs

                                </span>


                                <h2 class="fw-bold mb-3">

                                    <?= htmlspecialchars($meilleure_attraction["nom"]) ?>

                                </h2>


                                <p class="text-muted fs-5">

                                    <?= htmlspecialchars($meilleure_attraction["description"]) ?>

                                </p>


                                <div class="d-flex flex-wrap gap-2 my-4">

                                    <?php if ($meilleure_attraction["age_min"] == 0): ?>

                                        <span class="badge bg-light text-dark border p-2">
                                            👤 Tout public
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-light text-dark border p-2">

                                            👤 Dès
                                            <?= $meilleure_attraction["age_min"] ?>
                                            an<?= $meilleure_attraction["age_min"] > 1 ? "s" : "" ?>

                                        </span>

                                    <?php endif; ?>


                                    <span class="badge bg-light text-dark border p-2">

                                        🪙
                                        <?= htmlspecialchars($meilleure_attraction["jetons_requis"]) ?>
                                        jeton<?= $meilleure_attraction["jetons_requis"] > 1 ? "s" : "" ?>

                                    </span>

                                </div>


                                <div class="alert alert-light border">

                                    👥

                                    <strong>
                                        <?= htmlspecialchars($meilleure_attraction["nb_reservations"]) ?>
                                    </strong>

                                    réservations ce mois-ci

                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            <?php else: ?>

                <div class="alert alert-info text-center">

                    Aucune attraction n'a encore été mise à l'honneur ce mois-ci.

                </div>

            <?php endif; ?>

        </section>
        <section class="presentation py-5">

            <div class="container">

                <div class="row align-items-center">

                    <div class="col-md-6">

                        <h2>
                            Découvrez WonderLand Park
                        </h2>

                        <p>
                            WonderLand est un parc d'attractions magique où
                            petits et grands peuvent vivre des aventures
                            inoubliables.
                        </p>

                        <p>
                            Entre sensations fortes, attractions familiales
                            et moments féériques, notre parc vous accueille
                            toute l'année.
                        </p>

                        <a href="attractions.php" class="btn rounded-pill connex">
                            Voir toutes les attractions
                        </a>

                    </div>


                    <div class="col-md-6">

                        <img src="images/téléchargementt.jpeg"
                            class="img-fluid rounded shadow"
                            alt="WonderLand Park">

                    </div>

                </div>

            </div>

        </section>
        <section class="py-5 bg-light">

            <div class="container">

                <div class="text-center mb-5">

                    <h2 class="fw-bold">
                        🌍 Vivez WonderLand ensemble
                    </h2>

                    <p class="text-muted fs-5">
                        Ne vivez pas l'aventure seul !
                        Rejoignez notre communauté et partagez
                        vos expériences avec les autres visiteurs.
                    </p>

                </div>


                <div class="row g-4">
                    <div class="col-md-4">

                        <div class="card h-100 border-0 shadow-sm text-center">

                            <div class="card-body p-4">

                                <div class="fs-1 mb-3">
                                    💬
                                </div>

                                <h4 class="fw-bold">
                                    Discutez avec les visiteurs
                                </h4>

                                <p class="text-muted">

                                    Posez vos questions, partagez vos
                                    conseils et échangez vos expériences
                                    sur le forum WonderLand.

                                </p>

                                <a href="forum.php"
                                    class="btn btn-outline-primary rounded-pill">

                                    Découvrir le forum →

                                </a>

                            </div>

                        </div>

                    </div>
                    <div class="col-md-4">

                        <div class="card h-100 border-0 shadow-sm text-center">

                            <div class="card-body p-4">

                                <div class="fs-1 mb-3">
                                    👥
                                </div>

                                <h4 class="fw-bold">
                                    Rejoignez une communauté
                                </h4>

                                <p class="text-muted">

                                    Retrouvez des visiteurs qui partagent
                                    les mêmes passions et rejoignez une
                                    communauté qui vous ressemble.

                                </p>

                                <a href="communautes.php"
                                    class="btn btn-outline-primary rounded-pill">

                                    Découvrir les communautés →

                                </a>

                            </div>

                        </div>

                    </div>
                    <div class="col-md-4">

                        <div class="card h-100 border-0 shadow-sm text-center">

                            <div class="card-body p-4">

                                <div class="fs-1 mb-3">
                                    📸
                                </div>

                                <h4 class="fw-bold">
                                    Partagez vos souvenirs
                                </h4>

                                <p class="text-muted">

                                    Participez aux concours photo,
                                    partagez vos meilleurs souvenirs
                                    et votez pour vos photos préférées.

                                </p>

                                <a href="concours.php"
                                    class="btn btn-outline-primary rounded-pill">

                                    Voir les concours →

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>
        <section class="container py-5">

            <div class="text-center mb-5">

                <h2 class="fw-bold">
                    ⭐ Ce que pensent nos visiteurs
                </h2>

                <p class="text-muted">
                    Découvrez les expériences vécues par nos visiteurs.
                </p>

            </div>

            <div class="row">

                <?php foreach ($avis as $avis): ?>

                    <div class="col-md-4 mb-4">

                        <div class="card avis-card h-100 shadow-sm">

                            <div class="card-body">

                                <div class="mb-3">

                                    <?php
                                    for ($i = 1; $i <= 5; $i++) {

                                        if ($i <= $avis['note']) {

                                            echo "<span class='etoile'>★</span>";
                                        } else {

                                            echo "<span class='etoile-vide'>★</span>";
                                        }
                                    }
                                    ?>

                                </div>

                                <p class="fst-italic">

                                    "<?= htmlspecialchars($avis['message']); ?>"

                                </p>

                                <hr>

                                <p class="mb-1">
                                    <strong>

                                        <?= htmlspecialchars($avis['attraction']); ?>

                                    </strong>

                                </p>

                                <small class="text-muted">

                                    <?= htmlspecialchars($avis['prenom']); ?>

                                </small>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>
        <section class="stats py-5">

            <div class="container">

                <div class="row text-center">

                    <div class="col-md-4">
                        <h2>20+</h2>
                        <p>Attractions</p>
                    </div>


                    <div class="col-md-4">
                        <h2>100 000+</h2>
                        <p>Visiteurs par an</p>
                    </div>


                    <div class="col-md-4">
                        <h2>10 ans</h2>
                        <p>D'expérience</p>
                    </div>

                </div>

            </div>

        </section>
    </main>
    <footer>
        <footer class="py-5">

            <div class="container">

                <div class="row">

                    <div class="col-md-4">

                        <h3>
                            WonderLand
                        </h3>

                        <p>
                            Le parc où la magie et les sensations
                            fortes se rencontrent.
                        </p>

                    </div>


                    <div class="col-md-4">

                        <h5>
                            Navigation
                        </h5>

                        <ul class="list-unstyled">

                            <li>
                                <a href="#" class="text-white text-decoration-none">
                                    Accueil
                                </a>
                            </li>

                            <li>
                                <a href="attractions.php" class="text-white text-decoration-none">
                                    Attractions
                                </a>
                            </li>

                            <li>
                                <a href="reservation.php" class="text-white text-decoration-none">
                                    Réserver
                                </a>
                            </li>

                            <li>
                                <a href="forum.php" class="text-white text-decoration-none">
                                    Forum
                                </a>
                            </li>

                        </ul>

                    </div>


                    <div class="col-md-4">

                        <h5>
                            Contact
                        </h5>

                        <p>
                            Paris, France
                        </p>

                        <p>
                            01 23 45 67 89
                        </p>

                        <p>
                            parcattraction0@gmail.com
                        </p>

                    </div>


                </div>


                <hr>


                <div class="text-center">

                    <p>
                        © 2026 WonderLand - Tous droits réservés
                    </p>

                </div>


            </div>


        </footer>
    </footer>²
</body>

</html>