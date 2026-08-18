<?php

include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 0);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPmailer/src/Exception.php';
require 'PHPmailer/src/PHPMailer.php';
require 'PHPmailer/src/SMTP.php';

session_start();
$erreur = "";
$success = "";
$attraction = null;
$plages = [];
$date_selectionnee = null;
$jour_selectionne = null;
$nombre_personnes_affiche = 1;
$planning = [];

if (isset($_GET['id'])) {

    $id_attraction = $_GET['id'];
    $sql = "SELECT * FROM attraction WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_attraction]);

    $attraction = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($attraction) {

        $sql = "SELECT jour_semaine, heure_debut, heure_fin
                FROM plage_horaire
                WHERE attraction_id = ?
                ORDER BY heure_debut";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_attraction]);

        $toutesLesPlages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $ordreJours = [
            "lundi",
            "mardi",
            "mercredi",
            "jeudi",
            "vendredi",
            "samedi",
            "dimanche"
        ];

        foreach ($ordreJours as $jourOrdre) {
            $planning[$jourOrdre] = [];
        }

        foreach ($toutesLesPlages as $p) {
            $planning[$p['jour_semaine']][] =
                substr($p['heure_debut'], 0, 5) . " - " . substr($p['heure_fin'], 0, 5);
        }
    }

    if (isset($_POST['nombre_personnes'])) {
        $nombre_personnes_affiche = (int) $_POST['nombre_personnes'];
        if ($nombre_personnes_affiche < 1) {
            $nombre_personnes_affiche = 1;
        }
    }

    if (isset($_POST['date']) && !isset($_POST['action'])) {

        $date_selectionnee = $_POST['date'];

        $_SESSION['date_reservation'] = $date_selectionnee;

        $date = new DateTime($date_selectionnee);

        $jour = $date->format('N');

        $jours = [
            1 => "lundi",
            2 => "mardi",
            3 => "mercredi",
            4 => "jeudi",
            5 => "vendredi",
            6 => "samedi",
            7 => "dimanche"
        ];

        $jour_selectionne = $jours[$jour];

        $sql = "SELECT * 
                FROM plage_horaire
                WHERE attraction_id = ?
                AND jour_semaine = ?
                AND places_restantes > 0";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $id_attraction,
            $jour_selectionne
        ]);

        $plages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    if (isset($_POST['action'])) {

        $id_attraction = $_POST['id_attraction'];
        if (strtolower($attraction['statut']) !== 'actif') {
            $_SESSION['erreur'] = "Cette attraction n'est pas disponible à la réservation actuellement.";
            header("Location: reservation.php?id=" . $id_attraction);
            exit();
        }
        $nombre_personnes = filter_var($_POST['nombre_personnes'] ?? null, FILTER_VALIDATE_INT);

        if (
            empty($_POST['creneau']) ||
            empty($_SESSION['date_reservation']) ||
            $nombre_personnes === false ||
            $nombre_personnes < 1
        ) {
            $_SESSION['erreur'] = "Veuillez choisir une date, un créneau et un nombre de personnes valide.";
            header("Location: reservation.php?id=" . $id_attraction);
            exit();
        }

        $action = $_POST['action'];

        $user_id = $_SESSION['id'];

        $plage_id = $_POST['creneau'];

        $date_reservation = $_SESSION['date_reservation'];

        $sql = "SELECT jetons_requis 
                FROM attraction 
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $id_attraction
        ]);

        $infoAttraction = $stmt->fetch(PDO::FETCH_ASSOC);

        $jetons_requis = $infoAttraction['jetons_requis'] * $nombre_personnes;

        $messageOffre = "";
        $sql = "SELECT *
        FROM offre
        WHERE statut='active'";

        $stmt = $pdo->query($sql);

        $offres = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($offres as $offre) {

            if ($nombre_personnes >= $offre['quantite_achetee']) {

                if ($offre['type'] == "gratuit") {


                    $nbPromotions = floor(
                        $nombre_personnes /
                            ($offre['quantite_achetee'] + $offre['quantite_offerte'])
                    );


                    $placesOffertes =
                        $nbPromotions * $offre['quantite_offerte'];


                    $placesPayantes =
                        $nombre_personnes - $placesOffertes;

                    $jetons_requis =
                        $placesPayantes * $infoAttraction['jetons_requis'];

                    $messageOffre =
                        "🎁 L'offre <strong>{$offre['nom']}</strong> a été appliquée. "
                        . "{$placesOffertes} place(s) offerte(s).";

                    break;
                }

                if ($offre['type'] == "reduction") {

                    $jetons_requis = $jetons_requis -
                        ($jetons_requis * $offre['pourcentage_reduction'] / 100);

                    $jetons_requis = floor($jetons_requis);

                    $messageOffre =
                        "💸 L'offre <strong>{$offre['nom']}</strong> a été appliquée.";

                    break;
                }
            }
        }
        try {

            $pdo->beginTransaction();

            $sql = "SELECT places_restantes 
                    FROM plage_horaire
                    WHERE id = ?
                    FOR UPDATE";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $plage_id
            ]);

            $plage = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$plage || $plage['places_restantes'] < $nombre_personnes) {

                throw new Exception("Pas assez de places disponibles.");
            }

            $statut = "non_confirmee";

            if ($action == "payer") {

                $sql = "SELECT jetons 
                        FROM utilisateur
                        WHERE id = ?
                        FOR UPDATE";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $user_id
                ]);

                $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($utilisateur['jetons'] < $jetons_requis) {

                    throw new Exception("Vous n'avez pas assez de jetons.");
                }

                $sql = "UPDATE utilisateur
                        SET jetons = jetons - ?
                        WHERE id = ?";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $jetons_requis,
                    $user_id
                ]);

                $statut = "confirmee";
            }

            $sql = "INSERT INTO reservation
            (
            utilisateur_id,
            attraction_id,
            plage_id,
            date_reservation,
            nombre_personnes,
            statut
            )
            VALUES(?,?,?,?,?,?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $user_id,
                $id_attraction,
                $plage_id,
                $date_reservation,
                $nombre_personnes,
                $statut
            ]);
            $id_reservation = $pdo->lastInsertId();
            $sql = "UPDATE plage_horaire
                    SET places_restantes = places_restantes - ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $nombre_personnes,
                $plage_id
            ]);

            $pdo->commit();

            $sql = "SELECT email 
                    FROM utilisateur 
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $user_id
            ]);

            $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

            $email = $utilisateur['email'];

            if ($statut == "confirmee") {

                $message = "Votre réservation est confirmée. Les jetons ont été débités.";
            } else {

                $message = "Votre réservation est enregistrée et en attente de paiement.";
            }

            try {

                $mail = new PHPMailer(true);

                $mail->CharSet = 'UTF-8';

                $mail->isSMTP();

                $mail->Host = 'smtp.gmail.com';

                $mail->SMTPAuth = true;

                $mail->Username = 'parcattraction0@gmail.com';

                $mail->Password = 'oadf avcg kuwt icuv';

                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

                $mail->Port = 587;

                $mail->setFrom(
                    'parcattraction0@gmail.com',
                    'Wonderland'
                );

                $mail->addAddress($email);

                $mail->isHTML(true);

                $mail->Subject = "Réservation WonderLand";

                $mail->Body = "

                <h2>WonderLand</h2>

                <p>Bonjour,</p>

                <p>$message</p>

                <p>
                <strong>Attraction :</strong>
                {$attraction['nom']}
                </p>

                <p>
                <strong>Date :</strong>
                $date_reservation
                </p>

                <p>
                <strong>Personnes :</strong>
                $nombre_personnes
                </p>
                
                <p>
Merci de confirmer votre réservation avec votre signature :
</p>

<p>

<a href='https://parcattraction.free.je/signature_reservation.php?id=" . $id_reservation . "'
style='
background:#198754;
color:white;
padding:10px 15px;
border-radius:5px;
text-decoration:none;
'>

Signer ma réservation

</a>

</p>
                 </p>
                <p>
                Merci et bonne visite !
                </p>

                
                ";
                if (!empty($messageOffre)) {
                    $mail->Body .= "<p style='color:green; font-weight:bold;'>$messageOffre</p>";
                }
                $mail->Body .= "

                <p>

                Merci et bonne visite !

                </p>

                 ";
                $mail->send();
            } catch (Exception $e) {

                $erreur = "Impossible d'envoyer l'e-mail de confirmation.";
            }

            if ($statut == "confirmee") {

                $_SESSION['success'] =
                    "Réservation confirmée. Les jetons ont été débités.";
                if (!empty($messageOffre)) {

                    $_SESSION['success'] .= "<br>" . $messageOffre;
                }
            } else {

                $_SESSION['success'] =
                    "Réservation enregistrée. Vous pourrez payer plus tard.";
            }

            header(
                "Location: reservation.php?id=" . $id_attraction
            );

            exit();
        } catch (Exception $e) {

            if ($pdo->inTransaction()) {

                $pdo->rollBack();
            }

            $_SESSION['erreur'] = $e->getMessage();

            header(
                "Location: reservation.php?id=" . $id_attraction
            );

            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styleins.css">
</head>

<body>
    <?php if (isset($_SESSION['id'])): ?>

        <?php if (!$attraction): ?>

            <main>
                <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="card p-4 shadow text-center" style="width:400px;">

                        <h2 class="mb-3">
                            Aucune attraction sélectionnée
                        </h2>

                        <p>
                            Veuillez choisir une attraction avant de réserver.
                        </p>

                        <a href="attractions.php" class="btn btn-primary">
                            Voir les attractions
                        </a>

                    </div>
                </div>
            </main>

        <?php elseif (strtolower($attraction['statut']) !== 'actif'): ?>

            <main>
                <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="card p-4 shadow text-center" style="width:400px;">

                        <?php if (strtolower($attraction['statut']) === 'maintenance'): ?>

                            <h2 class="mb-3">Attraction en maintenance</h2>

                            <p>
                                "<?= htmlspecialchars($attraction['nom']); ?>" est actuellement en maintenance. Réservation temporairement indisponible.
                            </p>

                        <?php else: ?>

                            <h2 class="mb-3">Attraction fermée</h2>

                            <p>
                                "<?= htmlspecialchars($attraction['nom']); ?>" est actuellement fermée. Réservation impossible.
                            </p>

                        <?php endif; ?>

                        <a href="attractions.php" class="btn btn-primary">
                            Voir les autres attractions
                        </a>

                    </div>
                </div>
            </main>

        <?php else: ?>
            <main class="d-flex justify-content-center align-items-start" style="min-height: 100vh; padding: 40px 0; overflow-y: auto;">
                <div class="container">
                    <div class="card p-4 shadow" style="width:500px; margin:auto; border-radius: 10px;">

                        <h1 class="mt-1 mb-3">Réservation</h1>

                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success">
                                <?= $_SESSION['success']; ?>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['erreur'])): ?>
                            <div class="alert alert-danger">
                                <?= $_SESSION['erreur']; ?>
                            </div>
                            <?php unset($_SESSION['erreur']); ?>
                        <?php endif; ?>
                        <form method="post">
                            <input type="hidden" name="id_attraction" value="<?= $attraction['id']; ?>">

                            <div class="mb-2">
                                <label class="form-label">Attraction</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($attraction['nom']); ?>" readonly>
                            </div>

                            <div class="mb-2">
                                <label class="form-label">Nombre de personnes</label>
                                <input type="number" class="form-control" name="nombre_personnes" value="<?= $nombre_personnes_affiche; ?>" min="1">
                            </div>

                            <div class="alert alert-info">
                                Prix :
                                <?= $attraction['jetons_requis']; ?>
                                jeton(s) par personne
                                <br>
                                Total selon le nombre de personnes sélectionné.
                            </div>

                            <div class="alert alert-secondary">
                                <strong>Horaires de l'attraction :</strong>
                                <p class="mb-0 mt-1">
                                    <?php
                                    $lignesPlanning = [];
                                    foreach ($planning as $jourNom => $horaires) {
                                        if (count($horaires) > 0) {
                                            $lignesPlanning[] = ucfirst($jourNom) . " : " . implode(", ", $horaires);
                                        }
                                    }
                                    echo count($lignesPlanning) > 0
                                        ? implode(" <br> ", $lignesPlanning)
                                        : "Aucun horaire renseigné pour cette attraction.";
                                    ?>
                                </p>
                            </div>

                            <div class="mb-2">
                                <label class="form-label">Date</label>
                                <input type="date"
                                    class="form-control"
                                    name="date"
                                    value="<?= $date_selectionnee ?? $_SESSION['date_reservation'] ?? ''; ?>"
                                    min="<?= date('Y-m-d'); ?>"
                                    onchange="this.form.submit()">
                            </div>

                            <div class="mb-2">
                                <?php if ($jour_selectionne): ?>
                                    <label class="form-label">
                                        Créneaux disponibles le <?= ucfirst($jour_selectionne); ?>
                                    </label>
                                <?php else: ?>
                                    <label class="form-label">Créneau</label>
                                <?php endif; ?>
                                <select class="form-select" name="creneau">
                                    <?php if (count($plages) == 0): ?>
                                        <option>Aucun créneau disponible</option>
                                    <?php else: ?>
                                        <?php foreach ($plages as $plage): ?>
                                            <option value="<?= $plage['id']; ?>">
                                                <?= ucfirst($jour_selectionne); ?> · <?= substr($plage['heure_debut'], 0, 5); ?> - <?= substr($plage['heure_fin'], 0, 5); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="mb-2">
                                <a href="attractions.php" class="connex">Retour aux attractions</a>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="action" value="enregistrer" class="btn btn-warning">Enregistrer</button>
                                <button type="submit" name="action" value="payer" class="btn btn-success">🎟Payer</button>
                            </div>

                        </form>
                    </div>
                </div>
            </main>
        <?php endif; ?>
    <?php else: ?>

        <main>
            <div class="position-absolute top-50 start-50 translate-middle">
                <div class="card p-4 shadow text-center" style="width:400px;">

                    <h2 class="mb-3">Réservation impossible</h2>

                    <p>
                        Vous devez être connecté pour effectuer une réservation.
                    </p>

                    <a href="connexion.php" class="btn btn-primary">
                        Se connecter
                    </a>

                    <a href="index.php" class="btn btn-secondary mt-2">
                        Retour à l'accueil
                    </a>

                </div>
            </div>

        </main>

    <?php endif; ?>
</body>

</html>