<?php
include "db.php";
if (isset($_GET['token'])) {
    $token = $_GET['token'];
} else {
    die("Lien invalide.");
}
$sql = "SELECT * FROM utilisateur WHERE token = ?";
$requete = $pdo->prepare($sql);
$requete->execute([$token]);

$utilisateur = $requete->fetch();
if (!$utilisateur) {
    die("Ce lien de vérification est invalide.");
}
$stmt = "UPDATE utilisateur
SET email_verifie = 1,
token = NULL
WHERE id = ?";

$requete = $pdo->prepare($stmt);
$requete->execute([
    $utilisateur['id']
]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compte vérifié</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<div class="container mt-5">
    <div class="alert alert-success text-center">
        <h3>Votre compte a été activé avec succès !</h3>
        <p>Vous pouvez maintenant vous connecter.</p>
        <a href="connexion.php" class="btn btn-success">Se connecter</a>
    </div>
</div>

<body>

</body>

</html>