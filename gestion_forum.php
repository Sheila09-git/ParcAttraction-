<?php

session_start();
require "db.php";

if (!isset($_SESSION["id"]) || $_SESSION["role"] != "admin") {

    header("Location: connexion.php");
    exit;
}
$sql = "SELECT forum_sujet.*,
               utilisateur.nom,
               utilisateur.prenom
        FROM forum_sujet
        INNER JOIN utilisateur
        ON forum_sujet.utilisateur_id = utilisateur.id
        ORDER BY forum_sujet.date_creation DESC";

$stmt = $pdo->query($sql);

$sujets = $stmt->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["supprimer_message"])) {

        $id_message = (int) $_POST["supprimer_message"];

        $sql = "DELETE FROM forum_message
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$id_message]);

        header("Location: gestion_forum.php");
        exit;
    }
}


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>forum</title>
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

            <h1 class="mb-4">
                🛠️ Gestion du forum
            </h1>

            <?php foreach ($sujets as $sujet): ?>

                <div class="card shadow-sm mb-5">

                    <div class="card-body">

                        <h3>

                            <?= htmlspecialchars($sujet["titre"]) ?>

                        </h3>

                        <p class="text-muted">

                            Créé par

                            <strong>

                                <?= htmlspecialchars($sujet["prenom"] . " " . $sujet["nom"]) ?>

                            </strong>

                            le

                            <?= date("d/m/Y H:i", strtotime($sujet["date_creation"])) ?>

                        </p>

                        <hr>

                        <p>

                            <?= nl2br(htmlspecialchars($sujet["contenu"])) ?>

                        </p>
                        <?php

                        $sql = "SELECT forum_message.*,
               utilisateur.nom,
               utilisateur.prenom
        FROM forum_message
        INNER JOIN utilisateur
        ON forum_message.utilisateur_id = utilisateur.id
        WHERE sujet_id = ?
        ORDER BY forum_message.date_creation ASC";

                        $stmt = $pdo->prepare($sql);

                        $stmt->execute([$sujet["id"]]);

                        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        ?>

                        <h5 class="mt-4">

                            💬 Réponses

                        </h5>
                        <?php if (empty($messages)): ?>

                            <div class="alert alert-info">

                                Aucune réponse.

                            </div>

                        <?php endif; ?>
                        <?php foreach ($messages as $message): ?>

                            <div class="border rounded p-3 mb-3">

                                <strong>

                                    <?= htmlspecialchars($message["prenom"] . " " . $message["nom"]) ?>

                                </strong>

                                <br>

                                <small class="text-muted">

                                    <?= date("d/m/Y H:i", strtotime($message["date_creation"])) ?>

                                </small>

                                <hr>

                                <p>

                                    <?= nl2br(htmlspecialchars($message["contenu"])) ?>

                                </p>
                                <button
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#supprimerMessage<?= $message["id"] ?>">

                                    🗑️ Supprimer

                                </button>
                                <div class="modal fade"
                                    id="supprimerMessage<?= $message["id"] ?>"
                                    tabindex="-1">

                                    <div class="modal-dialog">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h5 class="modal-title">

                                                    Confirmation

                                                </h5>

                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal">
                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                Êtes-vous sûr de vouloir supprimer ce message ?

                                                <br><br>

                                                <strong>

                                                    Cette action est irréversible.

                                                </strong>

                                            </div>

                                            <div class="modal-footer">

                                                <button
                                                    type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal">

                                                    Annuler

                                                </button>

                                                <form method="POST">

                                                    <input
                                                        type="hidden"
                                                        name="supprimer_message"
                                                        value="<?= $message["id"] ?>">

                                                    <button
                                                        class="btn btn-danger">

                                                        Supprimer

                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>

                </div>
            <?php endforeach; ?>


        </main>
    </div>
</body>

</html>