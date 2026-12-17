<?php
session_start();
require_once __DIR__ . '/../src/catalogue.php';
require_once __DIR__ . '/../src/panier.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'vider') {
        viderPanier();
    } else {
        ajouterAuPanier((int) ($_POST['id'] ?? 0));
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Panier</title>
</head>
<body>
    <h1>Panier</h1>
    <p>Articles dans le panier : <?= nombreArticlesPanier() ?></p>
    <form method="post" action="panier.php">
        <input type="hidden" name="action" value="vider">
        <button type="submit">Vider le panier</button>
    </form>
    <p><a href="index.php">Retour au catalogue</a></p>
</body>
</html>
