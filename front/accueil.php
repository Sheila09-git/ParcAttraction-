<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Wonderland — Parc d'Attractions</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet" />


    <style>
        body {
            background-color: #1b1035;
            color: #f5f0ff;
        }

        .navbar,
        .card {
            background-color: #2d1b4e t;
        }

        .text-or {
            color: #e8b85c;
        }

        .btn-wonderland {
            background-color: #e8b85c;
            color: #1b1035;
            font-weight: bold;
            border: none;
        }

        .btn-wonderland:hover {
            background-color: #ff7cae;
            color: #1b1035;
        }

        .hero {
            padding: 100px 0;
            text-align: center;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold text-or" href="#">Wonderland</a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Nos Attractions</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#">Réserver</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Communautés</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#">Forum</a></li>
                </ul>
                <a href="#" class="btn btn-outline-light me-2">Me connecter</a>
                <a href="#" class="btn btn-wonderland">Billets</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <h1 class="display-3 fw-bold">
                Entrez dans un monde <span class="text-or">merveilleux</span>
            </h1>
            <p class="lead mt-3">
                Réservez votre journée à Wonderland et laissez-vous porter vers des
                mondes extraordinaires.
            </p>
            <a href="#" class="btn btn-wonderland btn-lg mt-3">Découvrir le parc</a>
        </div>
    </section>

    <div class="container mb-5" style="margin-top: -60px">
        <div class="card shadow-lg p-4 mx-auto" style="max-width: 900px">
            <ul class="nav nav-tabs mb-3">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Billets & Attractions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Groupes & Sorties</a>
                </li>
            </ul>

            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Sélectionnez vos dates</label>
                    <input type="date" class="form-control" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">Attraction</label>
                    <select class="form-select">
                        <option>Toutes les attractions</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Visiteurs</label>
                    <input type="number" class="form-control" value="2" min="1" />
                </div>
                <div class="col-md-2">
                    <a href="#" class="btn btn-wonderland w-100">Réserver</a>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>