<?php

function getMeilleureAttractionMois($pdo)
{

    $sql = "SELECT 
        a.id,
        a.nom,
        a.description,
        a.image,
        COUNT(r.id) AS total_reservations

    FROM reservation r

    JOIN attraction a
    ON r.attraction_id = a.id

    WHERE MONTH(r.date_reservation) = MONTH(CURRENT_DATE())

    AND YEAR(r.date_reservation) = YEAR(CURRENT_DATE())

    GROUP BY a.id

    ORDER BY total_reservations DESC

    LIMIT 1
    ";


    $stmt = $pdo->query($sql);


    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function getAffluenceAttractions($pdo)
{

    $sql = "SELECT 
        a.nom,
        DAYNAME(r.date_reservation) AS jour,
        COUNT(r.id) AS total

    FROM reservation r

    JOIN attraction a
    ON r.attraction_id = a.id

    GROUP BY a.nom, jour

    ORDER BY a.nom, FIELD(
        jour,
        'Lundi',
        'Mardi',
        'Mercredi',
        'Jeudi',
        'Vendredi',
        'Samedi',
        'Dimanche'
    )
    ";


    $stmt = $pdo->query($sql);


    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
