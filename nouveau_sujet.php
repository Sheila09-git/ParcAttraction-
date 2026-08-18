<?php

session_start();
require "db.php";

if (!isset($_SESSION['id'])) {

    header("Location: connexion.php");
    exit;
}


$erreurs = [];


if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $titre = trim($_POST["titre"] ?? "");
    $contenu = trim($_POST["contenu"] ?? "");


    if (empty($titre)) {

        $erreurs[] = "Le titre est obligatoire.";
    }


    if (empty($contenu)) {

        $erreurs[] = "Le message est obligatoire.";
    }



    if (empty($erreurs)) {


        $sql = "INSERT INTO forum_sujet 
                (titre, contenu, utilisateur_id)
                VALUES (?, ?, ?)";


        $stmt = $pdo->prepare($sql);


        $stmt->execute([
            $titre,
            $contenu,
            $_SESSION['id']
        ]);


        header("Location: forum.php");
        exit;
    }
}
