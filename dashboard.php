<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require 'connexion.php';

$nb_clients = $pdo->query("SELECT COUNT(*) FROM client")->fetchColumn();
$nb_produits = $pdo->query("SELECT COUNT(*) FROM produit")->fetchColumn();
$nb_reparations = $pdo->query("SELECT COUNT(*) FROM reparation")->fetchColumn();
$nb_en_cours = $pdo->query("SELECT COUNT(*) FROM reparation WHERE statut != 'Rendu'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Jungle Phone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand">📱 Jungle Phone</a>
        <div>
            <a href="clients.php" class="btn btn-light btn-sm me-2">Clients</a>
            <a href="produits.php" class="btn btn-light btn-sm me-2">Stock</a>
            <a href="reparations.php" class="btn btn-light btn-sm me-2">SAV</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2>Bonjour, <?= $_SESSION['user'] ?> 👋</h2>
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h1><?= $nb_clients ?></h1>
                    <p>Clients</p>
                    <a href="clients.php" class="btn btn-primary btn-sm">Gérer</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h1><?= $nb_produits ?></h1>
                    <p>Produits en stock</p>
                    <a href="produits.php" class="btn btn-primary btn-sm">Gérer</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h1><?= $nb_reparations ?></h1>
                    <p>Réparations total</p>
                    <a href="reparations.php" class="btn btn-primary btn-sm">Voir</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h1 class="text-warning"><?= $nb_en_cours ?></h1>
                    <p>SAV en cours</p>
                    <a href="reparations.php" class="btn btn-warning btn-sm">Voir</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>