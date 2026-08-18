<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: connexion.php");
    exit();
}

require "db.php";

$attraction_id = $_POST['attraction_id'] ?? '';
$jour          = $_POST['jour'] ?? '';
$heure_debut   = $_POST['heure_debut'] ?? '';
$heure_fin     = $_POST['heure_fin'] ?? '';
$capacite      = $_POST['capacite'] ?? '';

if ($attraction_id === '' || $jour === '' || $heure_debut === '' || $heure_fin === '' || $capacite === '') {
    header("Location: crudattractions.php?error=champs_vides_plage");
    exit();
}

$joursValides = ["lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi", "dimanche"];
if (!in_array($jour, $joursValides)) {
    header("Location: crudattractions.php?error=jour_invalide");
    exit();
}

$stmt = $pdo->prepare("SELECT id FROM attraction WHERE id = ?");
$stmt->execute([$attraction_id]);
if ($stmt->rowCount() === 0) {
    header("Location: crudattractions.php?error=id_invalide");
    exit();
}

if (!ctype_digit((string)$capacite) || (int)$capacite <= 0) {
    header("Location: crudattractions.php?error=valeur_invalide_plage");
    exit();
}

if (strtotime($heure_fin) <= strtotime($heure_debut)) {
    header("Location: crudattractions.php?error=horaire_invalide");
    exit();
}

$sql = "SELECT *
        FROM plage_horaire
        WHERE attraction_id = ?
        AND jour_semaine = ?
        AND heure_debut = ?
        AND heure_fin = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$attraction_id, $jour, $heure_debut, $heure_fin]);

if ($stmt->rowCount() > 0) {
    header("Location: crudattractions.php?error=creneau_existant");
    exit();
}


$sql = "INSERT INTO plage_horaire
(
jour_semaine,
heure_debut,
heure_fin,
capacite_max,
places_restantes,
attraction_id
)
VALUES(?,?,?,?,?,?)";

$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([
        $jour,
        $heure_debut,
        $heure_fin,
        $capacite,
        $capacite,
        $attraction_id
    ]);
} catch (PDOException $e) {
    header("Location: crudattractions.php?error=bdd");
    exit();
}

header("Location: crudattractions.php?success=ajout_plage");
exit();
