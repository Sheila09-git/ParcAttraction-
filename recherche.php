<?php
include "db.php";
$mot = $_GET['recherche'] ?? "";

$type = $_GET['type'] ?? "";

$age = $_GET['age'] ?? "";

$statut = $_GET['statut'] ?? "";

$tri = $_GET['tri'] ?? "";
$sql = "SELECT * FROM attraction WHERE 1=1 ";
$params = [];
if ($mot != "") {

    $sql .= " AND nom LIKE ?";

    $params[] = "%" . $mot . "%";
}
if ($type != "") {

    $sql .= " AND type =  ?";

    $params[] =  $type;
}
if ($age != "") {

    $sql .= " AND age_min >=  ?";

    $params[] =  $age;
}
if ($statut != "") {

    $sql .= " AND statut=  ?";

    $params[] =  $statut;
}
if ($tri == "Nom(A-Z)") {

    $sql .= " ORDER BY nom ASC";
} elseif ($tri == "Date d'ajout") {

    $sql .= " ORDER BY date_creation DESC";
}
$requete = $pdo->prepare($sql);
$requete->execute($params);
$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
header('Content-Type: application/json');
echo json_encode($resultat);
