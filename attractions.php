<?php

require 'db.php';
session_start();
$sql = "SELECT * FROM attraction ";
$resultat = $pdo->query($sql);

$attractions = $resultat->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Attractionns</title>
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
                            <a class="nav-link" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="attractions.php">Attractions</a>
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
        <div class="hero2">
            <h1>Ici, Nos Attractions </h1>
            <p>Des sensations fortes aux aventures en famille, trouvez l'attraction qui vous fera rêver</p>
        </div>
    </header>
    <br>
    <main>
        <section class="search-section">
            <div class="container">
                <input type="text" id="recherche" class="search-bar " placeholder="Rechercher une attraction...">
                <div class="row mt-4">
                    <div class="col-md-3"><select id="type" class="form-select">
                            <option value="">Tous les types</option>
                            <option>Sensations fortes</option>
                            <option>Horreur</option>
                            <option>Famille</option>
                            <option>Aquatique</option>
                        </select></div>
                    <div class="col-md-3">
                        <select id="age" class="form-select">
                            <option value="">Age minimum</option>
                            <option>Tout public</option>
                            <option>5</option>
                            <option>10</option>
                            <option>12</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="statut" class="form-select">
                            <option value="">Statut</option>
                            <option>Actif</option>
                            <option>Maintenance</option>
                            <option>Fermé</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="tri" class="form-select">
                            <option value="">Trier par</option>
                            <option>Nom(A-Z)</option>
                            <option>Récent</option>
                        </select>
                    </div>
                </div>
            </div>
        </section>
        <section class="container py-5">
            <div class="row" id="liste-attractions">

                <?php foreach ($attractions as $attraction): ?>

                    <div class="col-md-4">

                        <div class="card h-100 shadow">

                            <img src="<?= $attraction['image']; ?>"
                                class="card-img-top"
                                alt="<?= $attraction['nom']; ?>">


                            <div class="card-body">
                                <h5 class="card-title">
                                    <?= $attraction['jetons_requis']; ?> Jetons
                                </h5>
                                <h5 class="card-title">
                                    <?= $attraction['nom']; ?>
                                </h5>


                                <p class="card-text">
                                    <?= substr($attraction['description'], 0, 50); ?>...
                                </p>


                                <p>
                                    Type : <?= $attraction['type']; ?>
                                </p>
                                <p>
                                    <?php if ($attraction["age_min"] == 0): ?>

                                        Tout public

                                    <?php else: ?>

                                        Dès <?= $attraction["age_min"] ?> an<?= $attraction["age_min"] > 1 ? "s" : "" ?>

                                    <?php endif; ?>
                                </p>

                                <p>
                                    Places disponibles :
                                    <?= $attraction['places_dispo']; ?>
                                </p>


                                <p>

                                    <?php if (strtolower($attraction['statut']) === 'actif'): ?>
                                        <span class="badge bg-success">Actif</span>
                                    <?php elseif (strtolower($attraction['statut']) === 'maintenance'): ?>
                                        <span class="badge bg-warning text-dark">Maintenance</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Fermé</span>
                                    <?php endif; ?>
                                </p>
                                <a href="reservation.php?id=<?= $attraction['id']; ?>"
                                    class="btn btn-primary w-100">
                                    Réserver
                                </a>
                            </div>

                        </div>

                    </div>


                <?php endforeach; ?>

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
                                <a href="#" class="text-white text-decoration-none">
                                    Réserver
                                </a>
                            </li>

                            <li>
                                <a href="#" class="text-white text-decoration-none">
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
    </footer>
    <script src="./recherche.js" defer></script>
</body>

</html>