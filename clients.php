<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require 'connexion.php';

// Ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $stmt = $pdo->prepare("INSERT INTO client (nom, prenom, telephone, email) 
                           VALUES (:nom, :prenom, :tel, :email)");
    $stmt->execute([
        ':nom'    => $_POST['nom'],
        ':prenom' => $_POST['prenom'],
        ':tel'    => $_POST['telephone'],
        ':email'  => $_POST['email']
    ]);
}

// Suppression
if (isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM client WHERE id_client = :id");
    $stmt->execute([':id' => $_GET['supprimer']]);
}

$clients = $pdo->query("SELECT * FROM client ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Clients - Jungle Phone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand">📱 Jungle Phone</a>
        <div>
            <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
            <a href="produits.php" class="btn btn-light btn-sm me-2">Stock</a>
            <a href="reparations.php" class="btn btn-light btn-sm me-2">SAV</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2>Gestion des clients</h2>

    <div class="card mb-4 shadow">
        <div class="card-body">
            <h5>Ajouter un client</h5>
            <form method="POST">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="nom" class="form-control" placeholder="Nom" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="prenom" class="form-control" placeholder="Prénom" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="telephone" class="form-control" placeholder="Téléphone">
                    </div>
                    <div class="col-md-3">
                        <input type="email" name="email" class="form-control" placeholder="Email">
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
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['nom']) ?></td>
                <td><?= htmlspecialchars($c['prenom']) ?></td>
                <td><?= htmlspecialchars($c['telephone'] ?? '-') ?></td>
                <td><?= htmlspecialchars($c['email'] ?? '-') ?></td>
                <td>
                    <a href="?supprimer=<?= $c['id_client'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Supprimer ce client ?')">
                       Supprimer
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>