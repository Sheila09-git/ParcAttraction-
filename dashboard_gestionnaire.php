<?php
session_start();
include "db.php";

if ($_SESSION['role'] != 'gestionnaire') {
    header("Location: connexion.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des jetons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styledash.css">
</head>

<body>

    <div class="container mt-5">
        <div class="text-center mb-5">

            <h1 class="titre">

                WonderLand

            </h1>

            <p>

                Gestion du guichet

            </p>

        </div>

        <h2>🎟 Gestion des jetons</h2>
        <?php if (isset($_SESSION['success'])): ?>

            <div class="alert alert-success alert-dismissible fade show" role="alert">

                <?= $_SESSION['success']; ?>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>

            </div>

            <?php unset($_SESSION['success']); ?>

        <?php endif; ?>


        <?php if (isset($_SESSION['error'])): ?>

            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                <?= $_SESSION['error']; ?>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>

            </div>

            <?php unset($_SESSION['error']); ?>

        <?php endif; ?>

        <div class="row">

            <div class="col-md-6">

                <h4>Ajouter des jetons</h4>

                <form action="ajouter_jetons.php" method="post">

                    <input
                        type="email"
                        name="email"
                        class="form-control mb-3"
                        placeholder="Email du client"
                        required>

                    <input
                        type="number"
                        name="nombre"
                        class="form-control mb-3"
                        placeholder="Nombre de jetons"
                        required>

                    <button class="btn btn-success">
                        Ajouter
                    </button>

                </form>

            </div>

            <div class="col-md-6">

                <h4>Retirer des jetons</h4>

                <form action="retirer_jetons.php" method="post">

                    <input
                        type="email"
                        name="email"
                        class="form-control mb-3"
                        placeholder="Email du client"
                        required>

                    <input
                        type="number"
                        name="nombre"
                        class="form-control mb-3"
                        placeholder="Nombre de jetons"
                        required>

                    <button class="btn btn-danger">
                        Retirer
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>

</html>