<?php

session_start();

require "db.php";

require "PHPMailer/src/Exception.php";
require "PHPMailer/src/PHPMailer.php";
require "PHPMailer/src/SMTP.php";


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



if (!isset($_SESSION["id"]) || $_SESSION["role"] != "admin") {

    header("Location: connexion.php");
    exit();
}



if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $objet = trim($_POST["objet"] ?? "");

    $message = trim($_POST["message"] ?? "");



    if (empty($objet) || empty($message)) {

        header("Location: newsletter_admin.php?erreur=champs");
        exit();
    }



    $stmt = $pdo->query(
        "SELECT email 
         FROM newsletter_abonne"
    );


    $abonnes = $stmt->fetchAll(PDO::FETCH_ASSOC);



    foreach ($abonnes as $abonne) {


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
                $abonne["email"]
            );



            $mail->isHTML(true);



            $mail->Subject = $objet;



            $mail->Body = "

            <h2>WonderLand</h2>

            <p>

            " . nl2br(htmlspecialchars($message)) . "

            </p>

            <br>

            <p>

            L'équipe WonderLand

            </p>

            ";



            $mail->send();
        } catch (Exception $e) {
        }
    }



    header(
        "Location: newsletter_admin.php?success=envoye"
    );

    exit();
}
