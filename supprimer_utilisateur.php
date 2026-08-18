<?php

session_start();

require "db.php";

require "PHPMailer/src/Exception.php";
require "PHPMailer/src/PHPMailer.php";
require "PHPMailer/src/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


if (!isset($_SESSION['id']) || $_SESSION['role'] !== "admin") {
    header("Location: connexion.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $id = $_POST['id'] ?? null;
    $raison = trim($_POST['raison'] ?? "");


    if (!$id) {
        header("Location: utilisateurs.php?erreur=id_manquant");
        exit;
    }


    try {


        $stmt = $pdo->prepare(
            "SELECT nom, prenom, email FROM utilisateur WHERE id = ?"
        );

        $stmt->execute([$id]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);


        if (!$utilisateur) {
            header("Location: utilisateurs.php?erreur=introuvable");
            exit;
        }


        $pdo->beginTransaction();


        $stmt = $pdo->prepare(
            "DELETE FROM participant 
             WHERE reservation_id IN 
             (SELECT id FROM reservation WHERE utilisateur_id = ?)"
        );
        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM reservation WHERE utilisateur_id = ?"
        );
        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM ticket WHERE utilisateur_id = ?"
        );
        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM avis WHERE utilisateur_id = ?"
        );
        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM forum_message WHERE utilisateur_id = ?"
        );
        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM forum_sujet WHERE utilisateur_id = ?"
        );
        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "SELECT id FROM communaute WHERE createur_id = ?"
        );
        $stmt->execute([$id]);

        $communautes = $stmt->fetchAll(PDO::FETCH_COLUMN);


        foreach ($communautes as $communaute_id) {


            $stmt = $pdo->prepare(
                "DELETE FROM communaute_sortie_inscrit 
                 WHERE sortie_id IN 
                 (SELECT id FROM communaute_sortie WHERE communaute_id = ?)"
            );

            $stmt->execute([$communaute_id]);


            $stmt = $pdo->prepare(
                "DELETE FROM communaute_sortie 
                 WHERE communaute_id = ?"
            );

            $stmt->execute([$communaute_id]);


            $stmt = $pdo->prepare(
                "DELETE FROM communaute_vote_choix
                 WHERE vote_id IN
                 (SELECT id FROM communaute_vote WHERE communaute_id = ?)"
            );

            $stmt->execute([$communaute_id]);


            $stmt = $pdo->prepare(
                "DELETE FROM communaute_vote 
                 WHERE communaute_id = ?"
            );

            $stmt->execute([$communaute_id]);


            $stmt = $pdo->prepare(
                "DELETE FROM communaute_membre 
                 WHERE communaute_id = ?"
            );

            $stmt->execute([$communaute_id]);


            $stmt = $pdo->prepare(
                "DELETE FROM communaute 
                 WHERE id = ?"
            );

            $stmt->execute([$communaute_id]);
        }


        $stmt = $pdo->prepare(
            "DELETE FROM communaute_membre WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM communaute_sortie_inscrit WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM communaute_vote_choix WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM communaute_vote WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM newsletter_abonne WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM concours_photo WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);


        $stmt = $pdo->prepare(
            "DELETE FROM utilisateur WHERE id = ?"
        );

        $stmt->execute([$id]);


        $pdo->commit();



        $mail = new PHPMailer(true);


        try {

            $mail->isSMTP();

            $mail->Host = "smtp.gmail.com";

            $mail->SMTPAuth = true;

            $mail->Username = "parcattraction0@gmail.com";

            $mail->Password = "oadf avcg kuwt icuv";

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

            $mail->Port = 587;


            $mail->setFrom(
                "parcattraction0@gmail.com",
                "WonderLand"
            );


            $mail->addAddress(
                $utilisateur['email'],
                $utilisateur['prenom'] . " " . $utilisateur['nom']
            );


            $mail->isHTML(true);


            $mail->Subject = "Suppression de votre compte WonderLand";


            $mail->Body = "

            Bonjour {$utilisateur['prenom']},

            <br><br>

            Votre compte WonderLand a été supprimé par un administrateur.

            <br><br>

            Motif :
            {$raison}

            <br><br>

            Cordialement,
            <br>
            L'équipe WonderLand

            ";


            $mail->send();
        } catch (Exception $e) {
        }


        header("Location: utilisateurs.php?success=supprime");
        exit;
    } catch (Exception $e) {


        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }


        die("Erreur : " . $e->getMessage());
    }
}
