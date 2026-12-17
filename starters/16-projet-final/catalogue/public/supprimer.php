<?php
session_start();
require_once __DIR__ . '/../src/utilisateurs.php';
if (estConnecte() === false) {
    header('Location: connexion.php');
    exit;
}

require_once __DIR__ . '/../src/catalogue.php';
require_once __DIR__ . '/../src/produits.php';

$message = "Aucune suppression : utilisez le bouton Supprimer du catalogue.";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    if (supprimerProduit(connexion(), $id)) {
        $message = "Produit supprimé.";
    } else {
        $message = "Produit introuvable.";
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Supprimer un produit</title>
</head>
<body>
    <h1>Supprimer un produit</h1>
    <p><?= e($message) ?></p>
    <p><a href="index.php">Retour au catalogue</a></p>
</body>
</html>
