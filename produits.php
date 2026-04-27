<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require 'connexion.php';

// Ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $stmt = $pdo->prepare("INSERT INTO produit (nom, marque, reference, quantite, prix_achat, prix_vente) 
                           VALUES (:nom, :marque, :ref, :qte, :pa, :pv)");
    $stmt->execute([
        ':nom'    => $_POST['nom'],
        ':marque' => $_POST['marque'],
        ':ref'    => $_POST['reference'],
        ':qte'    => $_POST['quantite'],
        ':pa'     => $_POST['prix_achat'],
        ':pv'     => $_POST['prix_vente']
    ]);
}

// Suppression
if (isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM produit WHERE id_produit = :id");
    $stmt->execute([':id' => $_GET['supprimer']]);
}

$produits = $pdo->query("SELECT * FROM produit ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Stock - Jungle Phone</title>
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
            <a href="reparations.php" class="btn btn-light btn-sm me-2">SAV</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2>Gestion du stock</h2>

    <div class="card mb-4 shadow">
        <div class="card-body">
            <h5>Ajouter un produit</h5>
            <form method="POST">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="nom" class="form-control" placeholder="Nom du produit" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="marque" class="form-control" placeholder="Marque">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="reference" class="form-control" placeholder="Référence">
                    </div>
                    <div class="col-md-1">
                        <input type="number" name="quantite" class="form-control" placeholder="Qté" min="0" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="prix_achat" class="form-control" placeholder="Prix achat">
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="prix_vente" class="form-control" placeholder="Prix vente">
                    </div>
                </div>
                <button type="submit" name="ajouter" class="btn btn-primary mt-3">Ajouter</button>
            </form>
        </div>
    </div>

    <table class="table table-striped shadow">
        <thead class="table-success">
            <tr>
                <th>Nom</th>
                <th>Marque</th>
                <th>Référence</th>
                <th>Quantité</th>
                <th>Prix achat</th>
                <th>Prix vente</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $p): ?>
            <tr class="<?= $p['quantite'] == 0 ? 'table-danger' : ($p['quantite'] <= 3 ? 'table-warning' : '') ?>">
                <td><?= htmlspecialchars($p['nom']) ?></td>
                <td><?= htmlspecialchars($p['marque'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['reference'] ?? '-') ?></td>
                <td><strong><?= $p['quantite'] ?></strong><?= $p['quantite'] == 0 ? ' ⚠️' : ($p['quantite'] <= 3 ? ' ⚠️' : '') ?></td>
                <td><?= $p['prix_achat'] ? $p['prix_achat'].' €' : '-' ?></td>
                <td><?= $p['prix_vente'] ? $p['prix_vente'].' €' : '-' ?></td>
                <td>
                    <a href="?supprimer=<?= $p['id_produit'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Supprimer ce produit ?')">
                       Supprimer
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <small class="text-muted">⚠️ Alerte stock faible (quantité ≤ 3) ou rupture (quantité = 0)</small>
</div>
</body>
</html>