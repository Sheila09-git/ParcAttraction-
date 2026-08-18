<?php

session_start();

require "db.php";

require "PHPMailer/src/Exception.php";
require "PHPMailer/src/PHPMailer.php";
require "PHPMailer/src/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {

    header("Location: connexion.php");
    exit();
}



if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $id = $_POST["id"] ?? null;



    if (!$id) {

        header("Location: utilisateurs.php?erreur=id_manquant");
        exit();
    }



    try {


        $stmt = $pdo->prepare(
            "SELECT nom, prenom, email 
             FROM utilisateur 
             WHERE id = ?"
        );

        $stmt->execute([$id]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);



        if (!$utilisateur) {

            header("Location: utilisateurs.php?erreur=introuvable");
            exit();
        }



        $stmt = $pdo->prepare(
            "UPDATE utilisateur
             SET statut = 'actif',
                 raison_blocage = NULL
             WHERE id = ?"
        );


        $stmt->execute([$id]);



        $mail = new PHPMailer(true);



        try {


            $mail->isSMTP();

            $mail->Host = "smtp.gmail.com";

            $mail->SMTPAuth = true;

            $mail->Username = "parcattraction0@gmail.com";

            $mail->Password = "TON_MOT_DE_PASSE_APPLICATION";

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

            $mail->Port = 587;



            $mail->setFrom(
                "parcattraction0@gmail.com",
                "WonderLand"
            );



            $mail->addAddress(
                $utilisateur["email"],
                $utilisateur["prenom"] . " " . $utilisateur["nom"]
            );



            $mail->isHTML(true);



            $mail->Subject = "Réactivation de votre compte WonderLand";



            $mail->Body = "

            Bonjour {$utilisateur['prenom']},

            <br><br>

            Votre compte WonderLand a été réactivé.

            <br><br>

            Vous pouvez maintenant vous connecter à votre compte.

            <br><br>

            Cordialement,

            <br>

            L'équipe WonderLand

            ";



            $mail->send();
        } catch (Exception $e) {
        }



        header(
            "Location: utilisateurs.php?success=debloque"
        );

        exit();
    } catch (Exception $e) {


        die("Erreur : " . $e->getMessage());
    }
}
