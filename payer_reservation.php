<?php

include "db.php";

session_start();


if (!isset($_SESSION['id'])) {

    header("Location: connexion.php");
    exit();
}


if (isset($_GET['id'])) {


    $reservation_id = $_GET['id'];

    $user_id = $_SESSION['id'];



    try {


        $pdo->beginTransaction();



        // Récupération réservation

        $sql = "
        SELECT 
        reservation.*,
        attraction.jetons_requis

        FROM reservation

        INNER JOIN attraction

        ON reservation.attraction_id = attraction.id

        WHERE reservation.id=?
        AND reservation.utilisateur_id=?
        ";



        $stmt = $pdo->prepare($sql);


        $stmt->execute([

            $reservation_id,
            $user_id

        ]);



        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);



        if (!$reservation) {

            throw new Exception(
                "Réservation introuvable."
            );
        }



        if ($reservation['statut'] == "confirmee") {


            throw new Exception(
                "Cette réservation est déjà payée."
            );
        }




        // Calcul des jetons

        $jetons =
            $reservation['jetons_requis']
            *
            $reservation['nombre_personnes'];





        // Vérifier solde utilisateur

        $sql = "
        SELECT jetons
        FROM utilisateur
        WHERE id=?
        FOR UPDATE
        ";



        $stmt = $pdo->prepare($sql);


        $stmt->execute([
            $user_id
        ]);



        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);




        if ($utilisateur['jetons'] < $jetons) {


            throw new Exception(
                "Vous n'avez pas assez de jetons."
            );
        }





        // Retrait jetons

        $sql = "
        UPDATE utilisateur

        SET jetons = jetons - ?

        WHERE id=?
        ";



        $stmt = $pdo->prepare($sql);



        $stmt->execute([

            $jetons,
            $user_id

        ]);







        // Confirmation réservation

        $sql = "
        UPDATE reservation

        SET statut='confirmee'

        WHERE id=?
        ";



        $stmt = $pdo->prepare($sql);


        $stmt->execute([

            $reservation_id

        ]);




        $pdo->commit();




        $_SESSION['success'] =
            "Paiement effectué. Votre réservation est confirmée.";
    } catch (Exception $e) {


        if ($pdo->inTransaction()) {

            $pdo->rollBack();
        }


        $_SESSION['success'] = $e->getMessage();
    }
}


header("Location: profil.php");

exit();
