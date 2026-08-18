<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: connexion.php");
    exit;
}

require 'db.php';

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: crudattractions.php?error=id_invalide");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT image FROM attraction WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $attraction = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$attraction) {
        header("Location: crudattractions.php?error=introuvable");
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM attraction WHERE id = :id");
    $succes = $stmt->execute([':id' => $id]);

    if (!$succes) {
        header("Location: crudattractions.php?error=bdd");
        exit;
    }

    if (!empty($attraction['image']) && file_exists($attraction['image'])) {
        unlink($attraction['image']);
    }

    header("Location: crudattractions.php?success=suppression");
    exit;

} catch (PDOException $e) {
    header("Location: crudattractions.php?error=bdd");
    exit;
}
