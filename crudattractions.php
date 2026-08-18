<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: connexion.php");
    exit;
}
require 'db.php';
$sql = "SELECT * FROM attraction";
$resultat = $pdo->query($sql);
$attractions = $resultat->fetchAll(PDO::FETCH_ASSOC);

$typesDisponibles = ['Sensations fortes', 'Horreur', 'Famille', 'Aquatique'];
$statutsDisponibles = ['Actif', 'Maintenance', 'Fermé'];

$messagesSucces = [
    'ajout' => 'Attraction ajoutée avec succès.',
    'modification' => 'Attraction modifiée avec succès.',
    'suppression' => 'Attraction supprimée avec succès.',
    'ajout_plage' => 'Plage horaire ajoutée avec succès.',
];

$messagesErreur = [
    'champs_vides' => 'Merci de remplir tous les champs.',
    'valeur_invalide' => 'Le prix, l\'âge minimum et les places disponibles doivent être des nombres positifs.',
    'image_invalide' => 'Format d\'image non autorisé. Utilisez jpg, jpeg, png ou webp.',
    'upload_echoue' => 'L\'envoi de l\'image a échoué. Veuillez réessayer.',
    'id_invalide' => 'Attraction introuvable.',
    'introuvable' => 'Cette attraction n\'existe plus.',
    'bdd' => 'Une erreur est survenue lors de l\'enregistrement. Veuillez réessayer.',
    'champs_vides_plage' => 'Merci de remplir tous les champs pour la plage horaire.',
    'jour_invalide' => 'Le jour sélectionné n\'est pas valide.',
    'valeur_invalide_plage' => 'Le nombre de places doit être un nombre entier positif.',
    'horaire_invalide' => 'L\'heure de fin doit être après l\'heure de début.',
    'creneau_existant' => 'Ce créneau existe déjà.',
];
$sql = "SELECT
            plage_horaire.*,
            attraction.nom
        FROM plage_horaire
        INNER JOIN attraction
        ON attraction.id = plage_horaire.attraction_id
        ORDER BY attraction.nom,
                 FIELD(jour_semaine,
                 'lundi','mardi','mercredi','jeudi',
                 'vendredi','samedi','dimanche')";

$plages = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
$jours = [
    "lundi",
    "mardi",
    "mercredi",
    "jeudi",
    "vendredi",
    "samedi",
    "dimanche"
];
$sql = "SELECT
            plage_horaire.*,
            attraction.nom
        FROM plage_horaire
        INNER JOIN attraction
        ON attraction.id = plage_horaire.attraction_id
        ORDER BY attraction.nom,
        FIELD(
            jour_semaine,
            'lundi',
            'mardi',
            'mercredi',
            'jeudi',
            'vendredi',
            'samedi',
            'dimanche'
        ),
        heure_debut";

