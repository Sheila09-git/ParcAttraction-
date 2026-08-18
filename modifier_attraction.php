<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: connexion.php");
    exit;
}

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: crudattractions.php");
    exit;
}

$id = $_POST['id'] ?? null;
$nom = trim($_POST['nom'] ?? '');
$description = trim($_POST['description'] ?? '');
$type = trim($_POST['type'] ?? '');
$statut = trim($_POST['statut'] ?? '');
$jetonsRequis = $_POST['jetons_requis'] ?? null;
$ageMin = $_POST['age_min'] ?? null;
$placesDispo = $_POST['places_dispo'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: crudattractions.php?error=id_invalide");
    exit;
}

if ($nom === '' || $description === '' || $type === '' || $statut === '' || $jetonsRequis === null || $jetonsRequis === '' || $ageMin === null || $ageMin === '' || $placesDispo === null || $placesDispo === '') {
    header("Location: crudattractions.php?error=champs_vides");
    exit;
}

if (!is_numeric($jetonsRequis) || $jetonsRequis < 0 || !is_numeric($ageMin) || $ageMin < 0 || !is_numeric($placesDispo) || $placesDispo < 0) {
    header("Location: crudattractions.php?error=valeur_invalide");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT image FROM attraction WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $attractionExistante = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$attractionExistante) {
        header("Location: crudattractions.php?error=introuvable");
        exit;
    }

    $imagePath = $attractionExistante['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

        $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $extensionsAutorisees)) {
            header("Location: crudattractions.php?error=image_invalide");
            exit;
        }

        $nomFichier = uniqid('attraction_', true) . '.' . $extension;
        $dossierDestination = 'uploads/attractions/';

        if (!is_dir($dossierDestination)) {
            mkdir($dossierDestination, 0755, true);
        }

        $cheminComplet = $dossierDestination . $nomFichier;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $cheminComplet)) {

            if ($imagePath && file_exists($imagePath)) {
                unlink($imagePath);
            }

            $imagePath = $cheminComplet;
        } else {
            header("Location: crudattractions.php?error=upload_echoue");
            exit;
        }
    }

    $stmt = $pdo->prepare("UPDATE attraction SET nom = :nom, description = :description, type = :type, statut = :statut, jetons_requis = :jetons_requis, age_min = :age_min, places_dispo = :places_dispo, image = :image WHERE id = :id");
    $succes = $stmt->execute([
        ':nom' => $nom,
        ':description' => $description,
        ':type' => $type,
        ':statut' => $statut,
        ':jetons_requis' => $jetonsRequis,
        ':age_min' => $ageMin,
        ':places_dispo' => $placesDispo,
        ':image' => $imagePath,
        ':id' => $id,
    ]);

    if (!$succes) {
        header("Location: crudattractions.php?error=bdd");
        exit;
    }

    header("Location: crudattractions.php?success=modification");
    exit;

} catch (PDOException $e) {
    header("Location: crudattractions.php?error=bdd");
    exit;
}
