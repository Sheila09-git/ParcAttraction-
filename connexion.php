<?php
include "db.php";
session_start();
if (isset($_POST['connexion'])) {
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $erreurs = [];
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = :email");
    $stmt->execute(['email' => $_POST['email']]);
    $user = $stmt->fetch();
    if ($stmt->rowCount() == 0) {
        $erreurs[] = "Identifiants incorrects";
    } else {
        if (!$user || !password_verify($_POST['mot_de_passe'], $user['mdp_hash'])) {
            $erreurs[] = "Identifiants incorrects";
        } else {
            if ($user['email_verifie'] == 0) {
                $erreurs[] = "Veuillez vérifier votre adresse e-mail avant de vous connecter.";
            } elseif ($user['statut'] === "bloque") {

                $erreurs[] = "Votre compte est bloqué. Motif : " . $user['raison_blocage'];
            } else {
                $_SESSION['id'] = $user['id'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['prenom'] = $user['prenom'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                switch ($_SESSION['role']) {
                    case 'admin':
                        header('location:dashboard_admin.php?');
                        exit;
                    case 'client':
                        header('location:index.php');
                        exit;
                    case 'gestionnaire':
                        header('location:dashboard_gestionnaire.php');
                        exit;
                }
            }
        }
    }
}

if (!empty($erreurs)) {
    foreach ($erreurs as $erreur) {
        echo '<div class="alert alert-danger">' . $erreur . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styleins.css">
</head>

<body>
    <div class="position-absolute top-50 start-50 translate-middle">
        <div style="width: 500px; height: 500px; background: white; border-radius: 10px; outline: 3px solid black;">
        </div>
    </div>
    <main>
        <div class="position-absolute top-50 start-50 translate-middle">
            <div class="container">
                <div class="card p-4 shadow" style="width:400px; margin:auto;">
                    <h1 class="mt-1" style="margin-bottom: 25px;">Connexion</h1>
                </div>
                <form method="post">
                    <div class=" m-3">
                        <input id="email" type="email" name="email" class="form-control " placeholder="Mettre votre mail" required>
                        <br>
                        <input id="mot_de_passe" type="password" name="mot_de_passe" class="form-control " placeholder=" mot de passe" required>
                        <br>
                        <div class="mt-2 mb-2 align">

                            <label>Vous n'avez pas de compte ?</label><a href="inscription.php" class="connex">S'inscriire</a>

                        </div>

                        <br>
                        <input type="submit" name="connexion" class="btn btn-primary veri w-100" value="Se connecter">
                    </div>
                </form>
            </div>

    </main>
</body>

</html>