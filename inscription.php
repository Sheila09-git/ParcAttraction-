<?php
include "db.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPmailer/src/Exception.php';
require 'PHPmailer/src/PHPMailer.php';
require 'PHPmailer/src/SMTP.php';
if (isset($_POST['inscription'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirme_mdp = $_POST['confirme_mdp'];
    $stmt = "SELECT * FROM utilisateur WHERE email = ?";
    $erreurs = [];
    $success = [];
    $requete = $pdo->prepare($stmt);
    $requete->execute([$email]);
    if (empty($nom)) {
        $erreurs[] = "Le nom est obligatoire.";
    }

    if (empty($prenom)) {

        $erreurs[] = "Le prénom est obligatoire.";
    }

    if (empty($email)) {
        $erreurs[] = "L'email est obligatoire.";
    }

    if ($mot_de_passe != $confirme_mdp) {
        $erreurs[] = "Les mots de passe ne correspondent pas.";
    }

    if ($requete->rowCount() > 0) {
        $erreurs[] = "Cet email existe déjà.";
    }
    if (!preg_match("/^[a-zA-Z-' ]*$/", $nom)) {
        $erreurs[] = "Le nom ne doit contenir que des lettres.";
    }
    if (!preg_match("/^[a-zA-Z-' ]*$/", $prenom)) {
        $erreurs[] = "Le prénom ne doit contenir que des lettres.";
    }
    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $erreurs[] = "Le téléphone doit contenir exactement des chiffres.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse email invalide.";
    }
    if (strlen($mot_de_passe) < 8) {
        $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if (!preg_match('/[A-Z]/', $mot_de_passe)) {
        $erreurs[] = "Le mot de passe doit contenir au moins une majuscule.";
    }


    if (!preg_match('/[a-z]/', $mot_de_passe)) {
        $erreurs[] = "Le mot de passe doit contenir au moins une minuscule.";
    }
    if (!preg_match('/[0-9]/', $mot_de_passe)) {
        $erreurs[] = "Le mot de passe doit contenir au moins un chiffre.";
    }

    if (!preg_match('/[\W_]/', $mot_de_passe)) {
        $erreurs[] = "Le mot de passe doit contenir au moins un caractère spécial.";
    }
    if (empty($erreurs)) {

        $mot_de_passe = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $token = bin2hex(random_bytes(32));
        $sql = "INSERT INTO utilisateur
(nom, prenom, email, mobile, mdp_hash,token)
VALUES (? , ?, ?, ?, ? , ?)";
        $requete = $pdo->prepare($sql);

        $requete->execute([
            $nom,
            $prenom,
            $email,
            $mobile,
            $mot_de_passe,
            $token
        ]);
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
            $mail->setFrom('parcattraction0@gmail.com', 'Wonderland');
            $mail->addAddress($email, $prenom . ' ' . $nom);
            $protocole = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
            $domaine = $_SERVER['HTTP_HOST'];
            $lien = $protocole . $domaine . "/verification.php?token=" . $token;
            $mail->isHTML(true);
            $mail->Subject = 'Vérification de votre compte';

            $mail->Body = "
        <h2>Bienvenue au Parc Attraction WonderLand!</h2>

        <p>Bonjour $prenom,</p>

        <p>Merci de vous être inscrit sur notre site.</p>

        <p>Cliquez sur le lien ci-dessous pour activer votre compte :</p>

        <p><a href='$lien'>Vérifier mon compte</a></p>

        <p>Si vous n'êtes pas à l'origine de cette inscription, ignorez cet e-mail.</p>";
            $mail->send();
            $success[] = "Inscription reussie , Veuillez consultez votre boite boite email!";
        } catch (Exception $e) {
            $erreurs[] = "Erreur lors de l'envoie de mail";
        }
    }
    foreach ($erreurs as $erreur) {
        echo '<div class="alert alert-danger">' . $erreur . '</div>';
    }
    foreach ($success as $success) {
        echo '<div class="alert alert-success">' . $success . '</div>';
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styleins.css">
</head>

<body>
    <div class="position-absolute top-50 start-50 translate-middle">
        <div style="width: 500px; height: 650px; background: white; border-radius: 10px; outline: 3px solid black;">
        </div>
    </div>
    <main>
        <div class="position-absolute top-50 start-50 translate-middle">
            <div class="container">
                <div class="card p-4 shadow" style="width:400px; margin:auto;">
                    <h1 class="mt-1" style="margin-bottom: 25px;">Inscription</h1>
                </div>
                <form method="post">
                    <div class=" m-3">
                        <div class="row">
                            <div class="col">
                                <input id="nom" type="text" name="nom" class="form-control " placeholder="Votre nom" required>
                                <br>
                            </div>
                            <div class="col">
                                <input id="prenom" type="text" name="prenom" class="form-control " placeholder="Votre prenom" required>
                                <br>
                            </div>
                        </div>
                        <input id="email" type="email" name="email" class="form-control " placeholder="Mettre votre mail" required>
                        <br>
                        <input id="mobile" type="tel" name="mobile" pattern="[0-9]+" class="form-control " placeholder=" Mobile" required>
                        <br>
                        <input id="mot_de_passe" type="password" name="mot_de_passe" class="form-control " placeholder=" mot de passe" required>
                        <br>
                        <input id="mot_de_passe" type="password" name="confirme_mdp" class="form-control " placeholder="Vérifier mot de passe" required>
                        <br>
                        <div class="mt-2 mb-2 align">

                            <label>Vous avez déjà un compte ?</label><a href="connexion.php" class="connex">Se connecter</a>

                        </div>

                        <br>
                        <input type="submit" name="inscription" class="btn btn-primary veri w-100" value="S'inscrire">
                    </div>
                </form>
            </div>

    </main>
</body>

</html>