<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require 'connexion.php';

// Ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $stmt = $pdo->prepare("INSERT INTO reparation (imei, modele, marque, description_panne, statut, date_entree, prix, id_client) 
                           VALUES (:imei, :modele, :marque, :panne, :statut, :date, :prix, :client)");
    $stmt->execute([
        ':imei'   => $_POST['imei'],
        ':modele' => $_POST['modele'],
        ':marque' => $_POST['marque'],
        ':panne'  => $_POST['description_panne'],
        ':statut' => 'Reçu',
        ':date'   => date('Y-m-d'),
        ':prix'   => $_POST['prix'] !== '' ? $_POST['prix'] : null,
        ':client' => $_POST['id_client']
    ]);
}

// Mise à jour statut
if (isset($_GET['statut']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE reparation SET statut = :statut WHERE id_reparation = :id");
    $stmt->execute([':statut' => $_GET['statut'], ':id' => $_GET['id']]);
    if ($_GET['statut'] === 'Rendu') {
        $stmt2 = $pdo->prepare("UPDATE reparation SET date_sortie = :date WHERE id_reparation = :id");
        $stmt2->execute([':date' => date('Y-m-d'), ':id' => $_GET['id']]);
    }
}

// Suppression
if (isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM reparation WHERE id_reparation = :id");
    $stmt->execute([':id' => $_GET['supprimer']]);
}

$reparations = $pdo->query("
    SELECT r.*, c.nom, c.prenom, c.telephone
    FROM reparation r
    LEFT JOIN client c ON r.id_client = c.id_client
    ORDER BY r.date_entree DESC
")->fetchAll(PDO::FETCH_ASSOC);

$clients = $pdo->query("SELECT * FROM client ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

// Couleur selon statut
function couleurStatut($statut) {
    switch($statut) {
        case 'Reçu': return 'secondary';
        case 'En cours': return 'warning';
        case 'Réparé': return 'info';
        case 'Rendu': return 'success';
        default: return 'secondary';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SAV - Jungle Phone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand">📱 Jungle Phone</a>
        <div>
            <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
            <a href="clients.php" class="btn btn-light btn-sm me-2">Clients</a>
            <a href="produits.php" class="btn btn-light btn-sm me-2">Stock</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2>Suivi SAV</h2>

    <!-- Formulaire ajout -->
    <div class="card mb-4 shadow">
        <div class="card-body">
            <h5>Nouvelle réparation</h5>
            <form method="POST">
                <div class="row g-2">
                    <div class="col-md-2">
                        <input type="text" name="imei" class="form-control" placeholder="IMEI" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="marque" class="form-control" placeholder="Marque (ex: Samsung)">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="modele" class="form-control" placeholder="Modèle (ex: Galaxy S21)">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="description_panne" class="form-control" placeholder="Description de la panne" required>
                    </div>
                    <div class="col-md-1">
                        <input type="number" step="0.01" name="prix" class="form-control" placeholder="Prix €">
                    </div>
                    <div class="col-md-2">
                        <select name="id_client" class="form-select" required>
                            <option value="">-- Client --</option>
                            <?php foreach ($clients as $c): ?>
                                <option value="<?= $c['id_client'] ?>"><?= htmlspecialchars($c['nom'].' '.$c['prenom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button type="submit" name="ajouter" class="btn btn-primary mt-3">Enregistrer</button>
            </form>
        </div>
    </div>

    <!-- Liste des réparations -->
    <table class="table table-striped shadow">
        <thead class="table-success">
            <tr>
                <th>IMEI</th>
                <th>Marque / Modèle</th>
                <th>Panne</th>
                <th>Client</th>
                <th>Tél</th>
                <th>Entrée</th>
                <th>Sortie</th>
                <th>Prix</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reparations as $r): ?>
            <tr>
                <td><code><?= htmlspecialchars($r['imei']) ?></code></td>
                <td><?= htmlspecialchars($r['marque'].' '.$r['modele']) ?></td>
                <td><?= htmlspecialchars($r['description_panne']) ?></td>
                <td><?= htmlspecialchars($r['nom'].' '.$r['prenom']) ?></td>
                <td><?= htmlspecialchars($r['telephone'] ?? '-') ?></td>
                <td><?= $r['date_entree'] ?></td>
                <td><?= $r['date_sortie'] ?? '-' ?></td>
                <td><?= $r['prix'] ? $r['prix'].' €' : '-' ?></td>
                <td>
                    <span class="badge bg-<?= couleurStatut($r['statut']) ?>">
                        <?= $r['statut'] ?>
                    </span>
                </td>
                <td>
                    <!-- Boutons changement statut -->
                    <?php if ($r['statut'] === 'Reçu'): ?>
                        <a href="?statut=En cours&id=<?= $r['id_reparation'] ?>" class="btn btn-warning btn-sm">En cours</a>
                    <?php elseif ($r['statut'] === 'En cours'): ?>
                        <a href="?statut=Réparé&id=<?= $r['id_reparation'] ?>" class="btn btn-info btn-sm">Réparé</a>
                    <?php elseif ($r['statut'] === 'Réparé'): ?>
                        <a href="?statut=Rendu&id=<?= $r['id_reparation'] ?>" class="btn btn-success btn-sm">Rendu</a>
                    <?php endif; ?>
                    <a href="?supprimer=<?= $r['id_reparation'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Supprimer cette réparation ?')">✕</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>