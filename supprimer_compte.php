<?php

session_start();

require "db.php";


if (!isset($_SESSION["id"])) {

        header("Location: connexion.php");
        exit();
}


$id = $_SESSION["id"];


try {


        $pdo->beginTransaction();


        $stmt = $pdo->prepare(
                "DELETE FROM participant 
         WHERE reservation_id IN 
         (SELECT id FROM reservation WHERE utilisateur_id = ?)"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM reservation 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM ticket 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM avis 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM forum_message 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM forum_sujet 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM communaute_sortie_inscrit 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM communaute_vote_choix 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM communaute_vote 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM communaute_membre 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM newsletter_abonne 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "DELETE FROM concours_photo 
         WHERE utilisateur_id = ?"
        );

        $stmt->execute([$id]);



        $stmt = $pdo->prepare(
                "SELECT id FROM communaute 
         WHERE createur_id = ?"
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
                "DELETE FROM utilisateur 
         WHERE id = ?"
        );

        $stmt->execute([$id]);



        $pdo->commit();



        session_destroy();


        header("Location: connexion.php");
        exit();
} catch (Exception $e) {


        if ($pdo->inTransaction()) {

                $pdo->rollBack();
        }


        $_SESSION["erreur"] = "Une erreur est survenue.";


        header("Location: profil.php");
        exit();
}