$plages = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Attractions </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style_admin.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <div class="dashboard">

        <aside class="sidebar">

            <h2><i class="fa-solid fa-wand-magic-sparkles"></i> WonderLand</h2>

            <ul>

                <li>
                    <a class="nav-link active" href="dashboard_admin.php">
                        <i class="fa-solid fa-chart-line"></i>
                        Tableau de bord
                    </a>
                </li>

                <li class="menu-title">
                    GESTION DU PARC
                </li>

                <li>
                    <a href="crudattractions.php">
                        <i class="fa-solid fa-ticket"></i>
                        Attractions
                    </a>
                </li>

                <li>
                    <a href="reservations_admin.php">
                        <i class="fa-solid fa-calendar-check"></i>
                        Réservations
                    </a>
                </li>
                <li>
                    <a href="offres.php">
                        <i class="fa-solid fa-ticket"></i>
                        Offres
                    </a>
                </li>
                <li>
                    <a href="gestion_avis.php">
                        <i class="fa-solid fa-star"></i>
                        Avis
                    </a>
                </li>

                <li class="menu-title">
                    UTILISATEURS
                </li>

                <li>
                    <a href="utilisateurs.php">
                        <i class="fa-solid fa-users"></i>
                        Tous les utilisateurs
                    </a>
                </li>
                <li>
                    <a href="gestion_forum.php">
                        <i class="fa-solid fa-users"></i>
                        Forums
                    </a>
                </li>
                <li>
                    <a href="gestion_communautes.php">
                        <i class="fa-solid fa-users"></i>
                        Communautés
                    </a>
                </li>

                <li class="menu-title">
                    COMPTE
                </li>

                <li>
                    <a href="deconnexion.php">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Déconnexion
                    </a>
                </li>

            </ul>

        </aside>
        <main class="content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Gestion des attractions</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAjouter">
                    <i class="fa-solid fa-plus me-1"></i> Ajouter une attraction
                </button>
            </div>

            <?php if (isset($_GET['success']) && isset($messagesSucces[$_GET['success']])): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    <div><?= $messagesSucces[$_GET['success']] ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error']) && isset($messagesErreur[$_GET['error']])): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                    <div><?= $messagesErreur[$_GET['error']] ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Nom</th>
                                    <th>Type</th>
                                    <th>Jetons</th>
                                    <th>Âge min.</th>
                                    <th>Places</th>
                                    <th>Statut</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($attractions as $attraction): ?>
                                    <tr>
                                        <td><?= $attraction['id'] ?></td>
                                        <td><img src="<?= htmlspecialchars($attraction['image']) ?>" alt="<?= htmlspecialchars($attraction['nom']) ?>" class="rounded" width="70" height="50" style="object-fit: cover;"></td>
                                        <td><?= htmlspecialchars($attraction['nom']) ?></td>
                                        <td><?= htmlspecialchars($attraction['type']) ?></td>
                                        <td><?= number_format($attraction['jetons_requis'], 0) ?></td>
                                        <td><?= (int) $attraction['age_min'] ?> ans</td>
                                        <td><?= (int) $attraction['places_dispo'] ?></td>
                                        <td>
                                            <?php if (strtolower($attraction['statut']) === 'actif'): ?>
                                                <span class="badge bg-success">Actif</span>
                                            <?php elseif (strtolower($attraction['statut']) === 'maintenance'): ?>
                                                <span class="badge bg-warning text-dark">Maintenance</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Fermé</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1"
                                                data-bs-toggle="modal" data-bs-target="#modalModifier<?= $attraction['id'] ?>"
                                                title="Modifier">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#modalSupprimer<?= $attraction['id'] ?>"
                                                title="Supprimer">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm mt-5">

                <div class="card-header bg-dark text-white">

                    <h4>

                        <i class="fa-solid fa-clock"></i>

                        Gestion des horaires

                    </h4>

                </div>

                <div class="card-body">

                    <form action="ajouter_plage.php" method="POST">

                        <div class="row">

                            <div class="col-md-3">

                                <label>Attraction</label>

                                <select
                                    name="attraction_id"
                                    class="form-select">

                                    <?php foreach ($attractions as $a): ?>

                                        <option value="<?= $a['id'] ?>">

                                            <?= htmlspecialchars($a['nom']) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="col-md-2">

                                <label>Jour</label>

                                <select
                                    name="jour"
                                    class="form-select">

                                    <?php foreach ($jours as $j): ?>

                                        <option value="<?= $j ?>">

                                            <?= ucfirst($j) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="col-md-2">

                                <label>Début</label>

                                <input
                                    type="time"
                                    name="heure_debut"
                                    class="form-control">

                            </div>

                            <div class="col-md-2">

                                <label>Fin</label>

                                <input
                                    type="time"
                                    name="heure_fin"
                                    class="form-control">

                            </div>

                            <div class="col-md-2">

                                <label>Places</label>

                                <input
                                    type="number"
                                    name="capacite"
                                    class="form-control">

                            </div>

                            <div class="col-md-1 d-flex align-items-end">

                                <button
                                    class="btn btn-success">

                                    <i class="fa-solid fa-plus"></i>

                                </button>

                            </div>

                        </div>

                    </form>
                    <table class="table table-hover mt-4">

                        <thead>

                            <tr>

                                <th>Attraction</th>

                                <th>Jour</th>

                                <th>Début</th>

                                <th>Fin</th>

                                <th>Places</th>

                                <th></th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($plages as $p): ?>

                                <tr>

                                    <td><?= htmlspecialchars($p['nom']) ?></td>

                                    <td><?= ucfirst($p['jour_semaine']) ?></td>

                                    <td><?= $p['heure_debut'] ?></td>

                                    <td><?= $p['heure_fin'] ?></td>

                                    <td><?= $p['capacite_max'] ?></td>

                                    <td>

                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalSupprimerPlage<?= $p['id'] ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>
        </main>
    </div>

    <div class="modal fade" id="modalAjouter" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="ajouter_attraction.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter une attraction</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select" required>
                                    <?php foreach ($typesDisponibles as $typeOption): ?>
                                        <option value="<?= htmlspecialchars($typeOption) ?>"><?= htmlspecialchars($typeOption) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Statut</label>
                                <select name="statut" class="form-select" required>
                                    <?php foreach ($statutsDisponibles as $statutOption): ?>
                                        <option value="<?= htmlspecialchars($statutOption) ?>"><?= htmlspecialchars($statutOption) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jetons requis</label>
                                <input type="number" step="1" min="0" name="jetons_requis" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Âge minimum</label>
                                <input type="number" step="1" min="0" name="age_min" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Places disponibles</label>
                                <input type="number" step="1" min="0" name="places_dispo" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php foreach ($attractions as $attraction): ?>

        <div class="modal fade" id="modalModifier<?= $attraction['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="modifier_attraction.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $attraction['id'] ?>">
                        <div class="modal-header">
                            <h5 class="modal-title">Modifier l'attraction</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Nom</label>
                                <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($attraction['nom']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($attraction['description']) ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Type</label>
                                    <select name="type" class="form-select" required>
                                        <?php foreach ($typesDisponibles as $typeOption): ?>
                                            <option value="<?= htmlspecialchars($typeOption) ?>" <?= $attraction['type'] === $typeOption ? 'selected' : '' ?>><?= htmlspecialchars($typeOption) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Statut</label>
                                    <select name="statut" class="form-select" required>
                                        <?php foreach ($statutsDisponibles as $statutOption): ?>
                                            <option value="<?= htmlspecialchars($statutOption) ?>" <?= $attraction['statut'] === $statutOption ? 'selected' : '' ?>><?= htmlspecialchars($statutOption) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Jetons requis</label>
                                    <input type="number" step="1" min="0" name="jetons_requis" class="form-control" value="<?= $attraction['jetons_requis'] ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Âge minimum</label>
                                    <input type="number" step="1" min="0" name="age_min" class="form-control" value="<?= $attraction['age_min'] ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Places disponibles</label>
                                    <input type="number" step="1" min="0" name="places_dispo" class="form-control" value="<?= $attraction['places_dispo'] ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Image actuelle</label><br>
                                <img src="<?= htmlspecialchars($attraction['image']) ?>" width="70" height="50" class="rounded mb-2" style="object-fit: cover;">
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalSupprimer<?= $attraction['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous vraiment supprimer l'attraction « <?= htmlspecialchars($attraction['nom']) ?> » ?
                        Cette action est irréversible.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <a href="supprimer_attraction.php?id=<?= $attraction['id'] ?>" class="btn btn-danger">Supprimer</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php foreach ($plages as $p): ?>
        <div class="modal fade" id="modalSupprimerPlage<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous vraiment supprimer la plage horaire du
                        <strong><?= ucfirst($p['jour_semaine']) ?></strong>
                        (<?= $p['heure_debut'] ?> - <?= $p['heure_fin'] ?>)
                        pour « <?= htmlspecialchars($p['nom']) ?> » ?
                        Cette action est irréversible.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <a href="supprimer_plage.php?id=<?= $p['id'] ?>" class="btn btn-danger">Supprimer</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>